<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
        <script src="https://unpkg.com/lucide@latest"></script>
        <style>
            body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
            
            /* Sidebar Transition */
            #sidebar {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 100;
            }

            /* Kondisi Sidebar Tertutup */
            .sidebar-closed {
                transform: translateX(-100%);
                margin-left: -280px;
            }

            /* Penyesuaian konten di Desktop saat sidebar ditutup */
            @media (min-width: 1024px) {
                #main-content {
                    transition: all 0.3s ease;
                }
                .content-expanded {
                    margin-left: 0 !important;
                    width: 100% !important;
                }
            }

            #sidebar-overlay {
                transition: opacity 0.3s ease;
                z-index: 90;
            }
        </style>
    </head>
    <body class="bg-[#EEF4FF] text-[#2A2A2A] lg:flex lg:items-start bg-gradient-to-br from-[#EEF4FF] via-[#F8FAFF] to-[#F3F4F6]">

        <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/60 hidden opacity-0 transition-opacity duration-300 lg:hidden"></div>

        <aside id="sidebar" class="fixed top-0 left-0 h-full w-[280px] bg-[#2A2A2A] p-6 flex flex-col gap-8 lg:sticky shadow-2xl lg:shadow-none">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-[#3B82F6] p-1.5 rounded-lg">
                        <i data-lucide="zap" class="w-6 h-6 text-black fill-black"></i>
                    </div>
                    <span class="text-white font-bold text-xl tracking-tight">Athanet</span>
                </div>
                <button onclick="toggleSidebar()" class="text-white/70 hover:text-white transition-colors">
                    <i data-lucide="chevron-left" class="w-8 h-8 lg:w-6 lg:h-6"></i>
                </button>
            </div>

            <nav class="flex flex-col gap-2">
                <a href="{{route('front.index')}}" class="flex items-center gap-4 p-4 rounded-2xl bg-[#3B82F6] text-black font-bold transition-all shadow-lg shadow-[#3B82F6]/10">
                    <i data-lucide="layout-grid" class="w-5 h-5"></i>
                    <span>Browse Catalog</span>
                </a>
                <a href="{{route('front.check_booking')}}" class="flex items-center gap-4 p-4 rounded-2xl text-white/80 hover:bg-white/10 hover:text-white transition-all">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <span class="font-semibold">My Bookings</span>
                </a>
            </nav>

            <div class="mt-auto border-t border-white/10 pt-6">
                <p class="text-white/30 text-[10px] text-center uppercase tracking-widest">© 2025 Athanet</p>
            </div>
        </aside>

        <main id="main-content" class="relative flex-1 flex flex-col w-full min-h-screen overflow-x-hidden transition-all duration-300">
            
            <header class="flex justify-between items-center px-4 lg:px-10 mt-8">
                <div class="flex items-center gap-4">
                    <button id="btn-open-sidebar" onclick="toggleSidebar()" class="w-12 h-12 flex items-center justify-center bg-white rounded-2xl shadow-sm border border-gray-100 hidden">
                        <i data-lucide="menu" class="w-6 h-6 text-[#2A2A2A]"></i>
                    </button>
                    <h1 class="font-black text-2xl lg:text-3xl tracking-tighter uppercase">Athanet</h1>
                </div>
            </header>

            <section class="px-4 lg:px-10 mt-8 max-w-3xl">
                <form action="{{route('front.search')}}" class="flex items-center">
                    <div class="relative flex items-center w-full bg-white/90 backdrop-blur rounded-3xl shadow-lg border border-white/40 overflow-hidden focus-within:ring-2 focus-within:ring-[#3B82F6] transition-all">
                        <div class="pl-5 text-gray-400">
                            <i data-lucide="search" class="w-5 h-5"></i>
                        </div>
                        <input type="text" name="keyword" class="w-full py-4 px-3 bg-transparent outline-none font-semibold text-sm lg:text-base" placeholder="Search paket...">
                        <button type="submit" class="bg-[#3B82F6] px-8 py-4 font-bold text-sm hover:bg-[#2563EB] transition-colors">Explore</button>
                    </div>
                </form>
            </section>

            <section class="flex flex-col gap-4 px-4 lg:px-10 mt-10">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-lg lg:text-xl">Featured Categories</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @forelse ($categories as $itemCategory)
                    <a href="{{route('front.category' ,$itemCategory->slug)}}" class="group">
                        <div class="flex items-center justify-between w-full p-6 rounded-[28px] bg-white border border-transparent group-hover:border-[#3B82F6] transition-all duration-300">
                            <h3 class="font-bold text-sm lg:text-base leading-tight">{{$itemCategory->name}}</h3>
                            <div class="w-10 h-10 flex-shrink-0">
                                <img src="{{Storage::url($itemCategory->icon)}}" class="w-full h-full object-contain" alt="icon">
                            </div>
                        </div>
                    </a>
                    @empty
                    <p class="text-gray-400 text-sm">Belum ada data terbaru.</p>
                    @endforelse
                </div>
            </section>

            <section class="flex flex-col gap-4 px-4 lg:px-10 mt-10 mb-20">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-lg lg:text-xl">New Arrivals</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse ($newPaket as $itemNewPaket)
                    <a href="{{route('front.details', $itemNewPaket->slug)}}" class="group bg-white/90 backdrop-blur p-5 rounded-[32px] border border-white/50 hover:border-[#3B82F6] transition-all duration-300 hover:-translate-y-1 hover:shadow-xl flex items-center gap-4">
                        <div class="w-24 h-24 flex-shrink-0 rounded-2xl bg-[#F1F1F1] overflow-hidden">
                            <img src="{{Storage::url($itemNewPaket->thumbnail)}}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-sm lg:text-base leading-tight">{{$itemNewPaket->name}}</h3>
                            <p class="text-xs text-gray-400 mt-1">{{$itemNewPaket->category->name}}</p>
                            <div class="flex items-center gap-1 mt-3">
                                <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400 border-none"></i>
                                <span class="font-bold text-xs">4.5</span>
                            </div>
                        </div>
                    </a>
                    @empty
                    @endforelse
                </div>
            </section>

            <footer class="bg-[#111827] text-white p-10 lg:px-20 py-16 mt-auto border-t border-white/5">
    <div class="max-w-screen-xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10">
        
        <div class="flex flex-col gap-4 text-left">
            <h2 class="text-3xl font-bold tracking-tight text-[#3B82F6]">AthaNet</h2>
            <div class="flex flex-col gap-2">
                <h3 class="text-xl font-semibold">Tentang</h3>
                <p class="text-gray-400 leading-relaxed max-w-md">
                    Nikmati pengalaman berselancar, bekerja, dan streaming tanpa hambatan dengan koneksi internet berkecepatan tinggi yang selalu siap menemani setiap momen Anda.
                </p>
            </div>
        </div>

        <div class="flex flex-col gap-6 md:items-end text-left md:text-right">
            <div class="flex flex-col gap-2">
                <h3 class="text-xl font-semibold">Contact Us</h3>
                <div class="flex flex-col gap-1 text-gray-400">
                    <p>Jl Cendana Tengah 2 No 15</p>
                    <p>Purwokerto, Jawa Tengah, Indonesia</p>
                </div>
            </div>
            
            <div class="flex flex-col gap-1 text-gray-400">
                <p class="font-medium text-white">halo@atha.net.id</p>
                <p>+62 851-7505-2842</p>
            </div>

            
            </div>
        </div>

    </div>
    
    <div class="max-w-screen-xl mx-auto border-t border-white/5 mt-16 pt-8 text-center">
        <p class="text-gray-500 text-xs tracking-widest uppercase">© 2025 AthaNet</p>
    </div>
</footer>
            </main>

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            lucide.createIcons();

            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                const mainContent = document.getElementById('main-content');
                const btnOpen = document.getElementById('btn-open-sidebar');
                
                sidebar.classList.toggle('sidebar-closed');

                if (window.innerWidth >= 1024) {
                    mainContent.classList.toggle('content-expanded');
                    btnOpen.classList.toggle('hidden');
                } else {
                    const isOpen = !sidebar.classList.contains('sidebar-closed');
                    if (isOpen) {
                        overlay.classList.remove('hidden');
                        setTimeout(() => overlay.classList.add('opacity-100'), 10);
                    } else {
                        overlay.classList.remove('opacity-100');
                        setTimeout(() => overlay.classList.add('hidden'), 300);
                    }
                }
            }
        </script>
   </body>
</html>