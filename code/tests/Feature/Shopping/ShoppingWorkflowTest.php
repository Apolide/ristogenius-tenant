<?php

namespace Tests\Feature\Shopping;

use App\Models\Department;
use App\Models\DigitalMenuIngredient;
use App\Models\ShoppingOrder;
use App\Models\ShoppingProduct;
use App\Models\ShoppingSupplier;
use App\Models\TenantProfile;
use App\Models\User;
use App\Services\Personnel\PersonnelPermissionsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Spatie\Permission\Models\Role;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class ShoppingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['name' => 'Referente Ordini', 'phone' => '+12025550101', 'enabled' => true]);
        $this->admin->assignRole(Role::findOrCreate('admin'));
        $this->actingAs($this->admin);
        TenantProfile::create([
            'name' => 'Ristorante prova',
            'company_name' => 'Ristorante prova Srl',
            'address' => 'Via delle Rose 12',
            'city' => 'Lecce',
            'postcode' => '73100',
        ]);
    }

    public function test_shopping_requires_the_personnel_permission(): void
    {
        $operator = User::factory()->create(['enabled' => true]);
        $operator->assignRole(Role::findOrCreate('operator'));
        $this->actingAs($operator)->get(route('shopping.suppliers'))->assertForbidden();

        app(PersonnelPermissionsService::class)->set($operator, PersonnelPermissionsService::SHOPPING, true);
        $this->get(route('shopping.suppliers'))->assertOk();
    }

    public function test_supplier_setup_and_delivery_cutoff_are_visible_in_the_agenda(): void
    {
        $department = Department::create(['name' => 'Cucina', 'production' => true]);
        $this->get(route('shopping.supplier.create'))
            ->assertOk()
            ->assertSee('Consegna prevista')
            ->assertSee('Cucina');

        $data = [
            'name' => 'Ortofrutta',
            'email' => 'ordini@example.test',
            'language' => 'it',
            'departments' => [$department->id],
            'schedule' => [1 => ['enabled' => '1', 'lead_days' => '3', 'cutoff' => '12:00'], 2 => ['enabled' => '0']],
            'active' => '1',
        ];
        $this->post(route('shopping.supplier.store'), $data)
            ->assertSessionHasNoErrors()
            ->assertRedirectToRoute('shopping.suppliers');

        $supplier = ShoppingSupplier::sole();
        $this->assertSame([$department->id], $supplier->departments);
        $this->assertSame([1], array_keys($supplier->schedule));

        $this->travelTo(now()->setDate(2026, 11, 27)->setTime(11, 59));
        $this->get(route('shopping.agenda'))->assertOk()->assertSee('27/11/2026 12:00')->assertSee('30/11/2026');
        $this->travelTo(now()->setTime(12, 1));
        $this->get(route('shopping.agenda'))->assertOk()->assertSee('04/12/2026 12:00')->assertSee('07/12/2026');

        $invalid = array_replace($data, ['schedule' => [1 => ['enabled' => '1']]]);
        $this->post(route('shopping.supplier.update', $supplier), $invalid)
            ->assertSessionHasErrors(['schedule.1.lead_days', 'schedule.1.cutoff']);
    }

    public function test_product_can_be_linked_to_a_menu_ingredient(): void
    {
        $supplier = $this->supplier('Ortofrutta', 'ortofrutta@example.test');
        $ingredient = DigitalMenuIngredient::create(['name' => ['it' => 'Pomodoro'], 'unit' => 'kg']);

        $this->post(route('shopping.product.store'), [
            'supplier_id' => $supplier->id,
            'product_id' => 'P001',
            'name' => 'Pomodori confezione',
            'category_name' => 'Ortofrutta',
            'price' => '3.50',
            'unit_name' => 'kg',
            'pack_quantity' => '2.5',
            'minimum_order_quantity' => '1',
            'ingredient_id' => $ingredient->id,
            'active' => '1',
        ])->assertSessionHasNoErrors()->assertRedirectToRoute('shopping.products', ['supplier' => $supplier->id]);

        $this->assertTrue(ShoppingProduct::sole()->ingredient->is($ingredient));
        $this->get(route('shopping.products'))->assertOk()->assertSee('Ingrediente menu · Pomodoro');
    }

    public function test_csv_preview_reports_changes_and_confirmation_preserves_ingredient_links(): void
    {
        $supplier = $this->supplier('Ortofrutta', 'ortofrutta@example.test');
        $other = $this->supplier('Altro fornitore', 'altro@example.test');
        $this->product($other, 'Pomodori altro fornitore');
        $ingredient = DigitalMenuIngredient::create(['name' => ['it' => 'Pomodoro'], 'unit' => 'kg']);

        $row = 'P001,Pomodori,3.50,Ortofrutta,kg,2.5,1,20,4';
        $this->preview($supplier, $row)->assertRedirectToRoute('shopping.import')
            ->assertSessionHas('shopping.import.changes.create', 1);
        $this->get(route('shopping.import'))->assertOk()->assertSee('1 da creare');
        $this->assertDatabaseCount('shopping_products', 1);
        $this->confirmPreview()->assertRedirectToRoute('shopping.products', ['supplier' => $supplier->id]);

        $product = $supplier->products()->sole();
        $product->update(['ingredient_id' => $ingredient->id]);
        $this->preview($supplier, $row)->assertSessionHas('shopping.import.changes.unchanged', 1);

        $this->preview($supplier, str_replace('3.50', '4.20', $row))->assertSessionHas('shopping.import.changes.update', 1);
        $this->confirmPreview()->assertSessionHasNoErrors();
        $this->assertSame('4.2000', $product->refresh()->price);
        $this->assertTrue($product->ingredient->is($ingredient));
        $this->assertSame('Pomodori altro fornitore', $other->products()->sole()->name);
        $this->assertDatabaseCount('shopping_products', 2);
    }

    public function test_csv_rejects_duplicates_and_stale_previews(): void
    {
        $supplier = $this->supplier('Ortofrutta', 'ortofrutta@example.test');
        $product = $this->product($supplier, 'Pomodori');
        $row = 'P001,Pomodori,3.50,Ortofrutta,kg,2.5,1,20,4';
        $this->preview($supplier, $row . "\n" . $row)->assertSessionHasErrors('file');
        $this->assertStringContainsString('Riga 3, product_id', session('errors')->first('file'));

        $this->preview($supplier, $row)->assertSessionHas('shopping.import.changes.update', 1);
        $product->update(['price' => '9.99']);
        $this->confirmPreview()->assertRedirectToRoute('shopping.import')->assertSessionHasErrors('file');
        $this->assertSame('9.9900', $product->refresh()->price);
    }

    public function test_checkout_splits_orders_and_emails_only_the_matching_supplier_document(): void
    {
        $first = $this->supplier('Ortofrutta', 'ortofrutta@example.test');
        $second = $this->supplier('Pescheria', 'pescheria@example.test');
        $tomatoes = $this->product($first, 'Pomodori riservati');
        $fish = $this->product($second, 'Polpo riservato');

        $this->post(route('shopping.cart.item', $tomatoes), ['quantity' => 1])->assertSessionHasErrors('order');
        $this->post(route('shopping.cart.item', $tomatoes), ['quantity' => 3])->assertSessionHas('shopping.cart.' . $tomatoes->id, 3);
        $this->post(route('shopping.cart.item', $fish), ['quantity' => 2])->assertSessionHas('shopping.cart.' . $fish->id, 2);
        $operation = $this->cartOperation();
        $this->post(route('shopping.checkout'), ['operation' => $operation])->assertRedirectToRoute('shopping.orders');
        $this->post(route('shopping.checkout'), ['operation' => $operation])->assertSessionHasErrors('order');
        $this->assertDatabaseCount('shopping_orders', 2);
        $this->assertCount(2, $this->emails());

        $orders = ShoppingOrder::all()->keyBy('supplier_id');
        $order = $orders->get($first->id);
        $this->assertNotSame($order->uuid, $orders->get($second->id)->uuid);
        $this->assertSame('sent', $order->documents()->sole()->email_status);
        $tomatoes->update(['name' => 'Listino aggiornato']);
        $message = $this->emails()->first(fn ($email) => $email->getTo()[0]->getAddress() === $first->email);
        $link = $this->emailLink($message);
        $this->assertStringContainsString($order->uuid, $link);

        auth()->forgetGuards();
        $this->assertGuest();
        $this->get($link)->assertOk()->assertSee('Pomodori riservati')->assertSee('Via delle Rose 12')
            ->assertSee($this->admin->email)->assertDontSee('Polpo riservato')->assertDontSee('Listino aggiornato')
            ->assertDontSee('app-sidebar')->assertDontSee('<form', false);
        $this->get($link . '&extra=1')->assertForbidden();
        $this->get(route('shopping.public.order', ['uuid' => $order->uuid]))->assertForbidden();

        $this->actingAs($this->admin)->post(route('shopping.document.revoke', $order->documents()->sole()))
            ->assertRedirectToRoute('shopping.order', $order);
        auth()->forgetGuards();
        $this->get($link)->assertNotFound();
    }

    public function test_partial_receipt_reports_issues_and_replaying_it_does_not_send_twice(): void
    {
        $supplier = $this->supplier('Ortofrutta', 'ortofrutta@example.test');
        $order = $this->buy($this->product($supplier, 'Pomodori'), 5);
        $url = route('shopping.receipt', $order);
        $receipt = [
            'operation' => (string) Str::uuid(),
            'lines' => [['received' => 2, 'missing' => 1, 'damaged' => 1, 'note' => 'Imballo rotto']],
        ];
        $this->post($url, $receipt)->assertRedirectToRoute('shopping.order', $order);
        $this->post($url, $receipt)->assertRedirectToRoute('shopping.order', $order);
        $this->assertCount(2, $this->emails());
        $message = $this->emails()->last();
        $this->assertSame($supplier->email, $message->getTo()[0]->getAddress());
        $this->assertStringContainsString('mancanti 1, danneggiati 1. Imballo rotto', $message->getTextBody());
        auth()->forgetGuards();
        $this->assertGuest();
        $this->get($this->emailLink($message))->assertOk()->assertSee('Imballo rotto')->assertDontSee('<form', false);

        $this->actingAs($this->admin);
        $this->post($url, ['operation' => (string) Str::uuid(), 'lines' => [['received' => 3]]])
            ->assertSessionHasErrors('order');
        $this->post($url, ['operation' => (string) Str::uuid(), 'lines' => [['received' => 2]]])
            ->assertRedirectToRoute('shopping.order', $order);
        $this->assertCount(3, $this->emails());
        $this->get(route('shopping.orders'))->assertOk()->assertSee('Scarico completato · Con segnalazioni');
    }

    public function test_unsent_email_can_be_retried_with_the_corrected_supplier_address(): void
    {
        Event::listen(MessageSending::class, fn () => false);
        $supplier = $this->supplier('Ortofrutta', 'ortofrutta@example.test');
        $order = $this->buy($this->product($supplier, 'Pomodori'), 2);
        $document = $order->documents()->sole();
        $this->assertSame('failed', $document->email_status);
        $this->assertCount(0, $this->emails());

        Event::forget(MessageSending::class);
        $supplier->update(['email' => 'nuovi.ordini@example.test']);
        $this->post(route('shopping.document.retry', $document))->assertRedirectToRoute('shopping.order', $order);
        $this->assertSame('sent', $document->refresh()->email_status);
        $this->assertSame('nuovi.ordini@example.test', $this->emails()->sole()->getTo()[0]->getAddress());
        $this->assertDatabaseCount('shopping_documents', 1);
    }

    public function test_checkout_keeps_the_cart_if_a_supplier_has_no_email(): void
    {
        $first = $this->supplier('Ortofrutta', 'ortofrutta@example.test');
        $second = $this->supplier('Pescheria', null);
        $tomatoes = $this->product($first, 'Pomodori');
        $fish = $this->product($second, 'Polpo');
        $this->post(route('shopping.cart.item', $tomatoes), ['quantity' => 2]);
        $this->post(route('shopping.cart.item', $fish), ['quantity' => 2]);

        $this->post(route('shopping.checkout'), ['operation' => $this->cartOperation()])
            ->assertSessionHasErrors('order')
            ->assertSessionHas('shopping.cart.' . $tomatoes->id, 2)
            ->assertSessionHas('shopping.cart.' . $fish->id, 2);
        $this->assertDatabaseCount('shopping_orders', 0);
        $this->assertCount(0, $this->emails());
    }

    private function supplier(string $name, ?string $email): ShoppingSupplier
    {
        return ShoppingSupplier::create(['name' => $name, 'email' => $email, 'active' => true, 'departments' => [], 'schedule' => []]);
    }

    private function product(ShoppingSupplier $supplier, string $name): ShoppingProduct
    {
        return $supplier->products()->create([
            'product_id' => 'P001',
            'name' => $name,
            'category_name' => 'Alimentari',
            'unit_name' => 'kg',
            'pack_quantity' => 2.5,
            'minimum_order_quantity' => 2,
            'price' => 3.25,
            'stock_quantity' => 20,
            'active' => true,
        ]);
    }

    private function preview(ShoppingSupplier $supplier, string $rows): TestResponse
    {
        $header = 'product_id,name,price,category_name,unit_name,pack_quantity,minimum_order_quantity,stock_quantity,vat';
        $file = UploadedFile::fake()->createWithContent('listino.csv', $header . "\n" . $rows . "\n");

        return $this->post(route('shopping.import.preview'), ['supplier_id' => $supplier->id, 'file' => $file]);
    }

    private function confirmPreview(): TestResponse
    {
        return $this->post(route('shopping.import.confirm'), ['token' => session('shopping.import.token')]);
    }

    private function cartOperation(): string
    {
        $this->get(route('shopping.cart'))->assertOk();

        return session('shopping.checkout');
    }

    private function buy(ShoppingProduct $product, int $quantity): ShoppingOrder
    {
        $this->post(route('shopping.cart.item', $product), ['quantity' => $quantity])->assertSessionHasNoErrors();
        $this->post(route('shopping.checkout'), ['operation' => $this->cartOperation()])
            ->assertRedirectToRoute('shopping.orders');

        return ShoppingOrder::sole();
    }

    /** @return Collection<int, Email> */
    private function emails(): Collection
    {
        return Mail::mailer('array')->getSymfonyTransport()->messages()->map(fn ($message) => $message->getOriginalMessage());
    }

    private function emailLink(Email $email): string
    {
        return Str::afterLast($email->getTextBody(), "\n");
    }
}
