<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
        <script src="https://unpkg.com/lucide@latest"></script>
        <style>
            body { font-family: 'Poppins', sans-serif; }
        </style>
    </head>
    <body class="bg-[#F5F5F0] text-[#2A2A2A]">
        
        <div class="relative flex flex-col w-full min-h-screen mx-auto bg-[#F5F5F0]">
            
            <nav id="top-bar" class="flex justify-between items-center px-4 lg:px-10 py-6 sticky top-0 bg-[#F5F5F0]/80 backdrop-blur-md z-50">
                <a href="{{route('front.details', $paket->slug)}}" class="transition-transform hover:scale-110">
                    <img src="{{asset('assets/images/icons/back.svg')}}" class="w-10 h-10" alt="back">
                </a>
                <div class="flex flex-col items-center">
                    <p class="font-bold text-lg lg:text-2xl leading-tight">Booking Details</p>
                    <p class="text-[10px] lg:text-xs text-gray-400 uppercase tracking-widest font-semibold mt-1">Complete your information</p>
                </div>
                <div class="dummy-btn w-10"></div>
            </nav>

            <main class="flex flex-col items-center justify-center flex-1 px-4 lg:px-10 py-10">
                
                <div class="w-full max-w-full lg:max-w-[800px] bg-white rounded-[40px] lg:rounded-[50px] p-6 lg:p-12 shadow-xl shadow-black/5 border border-gray-100">
                    
                    <div class="hidden lg:flex items-center gap-6 mb-10 pb-10 border-b border-gray-100">
                        <div class="w-24 h-24 rounded-3xl overflow-hidden bg-gray-100 shrink-0">
                            <img src="{{Storage::url($paket->thumbnail)}}" class="w-full h-full object-cover" alt="thumbnail">
                        </div>
                        <div class="flex flex-col gap-1">
                            <h2 class="font-bold text-2xl">{{$paket->name}}</h2>
                            <p class="text-gray-400">Rp {{number_format($paket->price, 0, ',', '.')}} / person</p>
                        </div>
                    </div>

                    <div class="order-form-wrapper">
                        @livewire('order-form', ['paket' => $paket, 'orderData' => $orderData])
                    </div>
                    
                </div>

                <div class="hidden lg:flex items-center gap-8 mt-10 text-gray-400">
                    <div class="flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-5 h-5 text-[#3B82F6]"></i>
                        <span class="text-xs font-medium uppercase tracking-wider">Secure Payment</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="message-square" class="w-5 h-5 text-[#3B82F6]"></i>
                        <span class="text-xs font-medium uppercase tracking-wider">24/7 Support</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="refresh-cw" class="w-5 h-5 text-[#3B82F6]"></i>
                        <span class="text-xs font-medium uppercase tracking-wider">Easy Refund</span>
                    </div>
                </div>

            </main>
        </div>

        <script>
            // Inisialisasi Lucide Icons jika digunakan di dalam komponen Livewire
            lucide.createIcons();

            // Mendengarkan event dari Livewire jika perlu re-init icons
            document.addEventListener('livewire:load', function () {
                lucide.createIcons();
            });
        </script>
    </body>
</html>