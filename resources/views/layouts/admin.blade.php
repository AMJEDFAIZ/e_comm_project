<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta name="x-poe-datastore-behavior" content="local_only">
    <meta http-equiv="Content-Security-Policy"
        content="default-src 'self' 'unsafe-inline' 'unsafe-eval' data: blob: https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://code.jquery.com https://unpkg.com https://d3js.org https://threejs.org https://cdn.plot.ly https://stackpath.bootstrapcdn.com https://maps.googleapis.com https://cdn.tailwindcss.com https://ajax.googleapis.com https://kit.fontawesome.com https://cdn.datatables.net https://maxcdn.bootstrapcdn.com https://code.highcharts.com https://tako-static-assets-production.s3.amazonaws.com https://www.youtube.com https://fonts.googleapis.com https://fonts.gstatic.com https://pfst.cf2.poecdn.net https://puc.poecdn.net https://i.imgur.com https://wikimedia.org https://*.icons8.com https://*.giphy.com https://picsum.photos https://images.unsplash.com; frame-src 'self' https://www.youtube.com https://trytako.com; child-src 'self'; manifest-src 'self'; worker-src 'self'; upgrade-insecure-requests; block-all-mixed-content;">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم الإدارية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5D5CDE',
                        secondary: '#F8FAFC',
                        dark: '#181818'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: rgb(31 41 55 / var(--tw-bg-opacity, 1));
            color: #333;
        }

        .sidebar-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .content-blur {
            backdrop-filter: blur(8px);
        }

        .hover-scale {
            transition: transform 0.2s ease;
        }
        .link-nav .active {
    color: blue; /* تغيير لون النص */
    font-weight: bold; /* جعل النص عريض */
}

        .hover-scale:hover {
            transform: scale(1.02);
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        @media (max-width: 768px) {
            .sidebar-mobile {
                transform: translateX(100%);
            }

            .sidebar-mobile.open {
                transform: translateX(0);
            }
        }

        .content-section {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <script src="https://puc.poecdn.net/authenticated_preview_page/syncedState.bd4eeeb8e8e02052ee92.js"></script>
</head>

<body>
    <!-- الشريط العلوي -->
    <nav
        class="bg-white dark:bg-gray-800 shadow-lg border-b border-gray-200 dark:border-gray-700 fixed top-0 right-0 left-0 z-30">
        <div class="flex justify-between items-center px-4 py-3">
            <!-- زر القائمة للهواتف -->
            <button id="mobile-menu-btn"
                class="md:hidden text-gray-600 dark:text-gray-300 hover:text-primary focus:outline-none">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <!-- الشعار -->
            <div class="flex items-center space-x-3 space-x-reverse">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-white text-sm"></i>
                </div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white hidden sm:block">لوحة التحكم</h1>
            </div>

            <!-- أدوات الشريط العلوي -->
            <div class="flex items-center space-x-4 space-x-reverse">
                <!-- البحث -->
                <div class="hidden sm:block relative">
                    <input type="text" placeholder="البحث..."
                        class="bg-gray-100 dark:bg-gray-700 text-base rounded-lg px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-primary text-gray-700 dark:text-gray-300">
                    <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                </div>

                <!-- الإشعارات -->
                <button class="relative text-gray-600 dark:text-gray-300 hover:text-primary">
                    <i class="fas fa-bell text-xl"></i>
                    <span
                        class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center">3</span>
                </button>

                <!-- الملف الشخصي -->
                <div class="flex items-center space-x-2 space-x-reverse">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&amp;h=40&amp;fit=crop&amp;crop=face"
                        alt="الملف الشخصي" class="w-8 h-8 rounded-full">
                    <span class="hidden sm:block text-gray-700 dark:text-gray-300 font-medium">أحمد محمد</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- الشريط الجانبي -->
    <aside id="sidebar"
        class="fixed top-16 right-0 h-full w-64 bg-white dark:bg-gray-800 shadow-lg border-l border-gray-200 dark:border-gray-700 sidebar-transition sidebar-mobile z-20">
        <div class="p-4 h-full overflow-y-auto">
            <!-- أقسام القائمة الرئيسية -->
            <div class="space-y-2">
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">
                        القائمة الرئيسية</h3>

                    <a href="/dashbord" data-section="dashboard"
                        class=" flex items-center space-x-3 space-x-reverse p-3 rounded-lg bg-primary text-white hover-scale">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>لوحة القيادة</span>
                    </a>

                    <a href="#" data-section="analytics"
                        class="nav-link flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>التحليلات</span>
                    </a>

                    <a href="#" data-section="calendar"
                        class="nav-link flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-calendar-alt w-5"></i>
                        <span>التقويم</span>
                    </a>
                </div>

                <!-- إدارة المستخدمين -->
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">
                        إدارة المستخدمين</h3>

                    <a href="#" data-section="users"
                        class="nav-link flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-users w-5"></i>
                        <span>المستخدمين</span>
                        <span
                            class="mr-auto bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-2 py-1 rounded-full">142</span>
                    </a>

                    <a href="#" data-section="permissions"
                        class="nav-link flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-user-shield w-5"></i>
                        <span>الصلاحيات</span>
                    </a>

                    <a href="#" data-section="add-user"
                        class="nav-link flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-user-plus w-5"></i>
                        <span>إضافة مستخدم</span>
                    </a>
                </div>

                <!-- إدارة المحتوى -->
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">
                        إدارة المحتوى</h3>

                    <a href="/addproduct" data-section="products"
                        class=" {{ request()->is('addprd') ? 'active' : '' }} flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-box w-5"></i>
                        <span>المنتجات</span>
                    </a>

                    <a href="#" data-section="categories"
                        class="nav-link flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-tags w-5"></i>
                        <span>الفئات</span>
                    </a>

                    <a href="#" data-section="articles"
                        class="nav-link flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-newspaper w-5"></i>
                        <span>المقالات</span>
                        <span
                            class="mr-auto bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-1 rounded-full">جديد</span>
                    </a>
                </div>

                <!-- التقارير والمالية -->
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">
                        التقارير والمالية</h3>

                    <a href="#"
                        class="flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-file-alt w-5"></i>
                        <span>التقارير</span>
                    </a>

                    <a href="#"
                        class="flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-dollar-sign w-5"></i>
                        <span>المبيعات</span>
                    </a>

                    <a href="#"
                        class="flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>المدفوعات</span>
                    </a>
                </div>

                <!-- الإعدادات -->
                <div class="mb-6">
                    <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">
                        النظام</h3>

                    <a href="#"
                        class="flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-cog w-5"></i>
                        <span>الإعدادات</span>
                    </a>

                    <a href="#"
                        class="flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-bell w-5"></i>
                        <span>الإشعارات</span>
                    </a>

                    <a href="#"
                        class="flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
                        <i class="fas fa-life-ring w-5"></i>
                        <span>المساعدة</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- تذييل الشريط الجانبي -->
        <div
            class="absolute bottom-0 right-0 left-0 p-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
            <button
                class="flex items-center space-x-3 space-x-reverse w-full p-3 rounded-lg text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 hover-scale">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>تسجيل الخروج</span>
            </button>
        </div>
    </aside>

    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-10 hidden md:hidden"></div>


    <main class="mr-0 md:mr-64 mt-16 min-h-screen sidebar-transition">
        <div class="p-6">
            <div id="dashboard-section" class="content-section"></div>
            @yield('content')
            <!-- قسم لوحة القيادة -->
        </div>
        <div id="products-section activeLink" class="content-section">
            @yield('product')
        </div>
        {{-- <div id="dashboard-section" class="content-section">
                <!-- رأس الصفحة -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">مرحباً، أحمد محمد 👋</h2>
                    <p class="text-gray-600 dark:text-gray-400">إليك نظرة عامة على نشاط اليوم</p>
                </div>

                <!-- بطاقات الإحصائيات -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover-scale border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">إجمالي المستخدمين</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-white">1,247</p>
                                <p class="text-green-600 text-sm">+12% من الشهر الماضي</p>
                            </div>
                            <div
                                class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-blue-600 dark:text-blue-400 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover-scale border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">المبيعات اليوم</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-white">$24,780</p>
                                <p class="text-green-600 text-sm">+8% من أمس</p>
                            </div>
                            <div
                                class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                                <i class="fas fa-dollar-sign text-green-600 dark:text-green-400 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover-scale border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">الطلبات الجديدة</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-white">89</p>
                                <p class="text-yellow-600 text-sm">+5% من أمس</p>
                            </div>
                            <div
                                class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900 rounded-lg flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-yellow-600 dark:text-yellow-400 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover-scale border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">معدل التحويل</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-white">3.2%</p>
                                <p class="text-red-600 text-sm">-2% من الشهر الماضي</p>
                            </div>
                            <div
                                class="w-12 h-12 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                                <i class="fas fa-chart-line text-purple-600 dark:text-purple-400 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- محتوى إضافي -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- رسم بياني -->
                    <div
                        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">نمو المبيعات</h3>
                        <div class="h-64 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                            <p class="text-gray-500 dark:text-gray-400">مخطط بياني للمبيعات</p>
                        </div>
                    </div>

                    <!-- النشاطات الأخيرة -->
                    <div
                        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">النشاطات الأخيرة</h3>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3 space-x-reverse">
                                <div
                                    class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-blue-600 dark:text-blue-400 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-gray-800 dark:text-white text-sm">مستخدم جديد انضم</p>
                                    <p class="text-gray-500 dark:text-gray-400 text-xs">منذ 5 دقائق</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3 space-x-reverse">
                                <div
                                    class="w-8 h-8 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                                    <i class="fas fa-shopping-cart text-green-600 dark:text-green-400 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-gray-800 dark:text-white text-sm">طلب جديد تم استلامه</p>
                                    <p class="text-gray-500 dark:text-gray-400 text-xs">منذ 15 دقيقة</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3 space-x-reverse">
                                <div
                                    class="w-8 h-8 bg-yellow-100 dark:bg-yellow-900 rounded-full flex items-center justify-center">
                                    <i
                                        class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-gray-800 dark:text-white text-sm">تحديث النظام مطلوب</p>
                                    <p class="text-gray-500 dark:text-gray-400 text-xs">منذ ساعة</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        <!-- قسم المستخدمين -->
        {{--   <div id="users-section" class="content-section hidden">
                <div class="mb-8 flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">إدارة المستخدمين</h2>
                        <p class="text-gray-600 dark:text-gray-400">إدارة حسابات المستخدمين وصلاحياتهم</p>
                    </div>
                    <button class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-primary/90 transition-colors">
                        <i class="fas fa-user-plus ml-2"></i>
                        إضافة مستخدم جديد
                    </button>
                </div>

                <!-- جدول المستخدمين -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">قائمة المستخدمين</h3>
                            <div class="flex gap-3">
                                <div class="relative">
                                    <input type="text" placeholder="البحث عن مستخدم..."
                                        class="bg-gray-100 dark:bg-gray-700 text-base rounded-lg px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-primary text-gray-700 dark:text-gray-300">
                                    <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                                </div>
                                <select
                                    class="bg-gray-100 dark:bg-gray-700 text-base rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-gray-700 dark:text-gray-300">
                                    <option>جميع الأدوار</option>
                                    <option>مدير</option>
                                    <option>محرر</option>
                                    <option>مستخدم</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        المستخدم</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        البريد الإلكتروني</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        الدور</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        الحالة</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        آخر نشاط</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-3 space-x-reverse">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&amp;h=40&amp;fit=crop&amp;crop=face"
                                                alt="">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">أحمد محمد
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">#12345</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        ahmed.mohamed@example.com</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200">مدير</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">نشط</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">منذ
                                        ساعتين</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2 space-x-reverse">
                                            <button
                                                class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">تعديل</button>
                                            <button
                                                class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300">حذف</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-3 space-x-reverse">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://images.unsplash.com/photo-1494790108755-2616b612b829?w=40&amp;h=40&amp;fit=crop&amp;crop=face"
                                                alt="">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">فاطمة علي
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">#12346</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        fatima.ali@example.com</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">محرر</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">نشط</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">منذ
                                        30 دقيقة</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2 space-x-reverse">
                                            <button
                                                class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">تعديل</button>
                                            <button
                                                class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300">حذف</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> --}}

        </div>
    </main>






























    <script>
        // دعم الوضع الليلي والنهاري
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
            if (event.matches) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        });

        // التحكم بالشريط الجانبي للهواتف
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const mainContent = document.querySelector('main');

        function toggleSidebar() {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        mobileMenuBtn.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', closeSidebar);

        // نظام التنقل بين الأقسام
        function showSection(sectionId) {
            // إخفاء جميع الأقسام
            const allSections = document.querySelectorAll('.content-section');
            allSections.forEach(section => {
                section.classList.add('hidden');
            });

            // إظهار القسم المطلوب
            const targetSection = document.getElementById(sectionId + '-section');
            if (targetSection) {
                targetSection.classList.remove('hidden');
            }

            // تحديث حالة الروابط في الشريط الجانبي
           /*  const allLinks = document.querySelectorAll('.nav-link');
            allLinks.forEach(link => {
                link.classList.remove('bg-primary', 'text-white');
                link.classList.add('text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-100',
                    'dark:hover:bg-gray-700');
            }); */

            // تفعيل الرابط النشط
            const activeLink = document.querySelector(`[data-section="${sectionId}"]`);
            if (activeLink) {
                activeLink.classList.add('bg-primary', 'text-white');
                activeLink.classList.remove('text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-100',
                    'dark:hover:bg-gray-700');
            }
        }

        // إضافة مستمعي الأحداث لروابط التنقل
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const sectionId = link.getAttribute('data-section');
                showSection(sectionId);

                // إغلاق الشريط الجانبي في الهواتف
                if (window.innerWidth < 768) {
                    closeSidebar();
                }
            });
        });

        // تحديث تخطيط الصفحة عند تغيير حجم الشاشة
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                closeSidebar();
            }
        });

        // تأثيرات تفاعلية إضافية
        const hoverElements = document.querySelectorAll('.hover-scale');
        hoverElements.forEach(element => {
            element.addEventListener('mouseenter', () => {
                element.style.transform = 'scale(1.02)';
            });

            element.addEventListener('mouseleave', () => {
                element.style.transform = 'scale(1)';
            });
        });

    </script>


</body>

</html>
