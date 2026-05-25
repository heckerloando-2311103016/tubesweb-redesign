<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Paket;
use App\Models\PaketTransaction;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\PromoCodeRepository;
use App\Repositories\Contracts\PromoCodeRepositoryInterface;
use App\Repositories\Contracts\PaketRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
        protected $categoryRepository;
        protected $promoCodeRepository;
        protected $orderRepository;
        protected $paketRepository;

        public function __construct(PromoCodeRepositoryInterface $promoCodeRepository,
                                    CategoryRepositoryInterface $categoryRepository,
                                    OrderRepositoryInterface $orderRepository,
                                    PaketRepositoryInterface $paketRepository)
        {
            $this->categoryRepository = $categoryRepository;
            $this->promoCodeRepository = $promoCodeRepository;
            $this->orderRepository = $orderRepository;
            $this->paketRepository = $paketRepository;
        }

        public function beginOrder(array $data)
    {
        // $orderData = [
        //     'paket_id' => $data['paket_id'],
        // ];

        // $this->orderRepository->saveToSession($orderData);

        // reset session order lama
        session()->forget('orderData');

        $orderData = [
            'paket_id' => $data['paket_id'],
        ];

        $this->orderRepository->saveToSession($orderData);
    }

    public function getMyOrderDetails(array $validated)
    {
        return $this->orderRepository->findByTrxIdAndPhoneNumber($validated['booking_trx_id'],
                $validated['phone']
            );
    }

//     public function getOrderDetails()
// {
//     $orderData = $this->orderRepository->getOrderDataFromSession();

//     if (!isset($orderData['paket_id'])) {
//         throw new \Exception('Paket belum dipilih');
//     }

//     $paket = Paket::findOrFail($orderData['paket_id']);

//     // HITUNG AMOUNT DARI PAKET (BUKAN SESSION)
//     $subTotal = $paket->price;
//     $taxRate = 0.11;
//     $totalTax = $subTotal * $taxRate;
//    // $discount = $orderData['discount_amount'] ?? 0;
//     $discount = $orderData['total_discount_amount']
//     ?? $orderData['discount']
//     ?? $orderData['discount_amount']
//     ?? 0;
//     $grandTotal = $subTotal + $totalTax - $discount;

//     // SET DEFAULT AGAR VIEW AMAN
//     $orderData = array_merge([
//         'name' => null,
//         'email' => null,
//         'phone' => null,
//         'address' => null,
//         'city' => null,
//         'post_code' => null,

//         'discount_amount' => 0,
//         'sub_total_amount' => $subTotal,
//         'total_tax' => $totalTax,          // 🔥 INI PENTING
//         'grand_total_amount' => $grandTotal,
//     ], $orderData);

//     return [
//         'orderData' => $orderData,
//         'paket' => $paket,
//     ];
// }

public function getOrderDetails()
{
    $orderData = $this->orderRepository->getOrderDataFromSession();

    if (!isset($orderData['paket_id'])) {
        throw new \Exception('Paket belum dipilih');
    }

    $paket = Paket::findOrFail($orderData['paket_id']);

    $subTotal = $paket->price;
    $taxRate = 0.11;
    $totalTax = $subTotal * $taxRate;

    $discount = $orderData['total_discount_amount']
        ?? $orderData['discount']
        ?? $orderData['discount_amount']
        ?? 0;

    $grandTotal = $subTotal + $totalTax - $discount;

    $orderData = array_merge([
        'name' => null,
        'email' => null,
        'phone' => null,
        'address' => null,
        'city' => null,
        'post_code' => null,

        // 🔥 DISAMAKAN
        'discount_amount' => $discount,

        'sub_total_amount' => $subTotal,
        'total_tax' => $totalTax,
        'grand_total_amount' => $grandTotal,
    ], $orderData);

    return [
        'orderData' => $orderData,
        'paket' => $paket,
    ];
}


//     public function getOrderDetails()
// {
//     $orderData = $this->orderRepository->getOrderDataFromSession();

//     if (!isset($orderData['paket_id'])) {
//         throw new \Exception('Paket belum dipilih');
//     }

//     $paket = Paket::findOrFail($orderData['paket_id']);

//     // HITUNG AMOUNT DARI PAKET (BUKAN SESSION)
//     $subTotal = $paket->price;
//     $taxRate = 0.11;
//     $tax = $subTotal * $taxRate;
//     $discount = $orderData['discount_amount'] ?? 0;

//     $grandTotal = $subTotal + $tax - $discount;

//     // SET DEFAULT AGAR VIEW AMAN
//     $orderData = array_merge([
//         'name' => null,
//         'email' => null,
//         'phone' => null,
//         'address' => null,
//         'city' => null,
//         'post_code' => null,
//         'discount_amount' => 0,
//         'sub_total_amount' => $subTotal,
//         'tax_amount' => $tax,
//         'grand_total_amount' => $grandTotal,
//     ], $orderData);

//     return [
//         'orderData' => $orderData,
//         'paket' => $paket,
//     ];
// }


    // public function getOrderDetails()
    // {
    //     //$orderData = $this->orderRepository->getOrderDataFromSession();
    //    // $paket = $this->paketRepository->find($orderData['paket_id']);

    //     // $session = $this->orderRepository->getOrderDataFromSession();
    //     // if (!isset($session['orderData'])) {
    //     //     throw new \Exception('Order session tidak ditemukan');
    //     // }
    //     // $orderData = $session['orderData'];
    //     // $paket = $this->paketRepository->find($orderData['paket_id']);

    //     // $subTotalAmount = $paket->price;

    //     // $taxRate = 0.11;
    //     // $totalTax = $subTotalAmount * $taxRate;

    //     // $grandTotalAmount = $subTotalAmount + $totalTax;

    //     // $orderData['sub_total_amount'] = $subTotalAmount;
    //     // $orderData['total_tax'] = $totalTax;
    //     // $orderData['grand_total_amount'] = $grandTotalAmount;

    //     // return compact('orderData', 'paket');

    //     $orderData = $this->orderRepository->getOrderDataFromSession();

    // if (!isset($orderData['paket_id'])) {
    //     throw new \Exception('Paket belum dipilih');
    // }

    // $paket = $this->paketRepository->find($orderData['paket_id']);

    // $subTotalAmount = $paket->price;
    // $taxRate = 0.11;
    // $totalTax = $subTotalAmount * $taxRate;

    // $grandTotalAmount = $subTotalAmount + $totalTax;

    // // AMAN: set default
    // $orderData['sub_total_amount'] = $subTotalAmount;
    // $orderData['total_tax'] = $totalTax;
    // $orderData['grand_total_amount'] = $grandTotalAmount;
    // $orderData['total_discount_amount'] = $orderData['total_discount_amount'] ?? 0;
    // $orderData['promo_code_id'] = $orderData['promo_code_id'] ?? null;
    // $orderData['promo_code'] = $orderData['promo_code'] ?? null;

    // return compact('orderData', 'paket');
    // }

    public function prepareMidtransTransaction()
    {
        $orderData = $this->orderRepository->getOrderDataFromSession();

        // Kalau transaksi belum dibuat
        if (!isset($orderData['paket_transaction_id'])) {

            $trx = $this->orderRepository->createTransaction([
                'paket_id'            => $orderData['paket_id'],
                'name'                => $orderData['name'],
                'email'               => $orderData['email'],
                'phone'               => $orderData['phone'],
                'city'                => $orderData['city'],
                'address'             => $orderData['address'],
                'discount_amount'     => $orderData['total_discount_amount'] ?? 0,
                'post_code'           => $orderData['post_code'], // ✅ WAJIB
                'sub_total_amount'    => $orderData['sub_total_amount'],
                'grand_total_amount'  => $orderData['grand_total_amount'],
                'is_paid'             => false,
                'payment_status' => 'pending',
                'booking_trx_id'      => PaketTransaction::generateUniqueTrxId(),
            ]);


            // simpan ID ke session
            $this->orderRepository->updateSessionData([
            'paket_transaction_id' => $trx->id,
            'booking_trx_id'       => $trx->booking_trx_id,
             ]);
        }

        return $this->orderRepository->getOrderDataFromSession();
    }

    public function getSnapToken()
    {
        $orderData = $this->orderRepository->getOrderDataFromSession();

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        $params = [
            'transaction_details' => [
                'order_id' => $orderData['booking_trx_id'],
                'gross_amount' => (int) $orderData['grand_total_amount'],
            ],
            'customer_details' => [
                'first_name' => $orderData['name'],
                'email' => $orderData['email'],
                'phone' => $orderData['phone'],
            ],
        ];

        return Snap::getSnapToken($params);
    }


    public function applyPromoCode(string $code, int $subTotalAmount)
    {
        $promo = $this->promoCodeRepository->findByCode($code);

        if ($promo) {
            $discount = $promo->discount_amount; // 300rb
            $grandTotalAmount = $subTotalAmount - $discount; // 700rb
            $promoCodeId = $promo->id;

            return [
                'discount' => $discount,
                'grandTotalAmount' => $grandTotalAmount,
                'promoCodeId' => $promoCodeId,
            ];
        }

        return ['error' => 'Kode promo tidak tersedia!'];
    }

    public function saveBookingTransaction(array $data)
    {
        $this->orderRepository->saveToSession($data);
    }

    public function updateCustomerData(array $data)
    {
        $this->orderRepository->updateSessionData($data);
    }


        public function paymentConfirm(array $validated)
        {
            $orderData = $this->orderRepository->getOrderDataFromSession();
            $paketTransactionId = null;

            try {
                DB::transaction(function () use ($validated, &$paketTransactionId, $orderData) {

                    if (isset($validated['proof'])) {
                        $proofPath = $validated['proof']->store('proofs', 'public');
                        $validated['proof'] = $proofPath;
                    }

                    $validated['name']              = $orderData['name'];
                    $validated['email']             = $orderData['email'];
                    $validated['phone']             = $orderData['phone'];
                    $validated['address']           = $orderData['address'];
                    $validated['post_code']         = $orderData['post_code'];
                    $validated['city']              = $orderData['city'];
                    $validated['sub_total_amount']  = $orderData['sub_total_amount'];
                    $validated['grand_total_amount'] = $orderData['grand_total_amount'];
                    $validated['discount_amount']   = $orderData['total_discount_amount'];
                    $validated['promo_code_id']     = $orderData['promo_code_id'];
                    $validated['paket_id']           = $orderData['paket_id'];

                    $validated['is_paid']           = false;
                    $validated['booking_trx_id']    = PaketTransaction::generateUniqueTrxId();

                    $newTransaction = $this->orderRepository->createTransaction($validated);

                    $paketTransactionId = $newTransaction->id;
                });

            } catch (\Exception $e) {
                Log::error('Error in payment confirmation: ' . $e->getMessage());
                session()->flash('error', $e->getMessage());
                return null;
            }

            return $paketTransactionId;
         }
}


