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
        
        <div class="relative flex flex-col w-full min-h-screen mx-auto pb-10">
            
            <nav class="flex justify-between items-center px-4 lg:px-10 py-6 sticky top-0 bg-[#F5F5F0]/90 backdrop-blur-md z-50">
                <a href="{{route('front.booking')}}" class="transition-transform hover:scale-110">
                    <img src="{{asset('assets/images/icons/back.svg')}}" class="w-10 h-10" alt="back">
                </a>
                <div class="text-center">
                    <p class="font-bold text-lg lg:text-2xl leading-tight">Delivery Details</p>
                    
                </div>
                <div class="w-10"></div>
            </nav>

            <main class="grid grid-cols-1 lg:grid-cols-12 gap-10 px-4 lg:px-10 mt-5 max-w-screen-xl mx-auto w-full">
                
                <section class="lg:col-span-5 h-fit lg:sticky lg:top-32">
                    <div class="flex items-center rounded-[32px] gap-6 p-6 bg-white shadow-sm border border-gray-100">
                        <div class="flex shrink-0 w-24 h-24 rounded-3xl p-1 bg-[#F8F8F9] overflow-hidden border border-gray-100">
                            <img src="{{Storage::url($paket->thumbnail)}}" class="w-full h-full object-contain" alt="product">
                        </div>
                        <div class="flex flex-col gap-1">
                            <h1 class="font-bold text-xl leading-tight">{{$paket->name}}</h1>
                            <div class="flex items-center gap-1">
                                <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400 border-none"></i>
                                <span class="font-bold text-sm">4.5</span>
                                <span class="text-xs text-gray-400 ml-1">(18,485 reviews)</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 p-6 bg-white/60 rounded-[32px] border border-dashed border-gray-300 hidden lg:block">
                        <div class="flex items-start gap-4">
                            <i data-lucide="shield-check" class="w-6 h-6 text-[#3B82F6]"></i>
                            <p class="text-xs leading-relaxed text-gray-500 font-medium">Data Anda aman bersama kami. Kami menjamin kerahasiaan alamat dan nomor telepon Anda untuk proses pengiriman.</p>
                        </div>
                    </div>
                </section>

                <section class="lg:col-span-7">
                    <form action="{{route('front.save_customer_data')}}" method="POST" class="flex flex-col gap-6">
                        @csrf
                        
                        <div class="flex flex-col rounded-[40px] p-8 lg:p-10 gap-6 bg-white shadow-sm border border-gray-100">
                            <h2 class="font-bold text-2xl">Shipping Address</h2>
                            
                            <div class="flex flex-col gap-2">
                                <label for="address" class="font-semibold text-sm ml-2">Full Address</label>
                                <div class="flex items-start w-full rounded-3xl bg-[#F8F8F9] p-4 gap-3 focus-within:ring-2 focus-within:ring-[#3B82F6] transition-all border border-transparent">
                                    <i data-lucide="home" class="w-5 h-5 text-gray-400 mt-1"></i>
                                    <textarea name="address" id="address" rows="3" class="bg-transparent outline-none w-full font-semibold placeholder:font-normal" placeholder="Street name, house number, etc."></textarea>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label for="phone" class="font-semibold text-sm ml-2">Phone Number</label>
                                <div class="flex items-center w-full rounded-full bg-[#F8F8F9] px-5 gap-3 focus-within:ring-2 focus-within:ring-[#3B82F6] transition-all border border-transparent">
                                    <i data-lucide="phone" class="w-5 h-5 text-gray-400"></i>
                                    <input type="tel" name="phone" id="phone" class="bg-transparent outline-none w-full font-semibold py-4 placeholder:font-normal" placeholder="Active phone number">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex flex-col gap-2">
                                    <label class="font-semibold text-sm ml-2">City</label>
                                    <div class="flex items-center w-full rounded-full bg-[#F8F8F9] px-5 gap-3 focus-within:ring-2 focus-within:ring-[#3B82F6] transition-all border border-transparent">
                                        <i data-lucide="map-pin" class="w-5 h-5 text-gray-400"></i>
                                        <input type="text" name="city" class="bg-transparent outline-none w-full font-semibold py-4" placeholder="City">
                                    </div>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <label class="font-semibold text-sm ml-2">Post Code</label>
                                    <div class="flex items-center w-full rounded-full bg-[#F8F8F9] px-5 gap-3 focus-within:ring-2 focus-within:ring-[#3B82F6] transition-all border border-transparent">
                                        <i data-lucide="hash" class="w-5 h-5 text-gray-400"></i>
                                        <input type="text" name="post_code" class="bg-transparent outline-none w-full font-semibold py-4" placeholder="Code">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 lg:mt-6">
                            <div class="bg-white lg:bg-transparent rounded-full p-2 lg:p-0">
                                <div class="flex items-center justify-between rounded-full bg-[#2A2A2A] p-2 pl-8 shadow-xl">
                                    <div class="flex flex-col">
                                        <p class="text-white font-bold text-xl lg:text-2xl">
                                            Rp {{number_format($orderData['grand_total_amount'], 0, ',', '.')}}
                                        </p>
                                        <p class="text-[10px] uppercase text-gray-400 font-bold tracking-widest">Grand Total</p>
                                    </div>
                                    <button type="submit" class="rounded-full px-12 py-4 bg-[#3B82F6] font-black text-black hover:bg-[#2563EB] transition-all active:scale-95">
                                        CONTINUE
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                </section>
            </main>
        </div>

        <script>
            lucide.createIcons();
        </script>
    </body>
</html>