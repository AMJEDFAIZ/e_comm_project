<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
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
        .sidebar-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hover-scale {
            transition: transform 0.2s ease;
        }

        .hover-scale:hover {
            transform: scale(1.02);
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

        .modal {
            backdrop-filter: blur(4px);
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .notification {
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900 font-sans">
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
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face"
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

                    <a href="#" data-section="dashboard"
                        class="nav-link flex items-center space-x-3 space-x-reverse p-3 rounded-lg bg-primary text-white hover-scale">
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

                    <a href="#" data-section="products"
                        class="nav-link flex items-center space-x-3 space-x-reverse p-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover-scale">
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

    <!-- طبقة التمويه للهواتف -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-10 hidden md:hidden"></div>

    <!-- المحتوى الرئيسي -->
    <main class="mr-0 md:mr-64 mt-16 min-h-screen sidebar-transition">
        <div class="p-6">
            <!-- قسم لوحة القيادة -->
          {{--  <div id="dashboard-section" class="content-section">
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

            <!-- قسم المنتجات مع نظام CRUD -->
            <div id="products-section" class="content-section hidden">
                <!-- رأس القسم -->
                <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">إدارة المنتجات</h2>
                        <p class="text-gray-600 dark:text-gray-400">إدارة كتالوج المنتجات والمخزون مع عمليات CRUD كاملة
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <button id="add-product-btn"
                            class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-primary/90 transition-colors">
                            <i class="fas fa-plus ml-2"></i>
                            إضافة منتج جديد
                        </button>
                        <button id="toggle-view-btn"
                            class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 py-3 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                <!-- فلاتر البحث والتصفية -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 mb-6 border border-gray-200 dark:border-gray-700">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="relative">
                            <input type="text" id="search-products" placeholder="البحث عن منتج..."
                                class="w-full text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-primary text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700">
                            <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                        </div>
                        <select id="filter-category"
                            class="text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700">
                            <option value="">جميع الفئات</option>
                            <option value="electronics">إلكترونيات</option>
                            <option value="clothing">ملابس</option>
                            <option value="books">كتب</option>
                            <option value="home">منزل وحديقة</option>
                        </select>
                        <select id="filter-status"
                            class="text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700">
                            <option value="">جميع الحالات</option>
                            <option value="active">نشط</option>
                            <option value="inactive">غير نشط</option>
                            <option value="out-of-stock">نفذ المخزون</option>
                        </select>
                        <select id="sort-by"
                            class="text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700">
                            <option value="name">ترتيب حسب الاسم</option>
                            <option value="price-low">السعر: من الأقل للأعلى</option>
                            <option value="price-high">السعر: من الأعلى للأقل</option>
                            <option value="stock">المخزون</option>
                            <option value="date">تاريخ الإضافة</option>
                        </select>
                    </div>
                </div>

                <!-- عرض البطاقات -->
                <div id="cards-view">
                    <div id="products-grid"
                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        <!-- سيتم ملء المنتجات هنا ديناميكياً -->
                    </div>
                </div>

                <!-- عرض الجدول -->
                <div id="table-view" class="hidden">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            المنتج</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            الفئة</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            السعر</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            المخزون</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            الحالة</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody id="products-table-body"
                                    class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    <!-- سيتم ملء الجدول هنا ديناميكياً -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- باقي الأقسام -->
            <div id="users-section" class="content-section hidden">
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
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400">محتوى إدارة المستخدمين</p>
                </div>
            </div>

            <div id="analytics-section" class="content-section hidden">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">التحليلات والتقارير</h2>
                    <p class="text-gray-600 dark:text-gray-400">نظرة شاملة على أداء النظام والمبيعات</p>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400">محتوى التحليلات</p>
                </div>
            </div>

            <div id="add-user-section" class="content-section hidden">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">إضافة مستخدم جديد</h2>
                    <p class="text-gray-600 dark:text-gray-400">إنشاء حساب مستخدم جديد في النظام</p>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400">نموذج إضافة مستخدم</p>
                </div>
            </div>

            <div id="calendar-section" class="content-section hidden">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">التقويم</h2>
                    <p class="text-gray-600 dark:text-gray-400">إدارة المواعيد والأحداث</p>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400">عرض التقويم</p>
                </div>
            </div>

            <div id="permissions-section" class="content-section hidden">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">إدارة الصلاحيات</h2>
                    <p class="text-gray-600 dark:text-gray-400">تخصيص أذونات المستخدمين والأدوار</p>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400">محتوى إدارة الصلاحيات</p>
                </div>
            </div>

            <div id="categories-section" class="content-section hidden">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">إدارة الفئات</h2>
                    <p class="text-gray-600 dark:text-gray-400">تنظيم وإدارة فئات المنتجات</p>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400">محتوى إدارة الفئات</p>
                </div>
            </div>

            <div id="articles-section" class="content-section hidden">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">إدارة المقالات</h2>
                    <p class="text-gray-600 dark:text-gray-400">كتابة وإدارة محتوى الموقع</p>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400">محتوى إدارة المقالات</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal إضافة/تعديل منتج -->
    <div id="product-modal"
        class="fixed inset-0 bg-black bg-opacity-50 modal flex items-center justify-center z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h3 id="modal-title" class="text-xl font-semibold text-gray-800 dark:text-white">إضافة منتج جديد
                    </h3>
                    <button id="close-modal-btn" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="product-form" class="p-6 space-y-6">
                <input type="hidden" id="product-id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">اسم
                            المنتج</label>
                        <input type="text" id="product-name"
                            class="w-full text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">الفئة</label>
                        <select id="product-category"
                            class="w-full text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary"
                            required>
                            <option value="">اختر الفئة</option>
                            <option value="electronics">إلكترونيات</option>
                            <option value="clothing">ملابس</option>
                            <option value="books">كتب</option>
                            <option value="home">منزل وحديقة</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">وصف المنتج</label>
                    <textarea id="product-description" rows="4"
                        class="w-full text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary"
                        placeholder="وصف تفصيلي للمنتج..."></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">السعر</label>
                        <input type="number" id="product-price" step="0.01"
                            class="w-full text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">السعر
                            المخفض</label>
                        <input type="number" id="product-sale-price" step="0.01"
                            class="w-full text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">الكمية</label>
                        <input type="number" id="product-stock"
                            class="w-full text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary"
                            required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">حالة المنتج</label>
                    <select id="product-status"
                        class="w-full text-base border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary">
                        <option value="active">نشط</option>
                        <option value="inactive">غير نشط</option>
                    </select>
                </div>

                <div class="flex space-x-4 space-x-reverse pt-4">
                    <button type="submit"
                        class="flex-1 bg-primary text-white py-3 px-6 rounded-lg hover:bg-primary/90 transition-colors font-medium">
                        <span id="submit-text">إضافة المنتج</span>
                    </button>
                    <button type="button" id="cancel-btn"
                        class="px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors font-medium">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal عرض المنتج -->
    <div id="view-product-modal"
        class="fixed inset-0 bg-black bg-opacity-50 modal flex items-center justify-center z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-white">تفاصيل المنتج</h3>
                    <button id="close-view-modal-btn"
                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <div id="view-product-content">
                    <!-- سيتم ملء المحتوى ديناميكياً -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal تأكيد الحذف -->
    <div id="delete-modal"
        class="fixed inset-0 bg-black bg-opacity-50 modal flex items-center justify-center z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg max-w-md w-full mx-4">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-xl"></i>
                    </div>
                    <div class="mr-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">تأكيد الحذف</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">هل أنت متأكد من حذف هذا المنتج؟</p>
                    </div>
                </div>

                <div
                    class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mb-6">
                    <p class="text-yellow-800 dark:text-yellow-200 text-sm">
                        <i class="fas fa-warning ml-2"></i>
                        هذا الإجراء لا يمكن التراجع عنه. سيتم حذف المنتج نهائياً من النظام.
                    </p>
                </div>

                <div class="flex space-x-3 space-x-reverse">
                    <button id="confirm-delete-btn"
                        class="flex-1 bg-red-600 text-white py-3 px-4 rounded-lg hover:bg-red-700 transition-colors font-medium">
                        نعم، احذف المنتج
                    </button>
                    <button id="cancel-delete-btn"
                        class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 py-3 px-4 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-medium">
                        إلغاء
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- منطقة الإشعارات -->
    <div id="notifications-area" class="fixed top-20 left-4 z-50 space-y-2">
        <!-- سيتم إضافة الإشعارات هنا ديناميكياً -->
    </div>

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

        // متغيرات عامة
        let products = [{
                id: 1,
                name: 'سماعات لاسلكية عالية الجودة',
                category: 'electronics',
                description: 'سماعات لاسلكية عالية الجودة مع تقنية إلغاء الضوضاء وبطارية تدوم 30 ساعة',
                price: 299.99,
                salePrice: 199.99,
                stock: 25,
                status: 'active',
                image: 'gradient-blue-purple'
            },
            {
                id: 2,
                name: 'قميص قطني أنيق',
                category: 'clothing',
                description: 'قميص قطني عالي الجودة مناسب لجميع المناسبات بألوان متعددة',
                price: 89.99,
                salePrice: null,
                stock: 0,
                status: 'active',
                image: 'gradient-green-blue'
            },
            {
                id: 3,
                name: 'كتاب تعلم البرمجة',
                category: 'books',
                description: 'دليل شامل لتعلم البرمجة من البداية حتى الاحتراف مع أمثلة عملية',
                price: 79.99,
                salePrice: null,
                stock: 50,
                status: 'active',
                image: 'gradient-yellow-red'
            },
            {
                id: 4,
                name: 'طاولة خشبية',
                category: 'home',
                description: 'طاولة خشبية عملية ومتينة مناسبة للمنزل والمكتب',
                price: 499.99,
                salePrice: 399.99,
                stock: 8,
                status: 'active',
                image: 'gradient-purple-pink'
            }
        ];

        let currentView = 'cards';
        let editingProductId = null;
        let deletingProductId = null;
        let filteredProducts = [...products];

        // وظائف النظام الأساسية

        // التحكم بالشريط الجانبي
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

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
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.add('hidden');
            });

            const targetSection = document.getElementById(sectionId + '-section');
            if (targetSection) {
                targetSection.classList.remove('hidden');
            }

            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('bg-primary', 'text-white');
                link.classList.add('text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-100',
                    'dark:hover:bg-gray-700');
            });

            const activeLink = document.querySelector(`[data-section="${sectionId}"]`);
            if (activeLink) {
                activeLink.classList.add('bg-primary', 'text-white');
                activeLink.classList.remove('text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-100',
                    'dark:hover:bg-gray-700');
            }
        }

        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const sectionId = link.getAttribute('data-section');
                showSection(sectionId);

                if (window.innerWidth < 768) {
                    closeSidebar();
                }
            });
        });

        // وظائف نظام CRUD للمنتجات

        // عرض الإشعارات
        function showNotification(message, type = 'success') {
            const notificationsArea = document.getElementById('notifications-area');
            const notification = document.createElement('div');

            const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
            const icon = type === 'success' ? 'fa-check' : type === 'error' ? 'fa-times' : 'fa-info';

            notification.className = `notification p-4 rounded-lg shadow-lg ${bgColor} text-white max-w-sm`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${icon} ml-2"></i>
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="mr-auto text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;

            notificationsArea.appendChild(notification);

            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }

        // الحصول على اسم الفئة
        function getCategoryName(category) {
            const categories = {
                'electronics': 'إلكترونيات',
                'clothing': 'ملابس',
                'books': 'كتب',
                'home': 'منزل وحديقة'
            };
            return categories[category] || category;
        }

        // الحصول على كلاس التدرج
        function getGradientClass(image) {
            const gradients = {
                'gradient-blue-purple': 'from-blue-400 to-purple-500',
                'gradient-green-blue': 'from-green-400 to-blue-500',
                'gradient-yellow-red': 'from-yellow-400 to-red-500',
                'gradient-purple-pink': 'from-purple-400 to-pink-500'
            };
            return gradients[image] || 'from-gray-400 to-gray-500';
        }

        // عرض المنتجات في شكل بطاقات
        function renderProductCards() {
            const productsGrid = document.getElementById('products-grid');

            productsGrid.innerHTML = '';

            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className =
                    'bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden hover-scale';

                const stockStatus = product.stock === 0 ? 'نفذ المخزون' : product.stock < 10 ? 'مخزون منخفض' :
                    'متوفر';
                const stockColor = product.stock === 0 ? 'bg-red-500' : product.stock < 10 ? 'bg-yellow-500' :
                    'bg-green-500';

                productCard.innerHTML = `
                    <div class="relative">
                        <div class="h-48 bg-gradient-to-br ${getGradientClass(product.image)}"></div>
                        <span class="absolute top-3 right-3 ${stockColor} text-white text-xs px-2 py-1 rounded-full">${stockStatus}</span>
                        <div class="absolute bottom-3 left-3 flex space-x-2 space-x-reverse">
                            <button onclick="viewProduct(${product.id})" class="bg-white dark:bg-gray-800 p-2 rounded-full shadow-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="fas fa-eye text-gray-600 dark:text-gray-300"></i>
                            </button>
                            <button onclick="editProduct(${product.id})" class="bg-white dark:bg-gray-800 p-2 rounded-full shadow-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="fas fa-edit text-primary"></i>
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-semibold text-gray-800 dark:text-white text-lg line-clamp-2">${product.name}</h3>
                            <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded">${getCategoryName(product.category)}</span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-3 line-clamp-2">${product.description}</p>
                        <div class="flex justify-between items-center mb-3">
                            <div class="flex flex-col">
                                <span class="text-2xl font-bold text-primary">$${product.price}</span>
                                ${product.salePrice ? `<span class="text-xs text-gray-500 dark:text-gray-400 line-through">$${product.salePrice}</span>` : ''}
                            </div>
                            <div class="text-center">
                                <span class="text-sm text-gray-500 dark:text-gray-400">المخزون</span>
                                <p class="font-bold ${product.stock === 0 ? 'text-red-600' : product.stock < 10 ? 'text-yellow-600' : 'text-green-600'}">${product.stock}</p>
                            </div>
                        </div>
                        <div class="flex space-x-2 space-x-reverse">
                            <button onclick="editProduct(${product.id})" class="flex-1 bg-primary text-white py-2 rounded-lg hover:bg-primary/90 transition-colors text-sm">
                                <i class="fas fa-edit ml-1"></i> تعديل
                            </button>
                            <button onclick="confirmDeleteProduct(${product.id})" class="px-3 py-2 border border-red-300 dark:border-red-600 text-red-600 dark:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;

                productsGrid.appendChild(productCard);
            });

            // إضافة بطاقة "إضافة منتج جديد"
            const addCard = document.createElement('div');
            addCard.className =
                'bg-white dark:bg-gray-800 rounded-xl shadow-lg border-2 border-dashed border-gray-300 dark:border-gray-600 hover:border-primary dark:hover:border-primary transition-colors cursor-pointer hover-scale';
            addCard.innerHTML = `
                <div class="h-64 flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                    <i class="fas fa-plus text-4xl mb-4"></i>
                    <p class="font-medium">إضافة منتج جديد</p>
                </div>
            `;
            addCard.addEventListener('click', openAddProductModal);
            productsGrid.appendChild(addCard);
        }

        // عرض المنتجات في شكل جدول
        function renderProductTable() {
            const tableBody = document.getElementById('products-table-body');

            tableBody.innerHTML = '';

            filteredProducts.forEach(product => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 dark:hover:bg-gray-700';

                const stockStatus = product.stock === 0 ? 'نفذ المخزون' : product.stock < 10 ? 'مخزون منخفض' :
                    'متوفر';
                const stockColorClass = product.stock === 0 ?
                    'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200' :
                    product.stock < 10 ? 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' :
                    'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200';

                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center space-x-3 space-x-reverse">
                            <div class="w-12 h-12 bg-gradient-to-br ${getGradientClass(product.image)} rounded-lg flex-shrink-0"></div>
                            <div>
                                <div class="text-sm font-medium text-gray-900 dark:text-white">${product.name}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">#PRD${product.id.toString().padStart(3, '0')}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">${getCategoryName(product.category)}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                        $${product.price}
                        ${product.salePrice ? `<span class="text-xs text-gray-500 line-through block">$${product.salePrice}</span>` : ''}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">${product.stock}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${stockColorClass}">${stockStatus}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2 space-x-reverse">
                            <button onclick="viewProduct(${product.id})" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200">عرض</button>
                            <button onclick="editProduct(${product.id})" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">تعديل</button>
                            <button onclick="confirmDeleteProduct(${product.id})" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300">حذف</button>
                        </div>
                    </td>
                `;

                tableBody.appendChild(row);
            });
        }

        // عرض المنتجات حسب النوع المحدد
        function renderProducts() {
            if (currentView === 'cards') {
                renderProductCards();
            } else {
                renderProductTable();
            }
        }

        // تبديل طريقة العرض
        function toggleView() {
            const cardsView = document.getElementById('cards-view');
            const tableView = document.getElementById('table-view');
            const toggleBtn = document.getElementById('toggle-view-btn');

            if (currentView === 'cards') {
                currentView = 'table';
                cardsView.classList.add('hidden');
                tableView.classList.remove('hidden');
                toggleBtn.innerHTML = '<i class="fas fa-th-large"></i>';
            } else {
                currentView = 'cards';
                cardsView.classList.remove('hidden');
                tableView.classList.add('hidden');
                toggleBtn.innerHTML = '<i class="fas fa-list"></i>';
            }

            renderProducts();
        }

        // فتح نافذة إضافة منتج
        function openAddProductModal() {
            editingProductId = null;
            document.getElementById('modal-title').textContent = 'إضافة منتج جديد';
            document.getElementById('submit-text').textContent = 'إضافة المنتج';
            document.getElementById('product-form').reset();
            document.getElementById('product-modal').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        // تعديل منتج
        function editProduct(id) {
            const product = products.find(p => p.id === id);
            if (!product) return;

            editingProductId = id;
            document.getElementById('modal-title').textContent = 'تعديل المنتج';
            document.getElementById('submit-text').textContent = 'حفظ التغييرات';

            document.getElementById('product-id').value = product.id;
            document.getElementById('product-name').value = product.name;
            document.getElementById('product-category').value = product.category;
            document.getElementById('product-description').value = product.description;
            document.getElementById('product-price').value = product.price;
            document.getElementById('product-sale-price').value = product.salePrice || '';
            document.getElementById('product-stock').value = product.stock;
            document.getElementById('product-status').value = product.status;

            document.getElementById('product-modal').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        // عرض تفاصيل المنتج
        function viewProduct(id) {
            const product = products.find(p => p.id === id);
            if (!product) return;

            const content = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="h-64 bg-gradient-to-br ${getGradientClass(product.image)} rounded-lg mb-4"></div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">${product.name}</h3>
                            <span class="text-sm bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded mt-2 inline-block">${getCategoryName(product.category)}</span>
                        </div>

                        <div class="text-gray-600 dark:text-gray-400">
                            <p>${product.description}</p>
                        </div>

                        <div class="flex items-center space-x-4 space-x-reverse">
                            <div>
                                <span class="text-3xl font-bold text-primary">$${product.price}</span>
                                ${product.salePrice ? `<span class="text-lg text-gray-500 dark:text-gray-400 line-through ml-2">$${product.salePrice}</span>` : ''}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-sm text-gray-500 dark:text-gray-400">المخزون</p>
                                <p class="text-xl font-bold ${product.stock === 0 ? 'text-red-600' : product.stock < 10 ? 'text-yellow-600' : 'text-green-600'}">${product.stock}</p>
                            </div>
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-sm text-gray-500 dark:text-gray-400">الحالة</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${product.status === 'active' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200'}">${product.status === 'active' ? 'نشط' : 'غير نشط'}</span>
                            </div>
                        </div>

                        <div class="flex space-x-3 space-x-reverse pt-4">
                            <button onclick="editProduct(${product.id}); closeViewModal();" class="flex-1 bg-primary text-white py-2 px-4 rounded-lg hover:bg-primary/90 transition-colors">
                                <i class="fas fa-edit ml-2"></i>تعديل المنتج
                            </button>
                            <button onclick="confirmDeleteProduct(${product.id}); closeViewModal();" class="px-4 py-2 border border-red-300 dark:border-red-600 text-red-600 dark:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <i class="fas fa-trash ml-2"></i>حذف
                            </button>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('view-product-content').innerHTML = content;
            document.getElementById('view-product-modal').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        // تأكيد حذف المنتج
        function confirmDeleteProduct(id) {
            deletingProductId = id;
            document.getElementById('delete-modal').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        // حذف المنتج
        function deleteProduct() {
            if (deletingProductId) {
                products = products.filter(p => p.id !== deletingProductId);
                applyFilters();
                showNotification('تم حذف المنتج بنجاح', 'success');
                closeDeleteModal();
            }
        }

        // إغلاق النوافذ
        function closeModal() {
            document.getElementById('product-modal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            editingProductId = null;
        }

        function closeViewModal() {
            document.getElementById('view-product-modal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            deletingProductId = null;
        }

        // البحث والفلترة
        function applyFilters() {
            const searchTerm = document.getElementById('search-products').value.toLowerCase();
            const categoryFilter = document.getElementById('filter-category').value;
            const statusFilter = document.getElementById('filter-status').value;
            const sortBy = document.getElementById('sort-by').value;

            filteredProducts = products.filter(product => {
                const matchesSearch = product.name.toLowerCase().includes(searchTerm) ||
                    product.description.toLowerCase().includes(searchTerm);
                const matchesCategory = !categoryFilter || product.category === categoryFilter;

                let matchesStatus = true;
                if (statusFilter === 'active') matchesStatus = product.status === 'active';
                else if (statusFilter === 'inactive') matchesStatus = product.status === 'inactive';
                else if (statusFilter === 'out-of-stock') matchesStatus = product.stock === 0;

                return matchesSearch && matchesCategory && matchesStatus;
            });

            // الترتيب
            filteredProducts.sort((a, b) => {
                switch (sortBy) {
                    case 'name':
                        return a.name.localeCompare(b.name);
                    case 'price-low':
                        return a.price - b.price;
                    case 'price-high':
                        return b.price - a.price;
                    case 'stock':
                        return b.stock - a.stock;
                    default:
                        return a.id - b.id;
                }
            });

            renderProducts();
        }

        // معالجة النماذج والأحداث

        // إرسال نموذج المنتج
        document.getElementById('product-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = {
                name: document.getElementById('product-name').value,
                category: document.getElementById('product-category').value,
                description: document.getElementById('product-description').value,
                price: parseFloat(document.getElementById('product-price').value),
                salePrice: document.getElementById('product-sale-price').value ? parseFloat(document
                    .getElementById('product-sale-price').value) : null,
                stock: parseInt(document.getElementById('product-stock').value),
                status: document.getElementById('product-status').value,
                image: 'gradient-blue-purple' // افتراضي
            };

            if (editingProductId) {
                // تحديث منتج موجود
                const productIndex = products.findIndex(p => p.id === editingProductId);
                if (productIndex !== -1) {
                    products[productIndex] = {
                        ...products[productIndex],
                        ...formData
                    };
                    showNotification('تم تحديث المنتج بنجاح', 'success');
                }
            } else {
                // إضافة منتج جديد
                const newProduct = {
                    id: Date.now(),
                    ...formData
                };
                products.push(newProduct);
                showNotification('تم إضافة المنتج بنجاح', 'success');
            }

            applyFilters();
            closeModal();
        });

        // أحداث الأزرار
        document.getElementById('add-product-btn').addEventListener('click', openAddProductModal);
        document.getElementById('toggle-view-btn').addEventListener('click', toggleView);
        document.getElementById('close-modal-btn').addEventListener('click', closeModal);
        document.getElementById('cancel-btn').addEventListener('click', closeModal);
        document.getElementById('close-view-modal-btn').addEventListener('click', closeViewModal);
        document.getElementById('confirm-delete-btn').addEventListener('click', deleteProduct);
        document.getElementById('cancel-delete-btn').addEventListener('click', closeDeleteModal);

        // أحداث البحث والفلترة
        document.getElementById('search-products').addEventListener('input', applyFilters);
        document.getElementById('filter-category').addEventListener('change', applyFilters);
        document.getElementById('filter-status').addEventListener('change', applyFilters);
        document.getElementById('sort-by').addEventListener('change', applyFilters);

        // تحديث تخطيط الصفحة عند تغيير حجم الشاشة
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                closeSidebar();
            }
        });

        // تأثيرات تفاعلية
        document.querySelectorAll('.hover-scale').forEach(element => {
            element.addEventListener('mouseenter', () => {
                element.style.transform = 'scale(1.02)';
            });

            element.addEventListener('mouseleave', () => {
                element.style.transform = 'scale(1)';
            });
        });

        // تهيئة الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            renderProducts();
        });

        // تشغيل عرض المنتجات عند تحميل الصفحة
        renderProducts();
    </script>
</body>

</html>
