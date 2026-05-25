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
    <body class="bg-gradient-to-br from-[#EEF4FF] via-[#F8FAFF] to-[#F3F4F6] text-[#2A2A2A]">

        <main class="relative flex flex-col w-full max-w-screen-xl min-h-screen gap-6 mx-auto pb-20">
            
            <div id="top-bar" class="flex justify-between items-center px-4 lg:px-10 mt-8 lg:mt-12">
                <a href="{{route('front.index')}}" class="w-12 h-12 flex items-center justify-center bg-white rounded-2xl shadow-sm border border-gray-100 hover:bg-gray-50 transition-colors">
                    <i data-lucide="chevron-left" class="w-6 h-6"></i>
                </a>
                <p class="font-bold text-lg lg:text-2xl leading-[27px]">Category Details</p>
                <div class="dummy-btn w-12"></div>
            </div>

            <div class="px-4 lg:px-10">
                <div class="flex items-center justify-between w-full rounded-[32px] overflow-hidden bg-white shadow-sm border border-gray-100 p-6 lg:p-10">
                    <div class="flex flex-col gap-2">
                        <span class="text-[#3B82F6] font-bold uppercase tracking-widest text-xs">Explore Category</span>
                        <h3 class="font-bold text-3xl lg:text-5xl leading-tight">
                            {{$category->name}}
                        </h3>
                        <p class="text-[#878785] text-sm lg:text-base">Showing all premium collections under this category.</p>
                    </div>
                    <div class="flex shrink-0 w-32 h-32 lg:w-48 lg:h-48 overflow-hidden rounded-3xl bg-[#F8F8F9] p-4">
                        <img src="{{Storage::url($category->icon)}}" class="w-full h-full object-contain" alt="thumbnail">
                    </div>
                </div>
            </div>

            <section id="fresh" class="flex flex-col gap-6 px-4 lg:px-10 mt-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-xl lg:text-2xl">Available Items</h2>
                    <div class="h-[1px] flex-1 bg-gray-200 mx-6 hidden lg:block"></div>
                    
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @forelse ($category->paket as $itemPaket)
                        <a href="{{route('front.details', $itemPaket->slug)}}" class="group">
                            <div class="flex flex-col rounded-[32px] p-4 gap-4 bg-white/90 backdrop-blur transition-all duration-300 group-hover:ring-2 group-hover:ring-[#3B82F6] border border-transparent shadow-sm hover:shadow-xl">
                                <div class="w-full aspect-square flex shrink-0 rounded-[24px] bg-[#F8F8F9] overflow-hidden relative">
                                    <img src="{{Storage::url($itemPaket->thumbnail)}}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="thumbnail">
                                    <div class="absolute top-4 right-4 bg-white/80 backdrop-blur-sm px-3 py-1 rounded-full text-[10px] font-bold uppercase">New</div>
                                </div>
                                
                                <div class="flex flex-col gap-3">
                                    <div class="flex flex-col gap-1">
                                        <h3 class="font-bold text-lg leading-tight group-hover:text-[#3B82F6] transition-colors">
                                            {{$itemPaket->name}}
                                        </h3>
                                        <p class="text-sm text-[#878785]">
                                            {{$itemPaket->category->name}}
                                        </p>
                                    </div>
                                    
                                    <div class="flex items-center justify-between border-t border-gray-50 pt-3">
                                        <div class="flex flex-col">
                                            <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Rating</span>
                                            <div class="flex items-center gap-1 mt-1">
                                                <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i>
                                                <p class="font-bold text-sm">4.5</p>
                                            </div>
                                        </div>
                                        <div class="w-10 h-10 bg-[#F8F8F9] rounded-full flex items-center justify-center group-hover:bg-[#3B82F6] transition-colors">
                                            <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full flex flex-col items-center py-20 bg-white rounded-[32px] border border-dashed border-gray-300">
                            <i data-lucide="package-search" class="w-12 h-12 text-gray-300 mb-4"></i>
                            <p class="text-gray-500 font-medium">Belum ada data terbaru di kategori ini.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </main>

        <script>
            // Inisialisasi Lucide Icons
            lucide.createIcons();
        </script>
    </body>
</html>