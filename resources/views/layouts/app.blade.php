<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, user-scalable=yes">
    <meta name="theme-color" content="#059669">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="العقيق نت">
    <title>شبكة العقيق نت - @yield('title', 'نظام إدارة الكروت')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- تخصيص ألوان Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'success': '#10b981',
                        'danger': '#ef4444',
                        'warning': '#f59e0b',
                        'info': '#3b82f6',
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome للأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* لجعل الأزرار تبدو كتطبيق أندرويد */
        .btn-touch {
            min-height: 48px;
            min-width: 48px;
            transition: all 0.2s ease;
        }
        .btn-touch:active {
            transform: scale(0.96);
        }
        
        /* تخصيص شريط التمرير */
        ::-webkit-scrollbar {
            width: 4px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #10b981;
            border-radius: 10px;
        }
        
        /* لجعل النقر على الروابط أسهل في الجوال */
        a, button {
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
        }
        
        /* تحسينات للجوال */
        @media (max-width: 768px) {
            .btn-touch {
                min-height: 48px;
                min-width: 48px;
            }
            table {
                min-width: 600px;
            }
            .container {
                padding-left: 12px;
                padding-right: 12px;
            }
            h2 {
                font-size: 1.25rem;
            }
        }
        
        /* للأجهزة التي بها notch */
        .safe-bottom {
            padding-bottom: env(safe-area-inset-bottom);
        }
        
        /* إضافة مساحة أسفل للقائمة */
        .pb-for-bottom-nav {
            padding-bottom: 70px;
        }
        
        @media (min-width: 768px) {
            .pb-for-bottom-nav {
                padding-bottom: 1.5rem;
            }
        }
        
        /* أنيميشن القائمة المنسدلة */
        .mobile-menu-enter {
            opacity: 0;
            transform: translateY(-10px);
        }
        .mobile-menu-enter-active {
            opacity: 1;
            transform: translateY(0);
            transition: all 0.3s ease;
        }
        .mobile-menu-exit {
            opacity: 1;
            transform: translateY(0);
        }
        .mobile-menu-exit-active {
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans antialiased">
    
    <!-- شريط علوي للتطبيق -->
    @if(Auth::check())
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <i class="fas fa-wifi text-green-600 text-2xl"></i>
                <div>
                    <h1 class="font-bold text-gray-800 text-lg">شبكة العقيق نت</h1>
                    <p class="text-xs text-gray-500">نظام إدارة الكروت والاشتراكات</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <!-- زر القائمة للجوال (هامبرغر) -->
                <button id="menuBtn" class="md:hidden text-gray-600 hover:text-green-600 btn-touch p-2 rounded-lg">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                
                <span class="text-sm bg-gray-100 px-3 py-1 rounded-full hidden md:inline-flex items-center">
                    <i class="fas fa-user ml-1"></i>
                    {{ Auth::user()->username }}
                    @if(Auth::user()->isAdmin())
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full mr-1">أدمن</span>
                    @else
                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full mr-1">مساعد</span>
                    @endif
                </span>
                
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-red-500 btn-touch p-2 rounded-full hover:bg-red-50">
                        <i class="fas fa-sign-out-alt text-xl"></i>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- القائمة المنسدلة للجوال (تظهر عند الضغط على الهامبرغر) -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-lg rounded-b-2xl">
            <div class="py-2">
                <!-- معلومات المستخدم في القائمة -->
                <div class="px-4 py-3 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-green-600 text-lg"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800">{{ Auth::user()->username }}</p>
                            @if(Auth::user()->isAdmin())
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">أدمن</span>
                            @else
                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">مساعد</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- روابط القائمة -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition {{ request()->routeIs('dashboard') ? 'text-green-600 bg-green-50' : 'text-gray-700' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span>الرئيسية</span>
                </a>
                
                <a href="{{ route('inventory.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition {{ request()->routeIs('inventory.*') ? 'text-green-600 bg-green-50' : 'text-gray-700' }}">
                    <i class="fas fa-boxes w-5"></i>
                    <span>إدارة المخزون</span>
                </a>
                
                <a href="{{ route('distribution.create') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition {{ request()->routeIs('distribution.*') ? 'text-green-600 bg-green-50' : 'text-gray-700' }}">
                    <i class="fas fa-truck w-5"></i>
                    <span>توزيع كروت</span>
                </a>
                
                <a href="{{ route('sales.create') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition {{ request()->routeIs('sales.*') ? 'text-green-600 bg-green-50' : 'text-gray-700' }}">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span>تسجيل بيع</span>
                </a>
                
                <a href="{{ route('payments.create') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition {{ request()->routeIs('payments.*') ? 'text-green-600 bg-green-50' : 'text-gray-700' }}">
                    <i class="fas fa-money-bill w-5"></i>
                    <span>تسديد دفعة</span>
                </a>
                
                <a href="{{ route('subscriptions.create') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition {{ request()->routeIs('subscriptions.*') ? 'text-green-600 bg-green-50' : 'text-gray-700' }}">
                    <i class="fas fa-wifi w-5"></i>
                    <span>بيع اشتراك</span>
                </a>
                
                <a href="{{ route('subscriptions.customers') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition">
                    <i class="fas fa-users w-5"></i>
                    <span>إدارة العملاء</span>
                </a>
                
                <a href="{{ route('distributors.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition {{ request()->routeIs('distributors.*') ? 'text-green-600 bg-green-50' : 'text-gray-700' }}">
                    <i class="fas fa-store w-5"></i>
                    <span>إدارة البقالات</span>
                </a>
                
                <a href="{{ route('distributors.stats') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition">
                    <i class="fas fa-chart-pie w-5"></i>
                    <span>إحصائيات البقالات</span>
                </a>
                
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 transition {{ request()->routeIs('reports.*') ? 'text-green-600 bg-green-50' : 'text-gray-700' }}">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>التقارير</span>
                </a>
                
                <div class="border-t border-gray-100 my-2"></div>
                
                <a href="{{ route('subscriptions.expired') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-red-50 transition text-red-600">
                    <i class="fas fa-clock w-5"></i>
                    <span>الاشتراكات المنتهية</span>
                </a>
            </div>
        </div>
    </nav>
    @endif
    
    <!-- المحتوى الرئيسي -->
    <main class="container mx-auto px-4 py-6 max-w-7xl pb-for-bottom-nav">
        @yield('content')
    </main>
    
    <!-- قائمة سفلية للجوال (Bottom Navigation Bar) - مبسطة -->
    @if(Auth::check())
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg md:hidden z-50 safe-bottom">
        <div class="flex justify-around items-center py-2">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center p-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'text-green-600' : 'text-gray-500' }}">
                <i class="fas fa-home text-xl"></i>
                <span class="text-xs mt-1">الرئيسية</span>
            </a>
            <a href="{{ route('inventory.index') }}" class="flex flex-col items-center p-2 rounded-lg transition {{ request()->routeIs('inventory.*') ? 'text-green-600' : 'text-gray-500' }}">
                <i class="fas fa-boxes text-xl"></i>
                <span class="text-xs mt-1">المخزون</span>
            </a>
            <a href="{{ route('subscriptions.create') }}" class="flex flex-col items-center p-2 rounded-lg transition {{ request()->routeIs('subscriptions.*') ? 'text-green-600' : 'text-gray-500' }}">
                <i class="fas fa-wifi text-xl"></i>
                <span class="text-xs mt-1">اشتراك</span>
            </a>
            <a href="{{ route('reports.index') }}" class="flex flex-col items-center p-2 rounded-lg transition {{ request()->routeIs('reports.*') ? 'text-green-600' : 'text-gray-500' }}">
                <i class="fas fa-chart-simple text-xl"></i>
                <span class="text-xs mt-1">التقارير</span>
            </a>
        </div>
    </div>
    @endif
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- كود تشغيل القائمة المنسدلة -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuBtn = document.getElementById('menuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', function() {
                    if (mobileMenu.classList.contains('hidden')) {
                        mobileMenu.classList.remove('hidden');
                        mobileMenu.classList.add('mobile-menu-enter');
                        setTimeout(() => {
                            mobileMenu.classList.remove('mobile-menu-enter');
                            mobileMenu.classList.add('mobile-menu-enter-active');
                        }, 10);
                    } else {
                        mobileMenu.classList.add('mobile-menu-exit');
                        setTimeout(() => {
                            mobileMenu.classList.add('hidden');
                            mobileMenu.classList.remove('mobile-menu-exit', 'mobile-menu-enter-active');
                        }, 300);
                    }
                });
                
                // إغلاق القائمة عند الضغط خارجها
                document.addEventListener('click', function(event) {
                    if (!menuBtn.contains(event.target) && !mobileMenu.contains(event.target)) {
                        if (!mobileMenu.classList.contains('hidden')) {
                            mobileMenu.classList.add('mobile-menu-exit');
                            setTimeout(() => {
                                mobileMenu.classList.add('hidden');
                                mobileMenu.classList.remove('mobile-menu-exit', 'mobile-menu-enter-active');
                            }, 300);
                        }
                    }
                });
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>