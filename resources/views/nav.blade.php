
<header class="bg-white/90 backdrop-blur-md shadow-sm fixed top-0 left-0 right-0 z-50">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-green-500 rounded-lg flex items-center justify-center shadow-md">
                    <i class="fas fa-search text-white text-lg"></i>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent cursor-pointer" onclick="window.location.href='{{ route('home') }}'">timngay.vn</span>
            </div>
            
            <!-- Desktop Navigation -->
            <nav class="hidden xl:flex space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-500 font-medium transition-colors">Trang chủ</a>
                <a href="#" onclick="handleNavigation('affiliate')" class="text-gray-700 hover:text-blue-500 font-medium transition-colors">Affiliate</a>
                <a href="#" onclick="handleNavigation('spa')" class="text-gray-700 hover:text-blue-500 font-medium transition-colors">Spa</a>
                <a href="#" onclick="handleNavigation('dental')" class="text-gray-700 hover:text-blue-500 font-medium transition-colors">Nha Khoa</a>
                <a href="#" onclick="handleNavigation('combo')" class="text-gray-700 hover:text-blue-500 font-medium transition-colors">Spa & Nha Khoa</a>
                <a href="{{ route('post.home') }}" class="text-gray-700 hover:text-blue-500 font-medium transition-colors">Bài viết</a>
                <a href="#" onclick="handleNavigation('partner')" class="text-gray-700 hover:text-blue-500 font-medium transition-colors">Đăng ký đối tác</a>
                <a href="{{ route('login.form') }}" class="bg-gradient-to-r from-blue-500 to-green-500 text-white px-6 py-2 rounded-full hover:shadow-lg transition-all">Đăng nhập đối tác</a>
            </nav>
            
            <!-- Mobile Hamburger Menu Button -->
            <button class="xl:hidden text-gray-700 p-2" onclick="toggleMobileMenu()">
                <div class="w-6 h-0.5 bg-gray-700 mb-1.5"></div>
                <div class="w-6 h-0.5 bg-gray-700 mb-1.5"></div>
                <div class="w-6 h-0.5 bg-gray-700"></div>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="xl:hidden hidden mt-4 border-t border-gray-200">
            <nav class="flex flex-col pt-4">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-500 font-medium transition-colors py-4 border-b border-gray-100">Trang chủ</a>
                <a href="#" onclick="handleNavigation('affiliate'); toggleMobileMenu()" class="text-gray-700 hover:text-blue-500 font-medium transition-colors py-4 border-b border-gray-100">Affiliate</a>
                <a href="#" onclick="handleNavigation('spa'); toggleMobileMenu()" class="text-gray-700 hover:text-blue-500 font-medium transition-colors py-4 border-b border-gray-100">Spa</a>
                <a href="#" onclick="handleNavigation('dental'); toggleMobileMenu()" class="text-gray-700 hover:text-blue-500 font-medium transition-colors py-4 border-b border-gray-100">Nha Khoa</a>
                <a href="#" onclick="handleNavigation('combo'); toggleMobileMenu()" class="text-gray-700 hover:text-blue-500 font-medium transition-colors py-4 border-b border-gray-100">Spa & Nha Khoa</a>
                <a href="{{ route('post.home') }}" class="text-gray-700 hover:text-blue-500 font-medium transition-colors py-4 border-b border-gray-100">Bài viết</a>
                <a href="#" onclick="handleNavigation('partner'); toggleMobileMenu()" class="text-gray-700 hover:text-blue-500 font-medium transition-colors py-4 border-b border-gray-100">Đăng ký đối tác</a>
                <a href="{{ route('login.form') }}" class="bg-gradient-to-r from-blue-500 to-green-500 text-white px-6 py-3 rounded-full hover:shadow-lg transition-all text-center mt-4">Đăng nhập đối tác</a>
            </nav>
        </div>
    </div>
    
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
        
        function scrollToSection(sectionId) {
            setTimeout(() => {
                const section = document.getElementById(sectionId);
                if (section) {
                    const headerHeight = 80;
                    const elementPosition = section.offsetTop;
                    const offsetPosition = elementPosition - headerHeight;
                    
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }, 100);
        }
        
        function handleNavigation(sectionId) {
            const currentPath = window.location.pathname;
            const isHomePage = currentPath === '/';
            
            if (isHomePage) {
                scrollToSection(sectionId);
            } else {
                switch(sectionId) {
                    case 'affiliate':
                        window.location.href = '{{ route("home.sanpham") }}';
                        break;
                    case 'spa':
                        window.location.href = '{{ route("home.sanpham.tiktok") }}';
                        break;
                    case 'dental':
                        window.location.href = '{{ route("home.sanpham.shoppe") }}';
                        break;
                    case 'combo':
                        window.location.href = '{{ route("home.sanpham.shoppe") }}';
                        break;
                    case 'partner':
                        window.location.href = '{{ route("home") }}#partner';
                        break;
                }
            }
        }
        
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobileMenu');
            const button = event.target.closest('button');
            
            if (!menu.contains(event.target) && !button) {
                menu.classList.add('hidden');
            }
        });
    </script>
</header>
