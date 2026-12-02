<?php

namespace Tests\Feature\PublicOrders;

use App\Livewire\CashDesk\CustomerOrders as CashDeskOrders;
use App\Livewire\CustomerOrders\Create;
use App\Livewire\CustomerOrders\Index;
use App\Models\Customer;
use App\Models\CustomerOrderNeighborhood;
use App\Models\Department;
use App\Models\DigitalMenu;
use App\Models\DigitalMenuIngredient;
use App\Models\DigitalMenuProduct;
use App\Models\MessageOutbox;
use App\Models\Order;
use App\Models\User;
use App\Services\Personnel\PersonnelPermissionsService as Permissions;
use App\Services\PublicOrders\CustomerOrderWorkflow;
use App\Services\PublicOrders\OrderingSettings;
use App\Services\PublicOrders\StaffOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StaffOrderCreateTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;

    private Customer $customer;

    private DigitalMenuProduct $product;

    private string $selection;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->setDate(2026, 12, 2)->setTime(16, 0));
        Role::findOrCreate('operator', 'web');
        app(Permissions::class)->ensurePermissionsExist();
        $this->operator = User::factory()->create(['enabled' => true]);
        $this->operator->assignRole('operator');
        $this->operator->givePermissionTo(Permissions::CUSTOMER_ORDERS);
        $this->actingAs($this->operator);

        $this->customer = Customer::create([
            'firstname' => 'Mario', 'lastname' => 'Rossi', 'display_name' => 'Mario Rossi',
            'phone' => '+393401005264', 'email' => 'mario@example.test', 'registration_source' => 'backoffice', 'lang' => 'it',
        ]);
        $menu = DigitalMenu::create([
            'name' => ['it' => 'Menu interno'], 'slug' => 'menu-interno', 'enabled_languages' => ['it'],
            'is_visible' => true, 'is_published' => false,
        ]);
        $category = $menu->categories()->create(['name' => ['it' => 'Pizze'], 'is_enabled' => true]);
        $department = Department::create(['name' => 'Pizzeria', 'production' => true]);
        $this->product = DigitalMenuProduct::create([
            'name' => ['it' => 'Margherita'], 'price' => '9.00', 'vat' => 10, 'is_active' => true, 'department_id' => $department->id,
        ]);
        $category->products()->attach($this->product, ['menu_price' => '10.00', 'is_visible' => true]);
        $this->selection = $category->id . ':' . $this->product->id;
    }

    public function test_operator_creates_pickup_for_an_existing_customer_and_sends_it_to_production(): void
    {
        $date = '2026-12-03';
        $this->get(route('customers-orders.index', ['date' => $date]))
            ->assertOk()->assertSee(route('customers-orders.create', ['date' => $date]));
        $this->get(route('customers-orders.create', ['date' => $date]))
            ->assertOk()->assertSeeLivewire(Create::class)
            ->assertSee('aria-label="' . __('icon_actions.legend') . '"', false)
            ->assertSee('<span class="manage-icon-label">' . __('icon_actions.refresh') . '</span>', false);

        $extra = DigitalMenuIngredient::create(['name' => ['it' => 'Burrata'], 'add_price' => '2.00']);
        $removed = DigitalMenuIngredient::create(['name' => ['it' => 'Basilico'], 'remove_price' => '0.00']);
        $this->product->ingredients()->attach($removed, ['quantity' => 1]);
        $form = Livewire::withQueryParams(['date' => $date])->test(Create::class)
            ->assertSet('date', $date)
            ->set('customerSearch', '1005264')->assertSee('Mario Rossi')
            ->set('customerSearch', 'mario@example')->assertSee('Mario Rossi')
            ->set('customerSearch', 'Rossi')->assertSee('Mario Rossi')
            ->call('selectCustomer', $this->customer->id)
            ->set('time', '19:42')
            ->set('notes', 'Ritiro al banco')
            ->assertDontSeeHtml('o-catalog-panel"')
            ->call('showTab', 'order')->assertSet('tab', 'order')
            ->assertSeeHtml('order-editor-shell is-waiter')
            ->assertSee('Menu interno')->assertSee('Pizze')
            ->call('chooseProduct', $this->product->id)
            ->assertSet('productModal', true)->assertSet('lines', [])
            ->set('added', [$extra->id])->set('removed', [$removed->id])
            ->call('saveItem')->assertSet('productModal', false)
            ->call('editLine', 0)->assertSet('added', [$extra->id])->assertSet('removed', [$removed->id])
            ->set('quantity', 2)->set('itemNotes', 'Ben cotta')
            ->call('saveItem')->assertSet('displayedTotal', 2400)
            ->call('showTab', 'customer')
            ->assertSet('customerId', $this->customer->id)
            ->assertSet('time', '19:42')
            ->assertSet('notes', 'Ritiro al banco')
            ->assertSee('2 × Margherita')
            ->call('save')->assertHasNoErrors();

        $order = Order::findOrFail($form->get('submissionId'));
        $form->assertRedirect(route('customers-orders.show', $order));
        $this->assertSame($this->customer->id, $order->customer_id);
        $this->assertEquals($this->operator->id, $order->created_by);
        $this->assertSame('staff', $order->source);
        $this->assertSame('pickup', $order->fulfillment);
        $this->assertSame('open', $order->status);
        $this->assertSame('accepted', $order->fulfillment_status);
        $this->assertSame('2026-12-03 19:42', $order->requested_at->format('Y-m-d H:i'));
        $this->assertSame('Ritiro al banco', $order->customer_notes);
        $this->assertSame(2400, $order->totalCents());
        $item = $order->items()->sole();
        $this->assertSame('Ben cotta', $item->notes);
        $this->assertEqualsCanonicalizing(['add', 'remove'], $item->modifiers()->pluck('action')->all());
        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseHas('message_outboxes', ['deduplication_key' => 'order:' . $order->id . ':accepted']);
        Livewire::test(Index::class)->set('date', $date)->assertSee($order->reference);

        app(CustomerOrderWorkflow::class)->transition($order->id, 'prepare', 'accepted');
        $this->assertSame('preparing', $order->fresh()->fulfillment_status);
        $this->assertDatabaseHas('production_tickets', ['order_course_id' => $item->order_course_id, 'department_name' => 'Pizzeria']);

        $this->operator->givePermissionTo(Permissions::CASH_REGISTER);
        Livewire::test(CashDeskOrders::class)->assertSee($order->reference)
            ->assertDontSee(route('customers-orders.create', ['date' => today()->toDateString()]));
    }

    public function test_operator_creates_delivery_and_new_customer_with_configured_fee(): void
    {
        $settings = app(OrderingSettings::class);
        $settings->save(array_replace($settings->get(), ['delivery_minimum_cents' => 1000, 'delivery_fee_cents' => 350]));
        $area = CustomerOrderNeighborhood::create(['name' => 'Centro', 'active' => true]);

        $form = Livewire::test(Create::class)->call('startCustomer')
            ->set('firstname', 'Anna')->set('lastname', 'Verdi')->set('phone', '340 100 5271')
            ->set('type', 'delivery')->set('time', '20:10')
            ->call('showTab', 'order')
            ->call('chooseProduct', $this->product->id)
            ->call('saveItem')
            ->call('showTab', 'customer')
            ->assertSet('displayedTotal', 1350)
            ->call('save')->assertHasErrors(['address'])
            ->set('address', 'Via Roma 10')
            ->call('save')->assertHasErrors(['neighborhood'])
            ->assertHasNoErrors(['address'])
            ->set('neighborhood', $area->id)
            ->call('save')->assertHasNoErrors();

        $order = Order::findOrFail($form->get('submissionId'));
        $this->assertSame('delivery', $order->fulfillment);
        $this->assertSame('Anna Verdi', $order->customer_name);
        $this->assertSame('Via Roma 10', $order->delivery_address);
        $this->assertSame('Centro', $order->delivery_neighborhood);
        $this->assertSame(1350, $order->totalCents());
        $this->assertSame('+393401005271', $order->customer->phone);
        $this->assertSame('backoffice', $order->customer->registration_source);
        $this->assertNull($order->customer->consent_marketing);
        $this->assertFalse(MessageOutbox::where('aggregate_id', $order->id)->exists());
    }

    public function test_invalid_cart_or_duplicate_contact_does_not_create_an_order_or_customer(): void
    {
        $form = Livewire::test(Create::class)->call('startCustomer')
            ->set('firstname', 'Mario')->set('phone', '340 100 5264')->set('time', '20:00')
            ->call('save')->assertHasErrors(['lines']);
        $form->call('showTab', 'order')
            ->call('chooseProduct', $this->product->id)
            ->call('saveItem')
            ->call('showTab', 'customer')
            ->call('save')->assertHasErrors(['phone']);
        $this->product->update(['disallow_takeaway' => true]);

        $form->set('phone', '340 100 5271')
            ->call('save')->assertHasErrors(['order']);
        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_stale_price_requires_confirmation_and_retry_does_not_duplicate_order(): void
    {
        $form = Livewire::test(Create::class)
            ->call('selectCustomer', $this->customer->id)
            ->set('time', '20:00')
            ->call('showTab', 'order')
            ->call('chooseProduct', $this->product->id)
            ->call('saveItem')
            ->call('showTab', 'customer')
            ->assertSet('displayedTotal', 1000);
        [$category] = explode(':', $this->selection, 2);
        $this->product->categories()->updateExistingPivot($category, ['menu_price' => '11.00']);

        $form->call('save')->assertHasErrors(['order'])->assertSet('displayedTotal', 1100);
        $this->assertDatabaseCount('orders', 0);
        $form->call('save')->assertHasNoErrors();
        $id = $form->get('submissionId');
        $retried = app(StaffOrderService::class)->create($id, [], [], $this->customer->id, [], null);
        $this->assertSame($id, $retried->id);
        $this->assertSame(1100, $retried->totalCents());
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_courses', 1);
    }

    public function test_waiter_tab_filters_catalog_and_edits_the_draft_without_persisting_it(): void
    {
        $menu = DigitalMenu::create([
            'name' => ['it' => 'Secondo menu'], 'slug' => 'secondo-menu', 'enabled_languages' => ['it'],
            'is_visible' => true, 'is_published' => false, 'position' => 10,
        ]);
        $category = $menu->categories()->create(['name' => ['it' => 'Contorni'], 'is_enabled' => true]);
        $unavailable = DigitalMenuProduct::create([
            'name' => ['it' => 'Insalata al tavolo'], 'price' => '5.00', 'vat' => 10,
            'is_active' => true, 'disallow_takeaway' => true,
        ]);
        $category->products()->attach($unavailable, ['is_visible' => true]);
        $category->products()->attach($this->product, ['is_visible' => true]);

        Livewire::test(Create::class)->call('showTab', 'order')
            ->set('menuId', $menu->id)->assertSet('categoryId', $category->id)
            ->assertSee('Contorni')->assertDontSee('Insalata al tavolo')
            ->set('search', 'assente')->assertDontSee('Margherita')
            ->set('search', 'Margh')->assertSee('Margherita')
            ->call('chooseProduct', $this->product->id)->call('saveItem')->assertHasNoErrors()
            ->assertSet('displayedTotal', 900)
            ->call('removeLine', 0)->assertSet('lines', [])
            ->call('showTab', 'customer')->assertDontSee('Margherita');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_cash_permission_alone_does_not_allow_creating_orders(): void
    {
        $this->operator->revokePermissionTo(Permissions::CUSTOMER_ORDERS);
        $this->operator->givePermissionTo(Permissions::CASH_REGISTER);

        $this->get(route('customers-orders.create'))->assertForbidden();
        Livewire::test(Create::class)->assertForbidden();
    }
}
