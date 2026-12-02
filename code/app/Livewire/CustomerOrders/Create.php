<?php

namespace App\Livewire\CustomerOrders;

use App\Livewire\Orders\Concerns\WithOrderCatalog;
use App\Models\Customer;
use App\Models\CustomerOrderNeighborhood;
use App\Models\DigitalMenuCategory;
use App\Services\BookingService;
use App\Services\Orders\OrderService;
use App\Services\Personnel\PersonnelPermissionsService as Permissions;
use App\Services\PhoneCountryService;
use App\Services\PublicOrders\OrderingSettings;
use App\Services\PublicOrders\StaffOrderService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Create extends Component
{
    use WithOrderCatalog;

    #[Locked]
    public string $tab = 'customer';

    #[Locked]
    public array $lines = [];

    public string $date = '';

    public string $time = '';

    public string $notes = '';

    public bool $productModal = false;

    #[Locked]
    public string $productId = '';

    #[Locked]
    public string $productCategoryId = '';

    #[Locked]
    public ?int $editingLine = null;

    public int $quantity = 1;

    public string $itemNotes = '';

    public array $added = [];

    public array $removed = [];

    #[Locked]
    public string $submissionId;

    #[Locked]
    public string $returnDate;

    #[Locked]
    public string $customerId = '';

    #[Locked]
    public ?int $displayedTotal = null;

    public string $customerSearch = '';

    public bool $newCustomer = false;

    public string $firstname = '';

    public string $lastname = '';

    public string $email = '';

    public string $phone = '';

    public string $phoneRegion = 'IT';

    public string $type = 'pickup';

    public string $address = '';

    public ?int $neighborhood = null;

    public function boot(): void
    {
        app(OrderService::class)->authorize(Permissions::CUSTOMER_ORDERS);
    }

    public function mount(): void
    {
        $this->submissionId = (string) Str::uuid();
        $date = request()->query('date');
        $this->returnDate = Validator::make(['date' => $date], ['date' => 'required|date_format:Y-m-d'])->passes()
            ? $date : today()->toDateString();
        $this->date = max($this->returnDate, today()->toDateString());
        $this->initializeCatalog();
    }

    public function selectCustomer(string $id): void
    {
        $this->customerId = Customer::findOrFail($id)->id;
        $this->newCustomer = false;
        $this->resetValidation();
    }

    public function changeCustomer(): void
    {
        $this->customerId = '';
        $this->newCustomer = false;
        $this->resetValidation();
    }

    public function startCustomer(): void
    {
        $this->changeCustomer();
        $this->newCustomer = true;
    }

    public function updatedType(): void
    {
        $this->resetValidation();
    }

    public function showTab(string $tab): void
    {
        abort_unless(in_array($tab, ['customer', 'order'], true), 404);
        $this->tab = $tab;
        $this->productModal = false;
        $this->resetValidation();
    }

    public function chooseProduct(string $productId): void
    {
        $category = DigitalMenuCategory::where('digital_menu_id', $this->menuId)->findOrFail($this->categoryId);
        $category->products()->findOrFail($productId);
        $this->reset(['quantity', 'itemNotes', 'added', 'removed', 'editingLine']);
        $this->resetValidation();
        $this->productId = $productId;
        $this->productCategoryId = $category->id;
        $this->productModal = true;
    }

    public function editLine(int $index): void
    {
        abort_unless(isset($this->lines[$index]), 404);
        $line = $this->lines[$index];
        $this->resetValidation();
        $this->editingLine = $index;
        $this->productId = $line['product_id'];
        $this->productCategoryId = $line['category_id'];
        $this->quantity = $line['quantity'];
        $this->itemNotes = $line['notes'];
        $this->added = $line['added'];
        $this->removed = $line['removed'];
        $this->productModal = true;
    }

    public function saveItem(StaffOrderService $service): void
    {
        abort_unless($this->productModal, 404);
        $line = [
            'category_id' => $this->productCategoryId,
            'product_id' => $this->productId,
            'quantity' => $this->quantity,
            'notes' => $this->itemNotes,
            'added' => $this->added,
            'removed' => $this->removed,
        ];
        if ($this->editingLine === null && count($this->lines) >= 100) {
            $this->addError('lines', __('customer_orders.messages.maximum_100_lines'));

            return;
        }
        $service->priceLines([$line]);
        $this->lines[$this->editingLine ?? count($this->lines)] = $line;
        $this->productModal = false;
    }

    public function removeLine(int $index): void
    {
        abort_unless(isset($this->lines[$index]), 404);
        array_splice($this->lines, $index, 1);
        $this->productModal = false;
        $this->resetValidation();
    }

    public function save(StaffOrderService $service): void
    {
        $this->resetValidation();
        if ($this->customerId === '' && ! $this->newCustomer) {
            $this->addError('customer', __('customer_orders.create.choose_customer'));

            return;
        }
        $order = $service->create($this->submissionId, [
            'type' => $this->type,
            'date' => $this->date,
            'time' => $this->time,
            'notes' => $this->notes,
            'address' => trim($this->address),
            'neighborhood' => $this->neighborhood,
        ], $this->lines, $this->customerId, [
            'firstname' => trim($this->firstname),
            'lastname' => trim($this->lastname) ?: null,
            'email' => trim($this->email) ?: null,
            'phone' => trim($this->phone) ?: null,
            'phone_region' => $this->phoneRegion,
        ], $this->displayedTotal);

        session()->flash('order_notice', __('customer_orders.create.saved'));
        $this->redirectRoute('customers-orders.show', ['order' => $order]);
    }

    public function render(StaffOrderService $service)
    {
        $priced = ['lines' => [], 'subtotal' => 0];
        $fee = 0;
        $previewError = null;
        $this->displayedTotal = null;
        if ($this->lines !== []) {
            try {
                $priced = $service->priceLines($this->lines);
                $fee = $this->type === 'delivery' ? app(OrderingSettings::class)->deliveryFee($priced['subtotal']) : 0;
                $this->displayedTotal = $priced['subtotal'] + $fee;
            } catch (ValidationException $exception) {
                $previewError = $exception->validator->errors()->first();
            }
        }

        $catalog = $this->tab === 'order' ? $this->catalogData(takeaway: true) : [];

        return view('livewire.customer-orders.create', $catalog + [
            'customer' => $this->customerId !== '' ? Customer::find($this->customerId) : null,
            'suggestions' => $this->customerId === '' && ! $this->newCustomer
                ? app(BookingService::class)->searchCustomersByTerm(mb_substr($this->customerSearch, 0, 100)) : [],
            'countries' => $this->newCustomer ? app(PhoneCountryService::class)->countries() : [],
            'neighborhoods' => $this->type === 'delivery' ? CustomerOrderNeighborhood::where('active', true)->orderBy('name')->get() : collect(),
            'priced' => $priced,
            'fee' => $fee,
            'previewError' => $previewError,
        ])->title(__('customer_orders.create.title'));
    }
}
