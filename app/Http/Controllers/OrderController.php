<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\StoreCustomerDataRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\StoreCheckBookingRequest;
use App\Models\Paket;
use App\Models\PaketTransaction;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;

class OrderController extends Controller
{
    //
    protected $orderService;

    public function __construct(OrderService $orderService){
        $this->orderService = $orderService;
    }

    public function saveOrder(StoreOrderRequest $request, Paket $paket){
        //dd('SAVE ORDER MASUK', $paket->id);
        // $validated = $request->validated();
        // $validated['paket_id'] = $paket->id;
        // $this->orderService->beginOrder($validated);

        // return redirect()->route('front.booking');
        $validated = $request->validated();
    $validated['paket_id'] = $paket->id;

    $this->orderService->beginOrder($validated);
return redirect()->route('front.booking');
    // dd(
    //     'SESSION SET',
    //     session()->all()
    // );
    }

    public function booking(){
       // $data = $this->orderService->getOrderDetails();
       // dd($data);
       // return view('order.order', $data);
    //      try {
    //     $data = $this->orderService->getOrderDetails();
    //     return view('order.order', $data);
    // } catch (\Exception $e) {
    //     return redirect()
    //         ->route('front.index')
    //         ->with('error', $e->getMessage());
    // }
       // dd(session('orderData'));
    // dd(
    //     'MASUK BOOKING',
    //     session()->all()
    // );

    $data = $this->orderService->getOrderDetails();
    return view('order.order', $data);
    }

    public function customerData(){

        $data = $this->orderService->getOrderDetails();
        return view('order.customer_data', $data);

    }

    public function saveCustomerData(StoreCustomerDataRequest $request){
        $validated = $request->validated();
        $this->orderService->updateCustomerData($validated);
        return redirect()->route('front.payment');
    }

    public function payment()
    {
        //dd($this->orderService->getOrderDetails());
        //dd(session()->all());
        // $this->orderService->prepareMidtransTransaction();
        // $data = $this->orderService->getOrderDetails();
        // $data['snapToken'] = $this->orderService->getSnapToken();
        // return view('order.payment', $data);

    //     try {
    //     $this->orderService->prepareMidtransTransaction();
    //     $data = $this->orderService->getOrderDetails();
    //     $data['snapToken'] = $this->orderService->getSnapToken();

    //     return view('order.payment', $data);
    // } catch (\Exception $e) {
    //     session()->forget('orderData');
    //     return redirect()->route('front.index')->with('error', 'Order tidak valid');
    // }

    $this->orderService->prepareMidtransTransaction();
    $data = $this->orderService->getOrderDetails();
    $data['snapToken'] = $this->orderService->getSnapToken();
    $orderData = session('orderData');
    // return view('order.payment', $data);
       return view('order.payment', [
        'snapToken' => $data['snapToken'],
        'paketTransactionId' => $orderData['paket_transaction_id'],
        'orderData' => $data['orderData'],
        'paket' => $data['paket'],
    ]);
    }

   public function paymentConfirm(StorePaymentRequest $request)
    {
    //    $validated = $request->validated();
    //    $paketTransactionId = $this->orderService->paymentConfirm($validated);

    //    if ($paketTransactionId) {
    //        return redirect()->route('front.order_finished', $paketTransactionId);
    //    }

       return redirect()->route('front.index')->withErrors(['error' => 'Payment failed. Please try again.']);
   }

    public function orderFinished(PaketTransaction $paketTransaction){
        return view('order.order_finished', compact('paketTransaction'));
    }

    public function checkBooking()
    {
        return view('order.my_order');
    }

    public function checkBookingDetails(StoreCheckBookingRequest $request)
    {
        //dd($request->all());
        $validated = $request->validated();

        $orderDetails = $this->orderService->getMyOrderDetails($validated);

        if ($orderDetails) {
            return view('order.my_order_details', compact('orderDetails'));
        }

        return redirect()
            ->route('front.check_booking')
            ->withErrors(['error' => 'Transaction not found']);
    }

    // public function snapToken()
    // {
    //     $data = $this->orderService->getOrderDetails();
    //     $orderData = $data['orderData'];
    //     $paket = $data['paket'];

    //     Config::$serverKey = config('midtrans.server_key');
    //     Config::$isProduction = config('midtrans.is_production');
    //     Config::$isSanitized = true;
    //     Config::$is3ds = true;

    //     $params = [
    //         'transaction_details' => [
    //             'order_id' => 'TRX-' . time(),
    //             'gross_amount' => (int) $orderData['grand_total_amount'],
    //         ],
    //         'customer_details' => [
    //             'first_name' => $orderData['name'],
    //             'email' => $orderData['email'],
    //             'phone' => $orderData['phone'],
    //         ],
    //         'item_details' => [
    //             [
    //                 'id' => $paket->id,
    //                 'price' => (int) $paket->price,
    //                 'quantity' => 1,
    //                 'name' => $paket->name,
    //             ],
    //         ],
    //     ];

    //     $snapToken = Snap::getSnapToken($params);

    //     return response()->json([
    //         'snap_token' => $snapToken,
    //     ]);
    // }



}
