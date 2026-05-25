<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
        <style>
            body { font-family: 'Poppins', sans-serif; }
            /* Styling khusus untuk mekanisme akordeon */
            .accordion { max-height: 1000px; transition: all 0.5s ease-in-out; }
            .accordion:has(input:checked) { max-height: 70px; }
        </style>
    </head>
    <body class="bg-[#F5F5F0] text-[#2A2A2A]">
        <div class="relative flex flex-col w-full min-h-screen mx-auto pb-20">
            
            <div id="top-bar" class="flex justify-between items-center px-4 lg:px-10 py-10 mt-5">
                <a href="{{route('front.check_booking')}}" class="transition-transform hover:scale-110">
                    <img src="{{asset('assets/images/icons/back.svg')}}" class="w-10 h-10 lg:w-12 lg:h-12" alt="icon">
                </a>
                <div class="text-center">
                    <h1 class="font-bold text-lg lg:text-2xl leading-tight">Booking Details</h1>
                    <p class="text-xs lg:text-sm text-gray-400">Order Information & Progress</p>
                </div>
                <div class="dummy-btn w-10 lg:w-12"></div>
            </div>

            <main class="grid grid-cols-1 lg:grid-cols-2 gap-8 px-4 lg:px-10 max-w-screen-xl mx-auto w-full">
                
                <section id="your-order" class="accordion flex flex-col rounded-[32px] p-6 gap-6 bg-white shadow-sm border border-gray-100 overflow-hidden">
                    <label class="group flex items-center justify-between cursor-pointer">
                        <h2 class="font-bold text-xl lg:text-2xl leading-tight">Your Order</h2>
                        <img src="{{asset('assets/images/icons/arrow-up.svg')}}" class="w-7 h-7 transition-all duration-300 group-has-[:checked]:rotate-180" alt="icon">
                        <input type="checkbox" class="hidden">
                    </label>
                    
                    <div class="flex items-center gap-5 mt-2">
                        <div class="flex shrink-0 w-24 h-24 lg:w-32 lg:h-32 rounded-[24px] bg-[#F8F8F9] p-2 border border-gray-100 overflow-hidden">
                            <img src="{{Storage::url($orderDetails->paket->photos()->latest()->first()->photo)}}" class="w-full h-full object-contain" alt="thumbnail">
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-bold text-[#3B82F6] uppercase tracking-wider">Item Name</span>
                            <h3 class="font-bold text-lg lg:text-xl leading-tight">
                                {{$orderDetails->paket->name}}
                            </h3>
                        </div>
                    </div>

                    <hr class="border-[#EAEAED]">

                    <div class="flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-gray-500">Price</p>
                            <p class="font-bold">Rp {{number_format($orderDetails->paket->price, 0, ',', '.')}}</p>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-[#F8F8F9] rounded-2xl">
                            <p class="font-bold text-lg lg:text-xl">Grand Total</p>
                            <p class="font-bold text-2xl lg:text-3xl text-[#2563EB]">
                                Rp {{number_format($orderDetails->grand_total_amount, 0, ',', '.')}}
                            </p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-gray-500">Checkout At</p>
                            <p class="font-bold">{{$orderDetails->created_at->format('d M Y, H:i')}}</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-gray-500">Payment Status</p>
                            @if($orderDetails->is_paid)
                                <span class="rounded-full px-4 py-1.5 bg-[#2563EB] font-bold text-xs lg:text-sm text-white shadow-sm shadow-[#2563EB]/30">SUCCESS</span>
                            @else
                                <span class="rounded-full px-4 py-1.5 bg-[#2A2A2A] font-bold text-xs lg:text-sm text-white shadow-sm shadow-black/20">PENDING</span>
                            @endif
                        </div>
                    </div>
                </section>

                <section id="customer" class="accordion flex flex-col rounded-[32px] p-6 gap-6 bg-white shadow-sm border border-gray-100 overflow-hidden h-fit">
                    <label class="group flex items-center justify-between cursor-pointer">
                        <h2 class="font-bold text-xl lg:text-2xl leading-tight">Customer Info</h2>
                        <img src="{{asset('assets/images/icons/arrow-up.svg')}}" class="w-7 h-7 transition-all duration-300 group-has-[:checked]:rotate-180" alt="icon">
                        <input type="checkbox" class="hidden">
                    </label>

                    <div class="grid grid-cols-1 gap-5 mt-2">
                        <div class="flex items-center gap-5">
                            <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center shadow-sm">
                                <img src="{{asset('assets/images/icons/delivery.svg')}}" class="w-5 h-5" alt="icon">
                            </div>
                            <div class="flex flex-col">
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Booking ID</p>
                                <p class="font-bold text-lg text-[#3B82F6]" style="-webkit-text-stroke: 0.5px #2A2A2A;">{{$orderDetails->booking_trx_id}}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-5">
                            <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center shadow-sm">
                                <img src="{{asset('assets/images/icons/user.svg')}}" class="w-5 h-5" alt="icon">
                            </div>
                            <div class="flex flex-col">
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Full Name</p>
                                <p class="font-bold">{{$orderDetails->name}}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-5">
                            <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center shadow-sm">
                                <img src="{{asset('assets/images/icons/call.svg')}}" class="w-5 h-5" alt="icon">
                            </div>
                            <div class="flex flex-col">
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Phone No.</p>
                                <p class="font-bold">{{$orderDetails->phone}}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-5">
                            <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center shadow-sm">
                                <img src="{{asset('assets/images/icons/house-2.svg')}}" class="w-5 h-5" alt="icon">
                            </div>
                            <div class="flex flex-col">
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Delivery Address</p>
                                <p class="font-bold leading-relaxed">{{$orderDetails->address}}, {{$orderDetails->post_code}}, {{$orderDetails->city}}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="border-[#EAEAED]">
                    
                    <div class="flex flex-col gap-4">
                        <a href="https://wa.me/628112771213" target="_blank" class="rounded-full py-4 text-center w-full bg-[#3B82F6] font-bold shadow-lg shadow-[#3B82F6]/30 hover:bg-[#2563EB] transition-all active:scale-95">
                            Call Customer Service
                        </a>
                        
                        <div class="flex items-center gap-3 justify-center text-gray-400">
                            <img src="{{asset('assets/images/icons/shield-tick.svg')}}" class="w-5 h-5 grayscale opacity-50" alt="icon">
                            <p class="text-xs font-medium italic text-center">Data privasi Anda terlindungi dengan enkripsi aman.</p>
                        </div>
                    </div>
                </section>
            </main>
        </div>

        {{-- <script src="{{asset('js/accordion.js')}}"></script> --}}
    </body>
</html>