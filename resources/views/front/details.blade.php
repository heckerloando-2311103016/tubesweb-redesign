<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
        <style>
            body { font-family: 'Poppins', sans-serif; }
            .thumbnail-selector.active {
                ring: 2px;
                --tw-ring-color: #60A5FA;
            }
        </style>
    </head>
    <body class="bg-gradient-to-br from-[#EEF4FF] via-[#F8FAFF] to-[#F3F4F6] text-[#2A2A2A]">
        
        <div class="relative flex flex-col w-full min-h-screen mx-auto bg-[#F5F5F0] pb-10">
            
            <nav id="top-bar" class="flex justify-between items-center px-4 lg:px-10 py-6 sticky top-0 bg-[#F5F5F0]/80 backdrop-blur-md z-50">
                <a href="{{route('front.index')}}" class="transition-transform hover:scale-110">
                    <img src="{{asset('assets/images/icons/back.svg')}}" class="w-10 h-10" alt="back">
                </a>
                <p class="font-bold text-lg lg:text-2xl leading-[27px]">Product Details</p>
                <div class="dummy-btn w-10"></div>
            </nav>

            <main class="flex flex-col lg:flex-row gap-10 px-4 lg:px-10 max-w-screen-xl mx-auto w-full">
                
                <section id="gallery" class="flex flex-col gap-6 w-full lg:w-3/5">
                    <div class="flex w-full h-[300px] lg:h-[500px] shrink-0 overflow-hidden bg-white/90 backdrop-blur rounded-[40px] shadow-xl border border-white/40">
                        <img id="main-thumbnail" src="{{Storage::url($paket->photos()->latest()->first()->photo)}}" class="w-full h-full object-contain object-center p-6" alt="main-thumbnail">
                    </div>
                    
                    <div class="swiper w-full overflow-hidden">
                        <div class="swiper-wrapper">
                            @foreach ($paket->photos as $itemPhoto)
                                <div class="swiper-slide !w-fit py-[2px]">
                                    <label class="thumbnail-selector flex flex-col shrink-0 w-20 h-20 lg:w-28 lg:h-28 rounded-[24px] p-2 bg-white transition-all duration-300 cursor-pointer border-2 border-transparent hover:border-[#60A5FA] has-[:checked]:border-[#60A5FA] shadow-md hover:-translate-y-1">
                                        <input type="radio" name="image" class="hidden" {{ $loop->first ? 'checked' : '' }} onchange="document.getElementById('main-thumbnail').src = '{{Storage::url($itemPhoto->photo)}}'">
                                        <img src="{{Storage::url($itemPhoto->photo)}}" class="w-full h-full object-contain rounded-xl" alt="thumbnail">
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section id="info-container" class="flex flex-col gap-8 w-full lg:w-2/5">
                    
                    <div class="flex flex-col gap-4 bg-white/90 backdrop-blur p-8 rounded-[40px] shadow-xl border border-white/50">
                        <div class="flex items-center justify-between">
                            <h1 id="title" class="font-bold text-2xl lg:text-4xl leading-tight">
                                {{$paket->name}}
                            </h1>
                            <div class="flex flex-col items-end shrink-0">
                                <div class="flex items-center gap-1">
                                    <img src="{{asset('assets/images/icons/Star 1.svg')}}" class="w-6 h-6" alt="star">
                                    <span class="font-bold text-xl">4.5</span>
                                </div>
                                <p class="text-xs text-gray-400">18,485 reviews</p>
                            </div>
                        </div>

                        <div class="h-[1px] bg-gray-100 w-full"></div>

                        <div class="flex flex-col gap-2">
                            <h2 class="font-bold text-lg">About this product</h2>
                            <p id="desc" class="leading-relaxed text-gray-500 lg:text-base">
                                {{$paket->about}}
                            </p>
                        </div>
                    </div>

                    <div class="lg:sticky lg:top-28">
                        <form action="{{route('front.save_order', $paket->slug)}}" method="POST">
                            @csrf
                            <div class="flex flex-col gap-6 bg-gradient-to-br from-[#111827] to-[#1E293B] p-8 rounded-[40px] shadow-2xl border border-white/10">
                                <div class="flex flex-col">
                                    <p class="text-gray-400 text-sm">Total Price</p>
                                    <p class="font-bold text-3xl lg:text-4xl text-[#3B82F6]">
                                        Rp {{number_format($paket->price, 0, ',', '.')}}
                                    </p>
                                </div>

                                

                                <button type="submit" class="w-full rounded-full py-5 bg-[#3B82F6] text-black font-black text-xl transition-all hover:bg-[#2563EB] hover:scale-[1.02] active:scale-95">
                                    Buy Now
                                </button>
                            </div>
                        </form>
                    </div>

                </section>
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            // Initialize Swiper
            const swiper = new Swiper('.swiper', {
                slidesPerView: 'auto',
                spaceBetween: 16,
                slidesOffsetBefore: 4,
                slidesOffsetAfter: 4,
            });

            // Script sederhana untuk mengganti gambar utama saat thumbnail diklik
            // (Alternatif jika tidak menggunakan file details.js eksternal)
            document.querySelectorAll('.thumbnail-selector input').forEach(input => {
                input.addEventListener('change', function() {
                    const newSrc = this.nextElementSibling.src;
                    document.getElementById('main-thumbnail').src = newSrc;
                });
            });
        </script>
    </body>
</html>