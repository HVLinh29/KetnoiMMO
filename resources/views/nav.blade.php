   <header class="bg-white/90 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-r from-orange-400 to-pink-400 rounded-full flex items-center justify-center">
                        <i class="fas fa-heart text-white text-lg"></i>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-orange-500 to-pink-500 bg-clip-text text-transparent cursor-pointer" onclick="showHome()">BeautyHealth</span>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="#" onclick="showHome()" class="text-gray-700 hover:text-orange-500 font-medium transition-colors">Trang chủ</a>
                    <a href="#" onclick="showSpaList()" class="text-gray-700 hover:text-orange-500 font-medium transition-colors">Spa</a>
                    <a href="#" onclick="showDentalList()" class="text-gray-700 hover:text-orange-500 font-medium transition-colors">Nha Khoa</a>
                    <a href="#" onclick="showAffiliate()" class="text-gray-700 hover:text-orange-500 font-medium transition-colors">Affiliate</a>
                    <a href="#" onclick="showPartner()" class="bg-gradient-to-r from-orange-400 to-pink-400 text-white px-6 py-2 rounded-full hover:shadow-lg transition-all">Đăng ký đối tác</a>
                </nav>
                <button class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </header>