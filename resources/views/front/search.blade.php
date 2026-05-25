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
        <div class="relative flex flex-col w-full max-w-screen-xl min-h-screen gap-5 mx-auto pb-20">
            
            <div id="top-bar" class="flex justify-between items-center px-4 lg:px-10 mt-[40px] lg:mt-[60px]">
                <a href="{{route('front.index')}}" class="transition-transform hover:scale-110">
                    <img src="assets/images/icons/back.svg" class="w-10 h-10" alt="icon">
                </a>
                <div class="text-center">
                    <p class="font-bold text-lg lg:text-2xl leading-tight">Search Result</p>
                    <p class="text-xs text-gray-400 hidden lg:block uppercase tracking-widest mt-1">Found products for you</p>
                </div>
                <div class="dummy-btn w-10"></div>
            </div>

            <form action="{{route('front.search')}}" class="flex justify-between items-center mx-4 lg:max-w-2xl lg:mx-auto lg:w-full mt-4">
                <div class="relative flex items-center w-full rounded-l-full px-[20px] gap-[10px] bg-white/90 backdrop-blur transition-all duration-300 focus-within:ring-2 focus-within:ring-[#60A5FA] shadow-sm">
                    <img src="assets/images/icons/search-normal.svg" class="w-6 h-6" alt="icon">
                    <input type="text" name="keyword" value="{{$keyword}}" class="w-full py-[16px] appearance-none bg-white outline-none font-bold leading-5 placeholder:font-normal placeholder:text-[#878785]" placeholder="Search product...">
                </div>
                <button type="submit" class="h-full rounded-r-full py-[16px] px-8 bg-[#3B82F6] hover:bg-[#2563EB] transition-colors shadow-sm">
                    <span class="font-bold">Explore</span>
                </button>
            </form>

            <section id="result" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-4 lg:px-10 mb-[111px] mt-[20px] lg:mt-[40px]">
                @forelse ($paket as $itemPaket)
                <a href="{{route('front.details', $itemPaket->slug)}}" class="group">
                    <div class="flex items-center lg:flex-col lg:items-start rounded-[32px] p-4 lg:p-6 gap-[18px] bg-white/90 backdrop-blur transition-all duration-300 group-hover:ring-2 group-hover:ring-[#60A5FA] shadow-sm hover:shadow-md h-full">
                        <div class="w-20 h-20 lg:w-full lg:h-48 flex shrink-0 rounded-2xl lg:rounded-3xl bg-[#F8F8F9] overflow-hidden">
                            <img src="{{Storage::url($itemPaket->thumbnail)}}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="thumbnail">
                        </div>
                        
                        <div class="flex w-full items-center lg:items-start justify-between lg:flex-col gap-[14px]">
                            <div class="flex flex-col gap-[4px] lg:gap-[8px]">
                                <h3 class="font-bold text-sm lg:text-lg leading-tight group-hover:text-[#2A2A2A] transition-colors">
                                    {{$itemPaket->name}}
                                </h3>
                                <p class="text-xs lg:text-sm leading-[21px] text-[#878785]">
                                    {{$itemPaket->category->name}}
                                </p>
                            </div>
                            
                            <div class="flex flex-col gap-1 items-end lg:items-start shrink-0 lg:mt-2">
                                <div class="flex items-center gap-1 bg-yellow-50 px-2 py-1 rounded-lg">
                                    <img src="assets/images/icons/Star 1.svg" class="w-4 h-4 flex shrink-0" alt="star">
                                    <p class="font-bold text-xs lg:text-sm text-yellow-700">4.5</p>
                                </div>
                                <p class="text-[10px] text-gray-400 hidden lg:block ml-1">(18k reviews)</p>
                            </div>
                        </div>
                    </div>
                </a>
                @empty
                <div class="col-span-full flex flex-col items-center justify-center py-20 bg-white rounded-[40px] border border-dashed border-gray-300">
                    <div class="bg-gray-100 p-6 rounded-full mb-4">
                        <i data-lucide="package-search" class="w-12 h-12 text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 font-medium lg:text-lg">Belum ada paket internet sesuai "<span class="font-bold text-black">{{$keyword}}</span>"</p>
                    <a href="{{route('front.index')}}" class="mt-4 text-[#3B82F6] font-bold underline underline-offset-8">Back to Home</a>
                </div>
                @endforelse
            </section>
        </div>

        <script>
            // Inisialisasi Lucide Icons jika diperlukan
            lucide.createIcons();
        </script>
    </body>
</html>