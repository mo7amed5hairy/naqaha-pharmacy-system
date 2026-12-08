<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نقاهة - نظام إدارة الصيدليات')</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">
    <style>
        * {
            font-family: 'Cairo', 'Noto Naskh Arabic', 'Segoe UI', Tahoma, Arial, sans-serif;
        }

        body {
            background:
                radial-gradient(1200px 600px at 100% -10%, #e0f2fe 0%, transparent 60%),
                radial-gradient(900px 500px at -10% 110%, #dcfce7 0%, transparent 60%),
                #f8fafc;
            min-height: 100vh;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, .04), 0 8px 24px -12px rgba(15, 23, 42, .08);
        }

        .sky-blue {
            background-color: var(--color-sky-50);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .55rem 1rem;
            border-radius: .6rem;
            font-weight: 600;
            transition: all .15s ease;
            cursor: pointer;
            border: 1px solid transparent;
            font-size: .9rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -6px rgba(2, 132, 199, .5);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -6px rgba(16, 185, 129, .5);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -6px rgba(239, 68, 68, .5);
        }

        .btn-ghost {
            background: white;
            border-color: #e2e8f0;
            color: #334155;
        }

        .btn-ghost:hover {
            background: #f1f5f9;
        }

        .input {
            width: 100%;
            padding: .6rem .85rem;
            border: 1px solid #e2e8f0;
            border-radius: .6rem;
            background: white;
            font-size: .9rem;
            color: #0f172a;
            transition: border-color .15s, box-shadow .15s;
        }

        .input:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, .15);
        }

        .label {
            font-size: .85rem;
            color: #475569;
            font-weight: 600;
            margin-bottom: .35rem;
            display: block;
        }

        .pill {
            display: inline-block;
            padding: .2rem .65rem;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
        }

        .pill-blue {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .pill-green {
            background: #dcfce7;
            color: #15803d;
        }

        .pill-amber {
            background: #fef3c7;
            color: #b45309;
        }

        .pill-rose {
            background: #ffe4e6;
            color: #be123c;
        }

        .pill-violet {
            background: #ede9fe;
            color: #6d28d9;
        }

        .table-wrap {
            overflow: auto;
            border-radius: .75rem;
            border: 1px solid #e2e8f0;
            padding: 1rem;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: .88rem;
        }

        table.data thead {
            background: #f1f5f9;
        }

        table.data th,
        table.data td {
            padding: .7rem .9rem;
            text-align: right;
            border: 1px solid #94a3b8;
        }

        table.dataTable thead th,
        table.dataTable thead td,
        table.dataTable tfoot th,
        table.dataTable tfoot td,
        table.dataTable thead th.dt-head-left,
        table.dataTable thead td.dt-head-left,
        table.dataTable tfoot th.dt-head-left,
        table.dataTable tfoot td.dt-head-left {
            text-align: inherit !important;
        }

        table.data tbody tr:hover {
            background: #f8fafc;
        }


        table.data th {
            padding: .7rem .9rem;
            text-align: right;
            border: 0px !important;
            background: linear-gradient(135deg, #0ea5e9, #0088ce) !important;
            color: #fff !important;
        }


        .logo-section {
            background: #fff;
            padding: .5rem;
            border: 1px solid #ccc;
            border-radius: .5rem;
        }


        .sidebar {
            width: 260px;
            flex-shrink: 0;
            border-left: 1px solid #e2e8f0;
            min-height: 100vh;
            padding: 1.25rem;
            transition: transform 0.3s ease;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .65rem .85rem;
            border-radius: .6rem;
            color: #334155;
            font-weight: 600;
            font-size: .9rem;
            text-decoration: none;
            margin-bottom: .25rem;
        }

        .sidebar a:hover {
            background: #dbe6ed;
        }

        .sidebar a.active {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
            box-shadow: 0 6px 16px -6px rgba(2, 132, 199, .5);
        }

        .sidebar-group-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .65rem .85rem;
            border-radius: .6rem;
            color: #334155;
            font-weight: 600;
            font-size: .9rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .sidebar-group-btn:hover {
            background: #f1f5f9;
        }

        .sidebar-dropdown {
            display: none;
            padding-right: 1.25rem;
            margin-top: 0.25rem;
            border-right: 2px solid #f1f5f9;
            margin-right: 0.75rem;
        }

        .sidebar-dropdown.show {
            display: block;
        }

        .sidebar-group-btn .chevron {
            transition: transform 0.2s;
            font-size: 0.7rem;
        }

        .sidebar-group-btn.open .chevron {
            transform: rotate(-90deg);
        }

        .topbar {

            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: .9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer {
            background: white;
            border-top: 1px solid #e2e8f0;
            padding: 1rem 1.5rem;
            text-align: center;
            color: #64748b;
            font-size: 0.85rem;
            margin-top: auto;
        }

        .main-content {
            display: flex;
            flex-direction: column;
        }


        .stat {
            padding: 1.1rem 1.25rem;
            border-radius: 1rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stat .v {
            font-size: 1.8rem;
            font-weight: 800;
        }

        .stat .l {
            opacity: .9;
            font-size: .85rem;
            font-weight: 600;
        }

        .stat::after {
            content: "";
            position: absolute;
            inset: auto -20px -20px auto;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(255, 255, 255, .25), transparent 70%);
            border-radius: 50%;
        }

        /* Pharmacy Loader */
        .pharmacy-loader {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }

        .pharmacy-loader.active {
            opacity: 1;
            visibility: visible;
        }

        .pharmacy-loader-content {
            text-align: center;
        }

        .pharmacy-loader-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #0ea5e9, #10b981);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            animation: pulse 1.5s infinite;
            margin: 0 auto 1rem;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .pharmacy-loader-text {
            color: #334155;
            font-weight: 600;
            font-size: 1.1rem;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                right: 0;
                top: 0;
                z-index: 1000;
                transform: translateX(100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-right: 0 !important;
            }
        }

        /* Smart Search Dropdown */
        .smart-search-results {
            position: absolute;
            top: 100%;
            right: 0;
            left: 0;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 0.6rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            max-height: 300px;
            overflow-y: auto;
            z-index: 100;
            display: none;
        }

        .smart-search-results.active {
            display: block;
        }

        .smart-search-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .smart-search-item:hover {
            background: #f8fafc;
        }

        .smart-search-item:last-child {
            border-bottom: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #0ea5e9 !important;
            color: white !important;
            border: 1px solid #0ea5e9 !important;
            border-radius: 0.5rem !important;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0 !important;
            border-radius: 0.5rem !important;
            padding: 0.4rem 0.75rem !important;
            margin-right: 0.5rem !important;
        }

        .dataTables_length select {
            padding: 0px !important;
        }

        .dataTables_filter {
            margin-bottom: 1rem !important;
        }

        /* Offline drafts sync indicator */
        .draft-sync-pill {
            position: fixed;
            bottom: 16px;
            left: 16px;
            z-index: 70;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 6px 20px rgba(15, 23, 42, .15);
            background: #fff;
            border: 1px solid #e2e8f0;
            color: #475569;
            transition: background-color .2s, color .2s, border-color .2s;
        }

        .draft-sync-pill[hidden] {
            display: none;
        }

        .draft-sync-pill[data-state="local"] {
            background: #fef9c3;
            border-color: #fde68a;
            color: #854d0e;
        }

        .draft-sync-pill[data-state="syncing"] {
            background: #e0f2fe;
            border-color: #bae6fd;
            color: #075985;
        }

        .draft-sync-pill[data-state="synced"] {
            background: #dcfce7;
            border-color: #bbf7d0;
            color: #166534;
        }

        .draft-sync-pill[data-state="offline"] {
            background: #ffe4e6;
            border-color: #fecdd3;
            color: #9f1239;
        }

        .draft-sync-pill[data-state="error"] {
            background: #fee2e2;
            border-color: #fecaca;
            color: #991b1b;
        }
    
        .burger-btn { display: none; }
        @media (max-width: 1024px) {
            .burger-btn { display: inline-flex !important; align-items:center; justify-content:center; }
            .sidebar {
                position: fixed;
                right: 0;
                top: 0;
                bottom: 0;
                height: 100vh;
                overflow-y: auto;
                transform: translateX(100%);
                transition: transform .2s ease;
                z-index: 60;
                width: 260px;
                max-width: 85vw;
            }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-right: 0 !important; width: 100% !important; max-width: 100% !important; }
            body { overflow-x: hidden; }
        }
        @media (max-width: 768px) {
            .p-6 { padding: 1rem !important; }
            .p-8 { padding: 1rem !important; }
            .text-3xl { font-size: 1.5rem !important; line-height: 2rem !important; }
            .stat .v { font-size: 1.4rem; }
            .btn { white-space: normal; }
            .card { border-radius: .85rem; }
            table.data { min-width: 640px; }
        }
        .table-wrap { overflow-x:auto; -webkit-overflow-scrolling:touch; width:100%; }
        .page-header, .header-row { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
        img, svg { max-width:100%; height:auto; }
        .main-content { min-width:0; }
        @media (min-width: 1025px){ #sidebarOverlay{display:none !important;} }
        @media (max-width: 640px) {
            .topbar-user-name { display:none; }
            .brand-sub { display:none; }
        }

    </style>
    @stack('styles')
</head>

<body>
    <!-- Pharmacy Loader -->
    <div id="pharmacyLoader" class="pharmacy-loader">
        <div class="pharmacy-loader-content">
            <div class="pharmacy-loader-icon">💊</div>
            <div class="pharmacy-loader-text">جاري المعالجة...</div>
        </div>
    </div>

    @auth
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <aside class="sidebar sky-blue bg-slate-50 border-emerald-500/10" id="sidebar">
                <div class="logo-section flex items-center gap-3 mb-6 px-2">
                    <div
                        class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-500 to-emerald-500 flex items-center justify-center text-white text-xl">
                        <img src="{{ asset('images/logo.svg') }}" alt="Logo">
                    </div>
                    <div>
                        <span class="text-sm text-slate-500 whitespace-nowrap">نقاهة</span>
                        <div class="text-sm text-slate-400">نظام إدارة الصيدليات</div>
                        <div class="text-xs text-slate-500">إدارة المخزون والفواتير والتقارير</div>
                    </div>
                </div>
                <nav>
                        @if(auth()->user()->hasPermission('dashboard'))
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                onclick="showLoader()">
                                <i class="fas fa-home"></i><span>الرئيسية</span>
                            </a>
                        @endif

                        @if(auth()->user()->employee_code === '1001' || auth()->user()->hasPermission('drafts'))
                            <a href="{{ route('drafts.index') }}"
                                class="{{ request()->routeIs('drafts.*') ? 'active' : '' }}" onclick="showLoader()">
                                <i class="fas fa-cloud-upload-alt text-amber-500"></i><span>المسودات والنسخ الاحتياطية</span>
                            </a>
                        @endif

                        @if(in_array(auth()->user()->employee_code, ['1001', '7777', '1010']))
                            <a href="{{ route('permissions.index') }}"
                                class="{{ request()->routeIs('permissions.index') ? 'active' : '' }}" onclick="showLoader()">
                                <i class="fas fa-user-shield text-amber-500"></i><span>صلاحيات المستخدمين</span>
                            </a>
                        @endif

                        @if(auth()->user()->hasPermission('users'))
                            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}"
                                onclick="showLoader()">
                                <i class="fas fa-users-cog"></i><span>إدارة المستخدمين</span>
                            </a>
                        @endif

                        @if(auth()->user()->hasPermission('medicines'))
                            <a href="{{ route('medicines.index') }}"
                                class="{{ request()->routeIs('medicines.*') ? 'active' : '' }}" onclick="showLoader()">
                                <i class="fas fa-book-medical"></i><span>قاموس الأدوية</span>
                            </a>
                        @endif

                        @if(auth()->user()->hasPermission('units'))
                            <a href="{{ route('units.index') }}" class="{{ request()->routeIs('units.*') ? 'active' : '' }}"
                                onclick="showLoader()">
                                <i class="fas fa-shapes"></i><span>أنواع الوحدات</span>
                            </a>
                        @endif

                        @if(auth()->user()->hasPermission('stock'))
                            <a href="{{ route('stock.index') }}" class="{{ request()->routeIs('stock.*') ? 'active' : '' }}"
                                onclick="showLoader()">
                                <i class="fas fa-boxes"></i><span>أرصدة الأدوية</span>
                            </a>
                        @endif

                        @if(auth()->user()->hasPermission('stock_transfer'))
                            <a href="{{ route('stock-transfer.index') }}"
                                class="{{ request()->routeIs('stock-transfer.*') ? 'active' : '' }}" onclick="showLoader()">
                                <i class="fas fa-exchange-alt"></i><span>تحويل الأرصدة</span>
                            </a>
                        @endif

                        @if(auth()->user()->hasPermission('dispensed_medicines'))
                            <a href="{{ route('dispensed-medicines.index') }}"
                                class="{{ request()->routeIs('dispensed-medicines.*') ? 'active' : '' }}"
                                onclick="showLoader()">
                                <i class="fas fa-pills"></i><span>الأدوية المنصرفة</span>
                            </a>
                        @endif

                        @if(auth()->user()->hasPermission('invoice_create') || auth()->user()->hasPermission('invoice_list'))
                            <div class="sidebar-group-btn {{ request()->routeIs('invoices.*') ? 'open' : '' }}"
                                onclick="toggleSidebarDropdown('invoices-menu')">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-file-invoice-dollar"></i><span>الفواتير</span>
                                </div>
                                <i class="fas fa-chevron-left chevron"></i>
                            </div>
                            <div id="invoices-menu"
                                class="sidebar-dropdown {{ request()->routeIs('invoices.*') ? 'show' : '' }}">
                                @if(auth()->user()->hasPermission('invoice_create'))
                                    <a href="{{ route('invoices.create') }}"
                                        class="{{ request()->routeIs('invoices.create') ? 'active' : '' }}" onclick="showLoader()">
                                        <i class="fas fa-plus-circle"></i><span>إضافة فاتورة صرف</span>
                                    </a>
                                @endif
                                @if(auth()->user()->hasPermission('invoice_list'))
                                    <a href="{{ route('invoices.index') }}"
                                        class="{{ request()->routeIs('invoices.index') ? 'active' : '' }}" onclick="showLoader()">
                                        <i class="fas fa-list-ul"></i><span>قائمة الفواتير</span>
                                    </a>
                                @endif
                            </div>
                        @endif

                        @if(auth()->user()->hasPermission('report_monthly'))
                            <div class="sidebar-group-btn {{ request()->routeIs('reports.*') ? 'open' : '' }}"
                                onclick="toggleSidebarDropdown('reports-menu')">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-chart-bar"></i><span>كشف المنصرف</span>
                                </div>
                                <i class="fas fa-chevron-left chevron"></i>
                            </div>
                            <div id="reports-menu" class="sidebar-dropdown {{ request()->routeIs('reports.*') ? 'show' : '' }}">
                                <a href="{{ route('reports.monthly') }}"
                                    class="{{ request()->routeIs('reports.monthly') ? 'active' : '' }}" onclick="showLoader()">
                                    <i class="fas fa-calendar-alt"></i><span>شهري</span>
                                </a>
                                <a href="{{ route('reports.daily') }}"
                                    class="{{ request()->routeIs('reports.daily') ? 'active' : '' }}" onclick="showLoader()">
                                    <i class="fas fa-calendar-day"></i><span>يومي</span>
                                </a>
                                <a href="{{ route('reports.clinic') }}"
                                    class="{{ request()->routeIs('reports.clinic') ? 'active' : '' }}" onclick="showLoader()">
                                    <i class="fas fa-clinic-medical"></i><span>منصرف العيادة</span>
                                </a>
                            </div>
                        @endif

                        @if(auth()->user()->hasPermission('report_inventory'))
                            <a href="{{ route('reports.inventory') }}"
                                class="{{ request()->routeIs('reports.inventory') ? 'active' : '' }}" onclick="showLoader()">
                                <i class="fas fa-clipboard-list"></i><span>الجرد</span>
                            </a>
                        @endif

                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); showLoader(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i><span>تسجيل الخروج</span>
                        </a>
                    </nav>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
            </aside>
            <div id="sidebarOverlay" onclick="closeSidebarMobile()" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.35);z-index:55"></div>

            <!-- Main Content -->
            <main class="flex-1 min-w-0 main-content">
                <!-- Topbar -->
                <!-- Topbar -->
                <header class="topbar">
                    <div class="flex items-center gap-3">
                        <button class="burger-btn text-slate-600 p-2 -mr-1 rounded-lg hover:bg-slate-100"
                            onclick="toggleSidebarMobile()" aria-label="فتح القائمة" style="display:none;">
                            <i class="fas fa-bars text-xl"></i>
                        </button>

                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900">
                                @yield('page-title', 'الصفحة الرئيسية')
                            </h1>

                            <p class="text-sm text-slate-500">
                                @yield('page-subtitle', '')
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">

                        <!-- User + Notifications -->
                        <div class="flex items-center gap-3">

                            <div class="text-left">

                                <div class="text-sm font-bold text-slate-800 flex items-center gap-3">

                                    <!-- Notification Bell -->
                                    <div class="relative">

                                        <button id="notif-toggle"
                                            class="relative w-10 h-10 rounded-full hover:bg-slate-100 transition flex items-center justify-center text-slate-600">

                                            <i class="fas fa-bell text-lg"></i>

                                            @if(auth()->user()->unreadNotifications->count() > 0)
                                                <span
                                                    class="absolute -top-1 -left-1 min-w-[18px] h-[18px] px-1 bg-red-500 text-white text-[10px] rounded-full flex items-center justify-center font-bold">
                                                    {{ auth()->user()->unreadNotifications->count() }}
                                                </span>
                                            @endif

                                        </button>

                                        <!-- Dropdown -->
                                        <div id="notif-dropdown"
                                            class="hidden absolute left-0 mt-3 w-80 bg-white border border-slate-200 rounded-2xl shadow-2xl overflow-hidden z-50">

                                            <!-- Header -->
                                            <div class="px-4 py-3 border-b bg-slate-50 flex justify-between items-center">

                                                <span class="font-extrabold text-sm text-slate-800">
                                                    الإشعارات
                                                </span>

                                                @if(auth()->user()->unreadNotifications->count() > 0)
                                                    <form action="{{ route('notifications.markAllRead') }}" method="POST">
                                                        @csrf

                                                        <button type="submit"
                                                            class="text-xs text-sky-600 hover:text-sky-700 font-bold">
                                                            تحديد الكل كمقروء
                                                        </button>
                                                    </form>
                                                @endif

                                            </div>

                                            <!-- Notifications -->
                                            <div class="max-h-[350px] overflow-y-auto">

                                                @forelse(auth()->user()->notifications()->take(10)->get() as $notification)

                                                    <div
                                                        class="p-4 border-b border-slate-100 hover:bg-slate-50 transition {{ $notification->unread() ? 'bg-sky-50' : '' }}">

                                                        <div class="flex gap-3">

                                                            <div
                                                                class="w-9 h-9 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center flex-shrink-0">
                                                                <i class="fas fa-bell text-sm"></i>
                                                            </div>

                                                            <div class="flex-1">

                                                                <p class="text-sm text-slate-700 leading-relaxed font-semibold">
                                                                    {{ $notification->data['message'] ?? 'إشعار جديد' }}
                                                                </p>

                                                                <div class="text-[11px] text-slate-400 mt-1">
                                                                    <i class="far fa-clock ml-1"></i>
                                                                    {{ $notification->created_at->diffForHumans() }}
                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                @empty

                                                    <div class="p-8 text-center text-slate-400">

                                                        <i class="fas fa-bell-slash text-3xl mb-3 opacity-30"></i>

                                                        <div class="text-sm">
                                                            لا توجد إشعارات حالياً
                                                        </div>

                                                    </div>

                                                @endforelse

                                            </div>

                                        </div>

                                    </div>

                                    <span>
                                        مرحبا: {{ auth()->user()->name }}
                                    </span>

                                </div>

                                <div class="text-xs text-slate-500">
                                    كود الموظف: {{ auth()->user()->employee_code }}
                                </div>

                            </div>

                            <!-- Avatar -->
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-sky-500 to-emerald-500 text-white flex items-center justify-center font-bold">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </div>

                        </div>

                    </div>
                </header>


                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mx-6 mt-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm">
                        <i class="fas fa-check-circle ml-1"></i> {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mx-6 mt-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">
                        <i class="fas fa-exclamation-circle ml-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <!-- Content -->
                <div class="p-6 flex-1">
                    @yield('content')
                </div>

                <!-- Footer -->
                <footer class="footer">
                    <div class="font-bold text-slate-800">
                        جميع الحقوق محفوظة &copy; {{ date('Y') }}
                    </div>
                </footer>
            </main>
        </div>
    @else
        @yield('content')
    @endauth

    <script>
        // Show/Hide Loader
        function showLoader() {
            document.getElementById('pharmacyLoader').classList.add('active');
        }

        function hideLoader() {
            document.getElementById('pharmacyLoader').classList.remove('active');
        }

        // Hide loader on page load and back navigation
        window.addEventListener('pageshow', function (event) {
            hideLoader();
        });

        // Also hide when DOM is ready
        document.addEventListener('DOMContentLoaded', function () {
            hideLoader();
        });

        // Auto-show loader on form submit
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function (e) {

                if (form.classList.contains('no-loader')) {
                    return;
                }

                if (form.getAttribute('onsubmit')) {
                    const confirmMsg = form.getAttribute('onsubmit');

                    if (confirmMsg.includes('confirm') && !eval(confirmMsg)) {
                        e.preventDefault();
                        return;
                    }
                }

                showLoader();
            });
        });

        // AJAX with loader
        function ajaxRequest(url, options = {}) {

            showLoader();

            return fetch(url, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                ...options
            }).finally(() => hideLoader());

        }

        window.addEventListener('load', function () {
            const $ = window.jQuery;

            // Notification Bell Toggle
            const notifToggle = document.getElementById('notif-toggle');
            const notifDropdown = document.getElementById('notif-dropdown');

            if (notifToggle && notifDropdown) {
                notifToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    notifDropdown.classList.toggle('hidden');
                });

                document.addEventListener('click', (e) => {
                    if (!notifDropdown.contains(e.target) && !notifToggle.contains(e.target)) {
                        notifDropdown.classList.add('hidden');
                    }
                });
            }
        });

        function toggleSidebarMobile() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (!sidebar) return;
            const willOpen = !sidebar.classList.contains('open');
            sidebar.classList.toggle('open', willOpen);
            if (overlay) overlay.style.display = willOpen ? 'block' : 'none';
        }
        function closeSidebarMobile() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar) sidebar.classList.remove('open');
            if (overlay) overlay.style.display = 'none';
        }
        // close on nav click (mobile)
        document.addEventListener('DOMContentLoaded', function(){
            document.querySelectorAll('#sidebar a').forEach(function(a){
                a.addEventListener('click', function(){ if(window.innerWidth <= 1024) closeSidebarMobile(); });
            });
        });

        // Sidebar Dropdown Toggle
        function toggleSidebarDropdown(id) {
            const el = document.getElementById(id);
            const btn = el.previousElementSibling;

            // Close other dropdowns (optional, but cleaner)
            document.querySelectorAll('.sidebar-dropdown').forEach(dropdown => {
                if (dropdown.id !== id) {
                    dropdown.classList.remove('show');
                    dropdown.previousElementSibling.classList.remove('open');
                }
            });

            el.classList.toggle('show');
            btn.classList.toggle('open');
        }
    </script>

    @auth
        {{-- Loaded before @stack('scripts') so page scripts can use window.PsychDrafts immediately. --}}
        <div id="draftSyncPill" class="draft-sync-pill" data-state="idle" hidden>
            <i class="fas fa-cloud" data-draft-icon></i>
            <span data-draft-text>المسودات جاهزة</span>
        </div>

        <script>
            window.PsychDraftConfig = {
                userId: {{ auth()->id() }},
                routes: {
                    mine: @json(route('drafts.mine')),
                    sync: @json(route('drafts.sync'))
                },
                csrf: @json(csrf_token())
            };
        </script>
        <script src="{{ asset('js/drafts.js') }}"></script>
    @endauth

    <script>
        // Generic table pagination + filter (client-side)
        function initDataTables() {
            document.querySelectorAll('table.data').forEach(function(table) {
                if (table.dataset.dtInit === '1') return;
                const tbody = table.querySelector('tbody');
                if (!tbody) return;
                const rows = Array.from(tbody.querySelectorAll('tr')).filter(function(r){
                    return !r.classList.contains('dt-empty') && !r.querySelector('td[colspan]');
                });
                if (rows.length === 0) return;
                table.dataset.dtInit = '1';
                const wrap = table.closest('.table-wrap') || table.parentElement;
                const controls = document.createElement('div');
                controls.className = 'flex flex-col md:flex-row gap-3 md:items-center md:justify-between mb-3';
                controls.innerHTML = ''
                    + '<div class="flex items-center gap-2 text-sm text-slate-600">'
                    + '  <span>عرض</span>'
                    + '  <select class="input dt-page-size" style="width:auto;min-width:90px;padding:.35rem .6rem">'
                    + '    <option value="10" selected>10</option>'
                    + '    <option value="25">25</option>'
                    + '    <option value="50">50</option>'
                    + '    <option value="100">100</option>'
                    + '  </select>'
                    + '  <span>صفوف</span>'
                    + '</div>'
                    + '<div class="flex items-center gap-2">'
                    + '  <input type="text" class="input dt-search" placeholder="بحث داخل الجدول..." style="max-width:260px">'
                    + '</div>';
                wrap.parentNode.insertBefore(controls, wrap);
                const pager = document.createElement('div');
                pager.className = 'flex flex-col md:flex-row gap-3 md:items-center md:justify-between mt-3 text-sm text-slate-600';
                pager.innerHTML = '<div class="dt-info"></div><div class="flex items-center gap-1 flex-wrap dt-pager"></div>';
                wrap.parentNode.insertBefore(pager, wrap.nextSibling);

                let currentPage = 1;
                let pageSize = 10;
                let filtered = rows.slice();

                function render() {
                    const total = filtered.length;
                    const totalPages = Math.max(1, Math.ceil(total / pageSize));
                    if (currentPage > totalPages) currentPage = totalPages;
                    const start = (currentPage - 1) * pageSize;
                    const end = start + pageSize;
                    rows.forEach(function(r){ r.style.display = 'none'; });
                    filtered.slice(start, end).forEach(function(r){ r.style.display = ''; });
                    const info = pager.querySelector('.dt-info');
                    const from = total ? start + 1 : 0;
                    const to = Math.min(end, total);
                    info.textContent = 'عرض ' + from + ' إلى ' + to + ' من ' + total + ' سجل';
                    const pagerEl = pager.querySelector('.dt-pager');
                    pagerEl.innerHTML = '';
                    function btn(label, page, disabled, active) {
                        const b = document.createElement('button');
                        b.type = 'button';
                        b.textContent = label;
                        b.className = 'px-3 py-1 rounded border ' + (active ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50') + (disabled ? ' opacity-50 cursor-not-allowed' : '');
                        if (!disabled) b.addEventListener('click', function(){ currentPage = page; render(); });
                        pagerEl.appendChild(b);
                    }
                    btn('السابق', Math.max(1, currentPage - 1), currentPage === 1, false);
                    const maxButtons = 5;
                    let s = Math.max(1, currentPage - 2);
                    let e = Math.min(totalPages, s + maxButtons - 1);
                    s = Math.max(1, e - maxButtons + 1);
                    for (let i=s;i<=e;i++) btn(String(i), i, false, i===currentPage);
                    btn('التالي', Math.min(totalPages, currentPage + 1), currentPage === totalPages, false);
                }

                function applyFilter() {
                    const q = (controls.querySelector('.dt-search').value || '').toLowerCase().trim();
                    filtered = rows.filter(function(row){
                        return !q || row.textContent.toLowerCase().includes(q);
                    });
                    currentPage = 1;
                    render();
                }

                controls.querySelector('.dt-search').addEventListener('input', applyFilter);
                controls.querySelector('.dt-page-size').addEventListener('change', function(e){
                    pageSize = parseInt(e.target.value, 10) || 10;
                    currentPage = 1;
                    render();
                });

                applyFilter();
            });
        }

        document.addEventListener('DOMContentLoaded', initDataTables);
        if (document.readyState !== 'loading') initDataTables();
    </script>

    @stack('scripts')
</body>

</html>