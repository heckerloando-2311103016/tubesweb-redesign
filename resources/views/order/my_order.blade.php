<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
        <style>
            body {
                font-family: 'Poppins', sans-serif;
            }
        </style>
    </head>
    <body class="bg-[#F5F5F0]">
        <div class="relative flex flex-col w-full min-h-screen gap-5 mx-auto lg:max-w-screen-xl">
            
            <div class="flex items-center justify-between px-6 lg:px-10 mt-8">
                <a href="{{route('front.index')}}" class="flex items-center justify-center w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 hover:bg-gray-50 transition-all active:scale-95">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 18L9 12L15 6" stroke="#2A2A2A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <h2 class="hidden lg:block font-bold text-xl text-[#2A2A2A]">Order Verification</h2>
                <div class="w-12"></div>
            </div>

            <div class="flex flex-col items-center justify-center px-4 flex-1 my-auto pb-20">
                
                <form method="POST" action="{{route('front.check_booking_details')}}" class="flex flex-col w-full max-w-[400px] rounded-[40px] p-8 lg:p-10 gap-8 bg-white shadow-xl shadow-black/5 transition-all">
                    @csrf
                    
                    <div class="flex flex-col items-center gap-4">
                        <div class="w-24 h-24 bg-[#F8F8F9] rounded-3xl flex items-center justify-center">
                            <img src="{{asset('assets/images/icons/3d-cube-search.svg')}}" class="w-16 h-16" alt="icon">
                        </div>
                        <div class="text-center">
                            <h1 class="font-bold text-2xl lg:text-3xl leading-tight">Check My Order</h1>
                            <p class="text-gray-400 text-sm mt-2">Enter your details to track your package</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-6">
                        <div class="flex flex-col gap-3">
                            <label for="booking-id" class="font-semibold text-sm lg:text-base ml-2">Booking ID</label>
                            <div class="flex items-center w-full rounded-full px-5 gap-3 bg-[#F8F8F9] border border-transparent transition-all duration-300 focus-within:ring-2 focus-within:ring-[#3B82F6] focus-within:bg-white focus-within:border-[#3B82F6]">
                                <img src="{{asset('assets/images/icons/delivery.svg')}}" class="w-6 h-6 shrink-0 opacity-50" alt="icon">
                                <input type="text" name="booking_trx_id" id="booking-id" required class="appearance-none outline-none bg-transparent w-full font-semibold py-4 placeholder:font-normal text-[#2A2A2A]" placeholder="What’s your booking ID">
                            </div>
                        </div>

                        <div class="flex flex-col gap-3">
                            <label for="phone" class="font-semibold text-sm lg:text-base ml-2">Phone Number</label>
                            <div class="flex items-center w-full rounded-full px-5 gap-3 bg-[#F8F8F9] border border-transparent transition-all duration-300 focus-within:ring-2 focus-within:ring-[#3B82F6] focus-within:bg-white focus-within:border-[#3B82F6]">
                                <img src="{{asset('assets/images/icons/call.svg')}}" class="w-6 h-6 shrink-0 opacity-50" alt="icon">
                                <input type="tel" name="phone" id="phone" required class="appearance-none outline-none bg-transparent w-full font-semibold py-4 placeholder:font-normal text-[#2A2A2A]" placeholder="What’s your number">
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col pt-2">
                        <button type="submit" class="rounded-full py-4 px-8 text-center w-full bg-[#3B82F6] hover:bg-[#2563EB] hover:shadow-lg hover:shadow-[#3B82F6]/40 transition-all duration-300 font-bold text-lg active:scale-[0.98]">
                            Find My Booking
                        </button>
                    </div>
                </form>

               
            </div>
        </div>
    </body>
</html>