<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
        <style>
            body { font-family: 'Poppins', sans-serif; }
        </style>
    </head>
    <body class="bg-[#F5F5F0] text-[#2A2A2A]">
        
        <div class="relative flex flex-col items-center justify-center min-h-screen w-full px-4 py-10 lg:py-20">
            
            <div class="flex flex-col items-center w-full max-w-[640px] gap-8">
                
                <div class="w-full max-w-[400px] aspect-[3/2] flex overflow-hidden rounded-[30px] bg-white p-4 shadow-sm border border-gray-100 transition-transform hover:scale-105 duration-300">
                    <img src="{{Storage::url($paketTransaction->paket->photos()->latest()->first()->photo)}}" class="w-full h-full object-contain" alt="thumbnail">
                </div>

                <div class="flex flex-col w-full max-w-[450px] rounded-[40px] p-8 lg:p-10 gap-8 bg-white shadow-xl shadow-black/5 border border-gray-100">
                    
                    <div class="flex flex-col text-center gap-4">
                        <div class="mx-auto w-16 h-16 bg-[#3B82F6]/20 rounded-full flex items-center justify-center mb-2">
                             <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#2A2A2A" stroke-width="2"/>
                                <path d="M7 12.5L10 15.5L17 8.5" stroke="#2A2A2A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h1 class="font-bold text-2xl lg:text-3xl leading-tight tracking-tight">Success Booking!</h1>
                        <p class="leading-relaxed text-gray-500 text-sm lg:text-base px-2">
                            Kami akan memeriksa pesanan Anda segera. Silakan cek status pesanan secara berkala pada menu My Order.
                        </p>
                    </div>

                    <div class="flex items-center justify-between rounded-3xl border-2 border-[#60A5FA] border-dashed p-5 bg-[#60A5FA]/5 group transition-all">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-sm">
                                <img src="{{asset('assets/images/icons/delivery.svg')}}" class="w-6 h-6 shrink-0" alt="icon">
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">Booking ID</span>
                                <p class="font-bold text-lg text-[#2A2A2A]">{{$paketTransaction->booking_trx_id}}</p>
                            </div>
                        </div>
                        <img src="{{asset('assets/images/icons/verify.svg')}}" class="w-8 h-8 opacity-80" alt="icon">
                    </div>

                    <div class="flex flex-col gap-4">
                        <a href="{{route('front.index')}}" class="rounded-full py-4 px-8 text-center w-full bg-[#3B82F6] font-bold hover:bg-[#2563EB] hover:shadow-lg hover:shadow-[#3B82F6]/40 transition-all duration-300 active:scale-95">
                            Order More Sneakers
                        </a>
                        <a href="{{route('front.check_booking')}}" class="rounded-full py-4 px-8 text-center w-full bg-[#090917] font-bold text-white hover:bg-black transition-all duration-300 active:scale-95">
                            View Booking Details
                        </a>
                    </div>
                    
                </div>

                <p class="text-gray-400 text-xs font-medium uppercase tracking-[0.2em] mt-4">Thank you for shopping with us</p>
            </div>
        </div>

    </body>
</html>