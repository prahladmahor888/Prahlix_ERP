<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $title ?? 'PRAHLIX ERP — Enterprise Platform' }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Local Compiled Tailwind CSS Output & Standalone JS -->
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
    <script src="{{ asset('js/tailwind.min.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Local Chart.js & Alpine.js -->
    <script src="{{ asset('js/chart.min.js') }}"></script>
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Outfit', sans-serif; }
        .glass-panel {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-card {
            background: rgba(30, 41, 59, 0.65);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            overflow: hidden;
            word-break: break-word;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
        
        /* Mobile touch scrolling */
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
        }

        /* Native Date Picker Calendar Customization & Dark Theme Trigger */
        input[type="date"] {
            color-scheme: dark;
            cursor: pointer;
        }
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(0.9);
            cursor: pointer;
            opacity: 0.85;
            padding: 4px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
            background: rgba(255, 255, 255, 0.15);
        }
    </style>
</head>
<body class="h-full antialiased bg-slate-950 text-slate-100 flex flex-col" x-data="{ desktopSidebarOpen: true, mobileSidebarOpen: false }">

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="fixed top-5 right-5 z-50 bg-emerald-500/90 text-white px-4 py-3 rounded-xl shadow-2xl backdrop-blur-md flex items-center gap-3 border border-emerald-400/30 text-xs sm:text-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
            <svg class="w-5 h-5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="fixed top-5 right-5 z-50 bg-rose-500/90 text-white px-4 py-3 rounded-xl shadow-2xl backdrop-blur-md flex items-center gap-3 border border-rose-400/30 text-xs sm:text-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
            <svg class="w-5 h-5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <div class="flex h-screen overflow-hidden relative">

        <!-- Mobile Drawer Backdrop Overlay -->
        <div x-show="mobileSidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileSidebarOpen = false" 
             class="fixed inset-0 z-40 bg-slate-950/80 backdrop-blur-md lg:hidden"></div>

        <!-- Sidebar Navigation (Desktop Collapsible & Mobile Slide-Over) -->
        <aside class="fixed lg:static inset-y-0 left-0 z-50 glass-panel flex flex-col flex-shrink-0 transition-all duration-300 ease-in-out"
               :class="{
                   'translate-x-0': mobileSidebarOpen,
                   '-translate-x-full lg:translate-x-0': !mobileSidebarOpen,
                   'w-64': desktopSidebarOpen,
                   'lg:w-20': !desktopSidebarOpen
               }">
            <!-- Logo Header -->
            <div class="h-16 flex items-center justify-between px-5 border-b border-slate-800/80">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-purple-500 flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-500/30 text-lg shrink-0">
                        P
                    </div>
                    <div class="flex flex-col" x-show="desktopSidebarOpen || mobileSidebarOpen">
                        <span class="font-display font-extrabold text-base tracking-wide bg-clip-text text-transparent bg-gradient-to-r from-white via-slate-100 to-indigo-300">PRAHLIX</span>
                        <span class="text-[10px] uppercase font-bold tracking-widest text-indigo-400">ERP PLATFORM</span>
                    </div>
                </a>
                <button @click="mobileSidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Role Badge Banner -->
            @auth
            @php
                $activeRole = session('active_role', Auth::user()->roles->first()?->slug ?? 'developer');
                $roleColors = [
                    'super_admin' => 'from-rose-600 to-indigo-600 border-rose-400/40',
                    'admin' => 'from-rose-600 to-indigo-600 border-rose-400/40',
                    'chairman' => 'from-amber-500 to-yellow-600 border-amber-400/30',
                    'ceo' => 'from-purple-600 to-indigo-600 border-purple-400/30',
                    'gm' => 'from-blue-600 to-cyan-600 border-blue-400/30',
                    'cto' => 'from-emerald-600 to-teal-600 border-emerald-400/30',
                    'finance_manager' => 'from-green-600 to-emerald-700 border-green-400/30',
                    'hr_manager' => 'from-pink-600 to-rose-600 border-pink-400/30',
                    'devops' => 'from-orange-600 to-amber-600 border-orange-400/30',
                    'developer' => 'from-indigo-600 to-blue-600 border-indigo-400/30',
                    'beta_tester' => 'from-slate-600 to-slate-800 border-slate-400/30',
                ];
                $roleColor = $roleColors[$activeRole] ?? 'from-indigo-600 to-blue-600 border-indigo-400/30';
            @endphp
            <div class="px-4 py-3 border-b border-slate-800/60" x-show="desktopSidebarOpen || mobileSidebarOpen">
                <div class="bg-gradient-to-r {{ $roleColor }} px-3 py-2 rounded-lg border text-white text-xs font-semibold flex items-center justify-between shadow-sm">
                    <span class="uppercase tracking-wider">ROLE: {{ str_replace('_', ' ', strtoupper($activeRole)) }}</span>
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                </div>
            </div>
            @endauth

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                <a href="{{ route('dashboard') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">Dashboard</span>
                </a>

                @auth
                @if(in_array($activeRole, ['super_admin', 'admin', 'chairman', 'ceo']))
                <a href="{{ route('admin.users.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">User Directory & RBAC</span>
                </a>
                @endif

                @if(in_array($activeRole, ['super_admin', 'admin']))
                <a href="{{ route('admin.settings') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('admin.settings') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">System Operations & Settings</span>
                </a>
                @endif

                <!-- Payroll Engine Link -->
                @if(in_array($activeRole, ['super_admin', 'admin', 'chairman', 'ceo', 'finance_manager', 'hr_manager', 'developer']))
                <a href="{{ route('payroll.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('payroll.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">Payroll & Payslips</span>
                </a>
                @endif

                <!-- Salary Management Module Link -->
                @if(in_array($activeRole, ['super_admin', 'admin', 'chairman', 'ceo', 'finance_manager', 'hr_manager']))
                <a href="{{ route('salary.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('salary.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-teal-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">Salary Structures</span>
                </a>
                @endif

                <!-- Projects & Sprint Board Link -->
                @if(in_array($activeRole, ['super_admin', 'admin', 'chairman', 'ceo', 'gm', 'cto', 'developer']))
                <a href="{{ route('projects.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('projects.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-indigo-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">Agile Sprints</span>
                </a>
                @endif

                <!-- IT Asset Registry Link -->
                @if(in_array($activeRole, ['super_admin', 'admin', 'chairman', 'ceo', 'gm', 'cto', 'finance_manager', 'devops', 'developer']))
                <a href="{{ route('assets.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('assets.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">IT Assets & Cloud</span>
                </a>
                @endif

                <!-- CRM & Invoices Link -->
                @if(in_array($activeRole, ['super_admin', 'admin', 'chairman', 'ceo', 'gm', 'finance_manager']))
                <a href="{{ route('crm.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('crm.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-purple-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">CRM & Invoicing</span>
                </a>
                @endif

                <!-- HR Leaves & Onboarding Link -->
                @if(in_array($activeRole, ['super_admin', 'admin', 'chairman', 'ceo', 'gm', 'hr_manager', 'cto', 'developer']))
                <a href="{{ route('hr.leaves') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('hr.leaves') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">Leave & HR Hub</span>
                </a>
                @endif

                <!-- Company Broadcasts & Holidays Link -->
                <a href="{{ route('announcements.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('announcements.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-indigo-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">Broadcasts & Holidays</span>
                </a>

                <!-- IT & HR Helpdesk Link -->
                <a href="{{ route('support.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('support.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">IT & HR Helpdesk</span>
                </a>

                <!-- Company Policies Repository Link -->
                <a href="{{ route('policies.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('policies.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-purple-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">Company Policies</span>
                </a>

                @if(in_array($activeRole, ['super_admin', 'admin', 'chairman', 'ceo', 'gm', 'finance_manager', 'hr_manager', 'devops']))
                <a href="{{ route('audit.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('audit.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">DB Audit Logs</span>
                </a>
                @endif

                <!-- Traffic Capture Telemetry Link -->
                @if(in_array($activeRole, ['super_admin', 'admin', 'chairman', 'ceo', 'gm', 'cto', 'devops']))
                <a href="{{ route('traffic.index') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('traffic.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                    <svg class="w-5 h-5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span x-show="desktopSidebarOpen || mobileSidebarOpen">Traffic & Telemetry</span>
                </a>
                @endif
                @endauth
            </nav>

            <!-- Bottom User Card -->
            @auth
            <div class="p-4 border-t border-slate-800/80 glass-card">
                <div class="flex items-center justify-between">
                    <a href="{{ route('profile') }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 overflow-hidden group">
                        <div class="w-9 h-9 rounded-full bg-indigo-600 group-hover:bg-indigo-500 transition-colors flex items-center justify-center font-bold text-white text-sm shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="flex flex-col truncate" x-show="desktopSidebarOpen || mobileSidebarOpen">
                            <span class="text-sm font-semibold text-white group-hover:text-indigo-400 transition-colors truncate">{{ Auth::user()->name }}</span>
                            <span class="text-[11px] text-slate-400 truncate">My Profile Settings →</span>
                        </div>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" x-show="desktopSidebarOpen || mobileSidebarOpen">
                        @csrf
                        <button type="submit" title="Logout" class="text-slate-400 hover:text-rose-400 transition-colors p-1.5 rounded-lg hover:bg-rose-500/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            @endauth
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden w-full">

            <!-- Top Header Navbar -->
            <header class="h-16 glass-panel border-b border-slate-800/80 flex items-center justify-between px-4 sm:px-6 z-20 shrink-0">
                <div class="flex items-center gap-3 sm:gap-4 overflow-hidden">
                    <!-- Mobile Hamburger Button -->
                    <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="lg:hidden text-slate-300 hover:text-white p-2 rounded-xl hover:bg-slate-800/60 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    
                    <!-- Desktop Sidebar Toggle Button -->
                    <button @click="desktopSidebarOpen = !desktopSidebarOpen" class="hidden lg:block text-slate-400 hover:text-white p-2 rounded-xl hover:bg-slate-800/60 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    
                    <div class="truncate">
                        <h2 class="text-base sm:text-lg font-bold font-display text-white tracking-tight truncate">{{ $pageHeader ?? 'PRAHLIX Enterprise Resource Planning' }}</h2>
                        <p class="text-xs text-slate-400 hidden md:block truncate">Unified Corporate Governance, Payroll, IT Assets & Sprint Operations</p>
                    </div>
                </div>

                @auth
                <!-- Header Actions -->
                <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                    
                    <!-- Active Role Badge -->
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-800/80 border border-slate-700/60 text-xs font-medium text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span class="hidden sm:inline text-slate-400">Role:</span>
                        <span class="font-bold text-indigo-400 uppercase truncate max-w-[120px] sm:max-w-none">{{ str_replace('_', ' ', Auth::user()->active_role) }}</span>
                    </div>

                    <!-- User Profile Quick Icon -->
                    <a href="{{ route('profile') }}" title="My Profile Settings" class="p-2 rounded-xl bg-slate-800/80 hover:bg-slate-700/60 text-slate-300 hover:text-white transition-all border border-slate-700/60">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </a>

                </div>
                @endauth
            </header>

            <!-- Main Scrollable Body Content -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 space-y-6">
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
