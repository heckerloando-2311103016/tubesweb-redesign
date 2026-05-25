<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{asset('output.css')}}" rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
</head>

<body class="bg-[#EEF2F7] font-[Poppins]">

    <div class="w-full max-w-[640px] mx-auto pb-[160px]">

        <!-- TOP -->
        <div class="flex items-center justify-between px-4 pt-10 mb-5">

            <a href="{{route('front.customer_data')}}">

                <div class="w-10 h-10 rounded-full bg-white
                    flex items-center justify-center shadow-sm">

                    <img
                        src="{{asset('assets/images/icons/back.svg')}}"
                        class="w-4"
                        alt="icon">

                </div>

            </a>

            <h1 class="font-bold text-xl">
                Review & Payment
            </h1>

            <div class="w-10"></div>

        </div>

        <!-- ORDER -->
        <section class="bg-white rounded-[20px]
            mx-4 p-5 mb-4 shadow-sm">

            <h2 class="font-bold text-2xl mb-5">
                Your Order
            </h2>

            <div class="flex items-center gap-4">

                <div class="w-24 h-24 rounded-[18px]
                    bg-[#F3F4F6]
                    overflow-hidden shrink-0">

                    <img
                        src="{{Storage::url($paket->photos()->latest()->first()->photo)}}"
                        class="w-full h-full object-cover"
                        alt="">

                </div>

                <div class="flex-1">

                    <h3 class="font-bold text-xl leading-8">
                        {{$paket->name}}
                    </h3>

                    <p class="text-gray-500 text-sm mt-1 leading-6">
                        Paket internet pilihan terbaik untuk kebutuhan anda
                    </p>

                </div>

            </div>

            <hr class="my-5 border-[#E5E7EB]">

            <div class="flex items-center justify-between">

                <p class="font-semibold">
                    Price
                </p>

                <p class="font-bold text-2xl text-[#2563EB]">
                    Rp {{number_format($paket->price, 0, ',', '.')}}
                </p>

            </div>

        </section>

        <!-- CUSTOMER -->
        <section class="bg-white rounded-[20px]
            mx-4 p-5 mb-4 shadow-sm">

            <h2 class="font-bold text-2xl mb-5">
                Customer
            </h2>

            <div class="space-y-5">

                <!-- ITEM -->
                <div class="flex gap-4">

                    <img
                        src="{{asset('assets/images/icons/user.svg')}}"
                        class="w-6 h-6 mt-1"
                        alt="icon">

                    <div>

                        <p class="text-sm text-gray-500">
                            Name
                        </p>

                        <p class="font-bold text-lg">
                            {{$orderData['name']}}
                        </p>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="flex gap-4">

                    <img
                        src="{{asset('assets/images/icons/call.svg')}}"
                        class="w-6 h-6 mt-1"
                        alt="icon">

                    <div>

                        <p class="text-sm text-gray-500">
                            Phone No.
                        </p>

                        <p class="font-bold text-lg">
                            {{$orderData['phone']}}
                        </p>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="flex gap-4">

                    <img
                        src="{{asset('assets/images/icons/sms.svg')}}"
                        class="w-6 h-6 mt-1"
                        alt="icon">

                    <div>

                        <p class="text-sm text-gray-500">
                            Email
                        </p>

                        <p class="font-bold text-lg break-all">
                            {{$orderData['email']}}
                        </p>

                    </div>

                </div>

                <!-- ITEM -->
                <div class="flex gap-4">

                    <img
                        src="{{asset('assets/images/icons/house-2.svg')}}"
                        class="w-6 h-6 mt-1"
                        alt="icon">

                    <div>

                        <p class="text-sm text-gray-500">
                            Delivery to
                        </p>

                        <p class="font-bold leading-7">
                            {{$orderData['address']}}, {{$orderData['post_code']}}, {{$orderData['city']}}
                        </p>

                    </div>

                </div>

            </div>

        </section>

        <!-- PAYMENT -->
        <section class="bg-white rounded-[20px]
            mx-4 p-5 mb-4 shadow-sm">

            <h2 class="font-bold text-2xl mb-5">
                Payment Details
            </h2>

            <div class="space-y-4">

                <div class="flex justify-between">

                    <p>Sub Total</p>

                    <p class="font-bold">
                        Rp {{number_format($orderData['sub_total_amount'], 0, ',', '.')}}
                    </p>

                </div>

                <div class="flex justify-between">

                    <p>Promo Code</p>

                    <p class="font-bold">
                        {{$orderData['promo_code']}}
                    </p>

                </div>

                <div class="flex justify-between">

                    <p>Discount</p>

                    <p class="font-bold text-red-500">
                        - Rp {{number_format($orderData['total_discount_amount'], 0, ',', '.')}}
                    </p>

                </div>

                <div class="flex justify-between">

                    <p>PPN 11%</p>

                    <p class="font-bold">
                        + Rp {{number_format($orderData['total_tax'], 0, ',', '.')}}
                    </p>

                </div>

            </div>

            <!-- TOTAL -->
            <div class="mt-6 rounded-[18px]
                bg-[#F4F8FF]
                border border-[#DCE7FF]
                p-4">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-gray-500">
                            Grand Total
                        </p>

                        <h2 class="font-bold text-3xl text-[#2563EB] mt-1">
                            Rp {{number_format($orderData['grand_total_amount'], 0, ',', '.')}}
                        </h2>

                    </div>

                </div>

            </div>

        </section>

        <!-- SECURITY -->
        <section class="bg-white rounded-[20px]
            mx-4 p-5 shadow-sm">

            <div class="flex items-start gap-4">

                <img
                    src="{{asset('assets/images/icons/shield-tick.svg')}}"
                    class="w-8 h-8"
                    alt="icon">

                <div>

                    <p class="font-bold text-lg">
                        Pembayaran Aman
                    </p>

                    <p class="text-gray-500 text-sm leading-6 mt-1">
                        Transaksi anda terlindungi dan terenkripsi dengan aman.
                    </p>

                </div>

            </div>

        </section>

    </div>

    <!-- STICKY PAYMENT -->
    <div class="fixed bottom-0 left-0 right-0 z-50">

        <div class="w-full max-w-[640px] mx-auto p-4">

            <div class="bg-white rounded-[24px]
                shadow-2xl border border-[#E5E7EB]
                p-4">

                <div class="flex items-center justify-between gap-4">

                    <div>

                        <p class="text-sm text-gray-500">
                            Total Payment
                        </p>

                        <h2 class="font-bold text-2xl text-[#2563EB]">
                            Rp {{number_format($orderData['grand_total_amount'], 0, ',', '.')}}
                        </h2>

                    </div>

                    <button
                        id="pay-button"
                        type="button"
                        class="bg-[#2563EB]
                        hover:bg-[#1D4ED8]
                        transition-all duration-300
                        rounded-full
                        px-6 py-3
                        text-white
                        font-bold
                        shadow-lg">

                        Confirm & Pay

                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- MIDTRANS -->
    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}">
    </script>

    <script>
        document.getElementById('pay-button').addEventListener('click', function () {

            snap.pay("{{ $snapToken }}", {

                onSuccess: function () {
                    window.location.href = "/order/finished/{{ $orderData['paket_transaction_id'] }}";
                },

                onPending: function () {
                    window.location.href = "/order/finished/{{ $orderData['paket_transaction_id'] }}";
                },

                onError: function () {
                    alert("Pembayaran gagal");
                }

            });

        });
    </script>

</body>

</html>