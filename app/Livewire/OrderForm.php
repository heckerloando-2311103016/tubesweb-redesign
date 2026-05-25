<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Paket;
use App\Models\PromoCode;
use App\Services\OrderService;

class OrderForm extends Component
{
    public Paket $paket;
    public $orderData;
    public $subTotalAmount;
    public $promoCode = null;
    public $promoCodeId = null;
    public $discount = 0;
    public $grandTotalAmount;
    public int $totalDiscountAmount = 0;
    public $name;
    public $email;
    protected $orderService;

    public function boot(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function mount(Paket $paket, $orderData)
    {
        $this->paket = $paket;
        $this->orderData = $orderData;
        $this->subTotalAmount = $paket->price;
        $this->grandTotalAmount = $paket->price;
    }



    public function updatedPromoCode()
    {

        if (!$this->promoCode){
        $this->discount = 0;
        $this->recalculate();
        return;
        }

        $promo = PromoCode::where('code', $this->promoCode)
            ->first();

        if (!$promo) {
            $this->discount = 0;
            session()->flash('error', 'Sorry, kode promo tersebut tidak tersedia<');
            $this->recalculate();
            return;
        }

        $this->discount = min(
            $promo->discount_amount,
            $this->subTotalAmount
        );

        session()->flash('message', 'Yeay! anda mendapatkan promo spesial');
        $this->recalculate();
    }



    // 🔥 INI PERHITUNGAN TERPUSAT
    protected function recalculate(): void
    {
        $this->subTotalAmount = $this->paket->price;

        $this->totalDiscountAmount = $this->discount ?? 0;

        $this->grandTotalAmount = max(
            0,
            $this->subTotalAmount - $this->discount
        );
    }

    public function rules()
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
        ];
    }

    protected function gatherBookingData(array $validatedData): array
    {
        return [
            'name'                  => $validatedData['name'],
            'email'                 => $validatedData['email'],
            'grand_total_amount'    => $this->grandTotalAmount,
            'sub_total_amount'      => $this->subTotalAmount,
            'total_discount_amount' => $this->totalDiscountAmount,
            'discount'              => $this->discount,
            'promo_code'            => $this->promoCode,
            'promo_code_id'         => $this->promoCodeId,
        ];
    }

    public function submit()
    {
        $validatedData = $this->validate();

        $bookingData = $this->gatherBookingData($validatedData);

        $this->orderService->updateCustomerData($bookingData);

        return redirect()->route('front.customer_data');
    }


    public function render()
    {
        return view('livewire.order-form');
    }
}

