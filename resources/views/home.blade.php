<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950 text-slate-100 scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAHLIX TECHNOLOGIES — Enterprise Resource Planning (ERP)</title>
    <meta name="description" content="Unified Enterprise Resource Planning platform for PRAHLIX TECHNOLOGIES PVT. LTD. covering Payroll Engine, Sprint Operations, IT Asset Registry, CRM, and DB Audit Logging.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Local Compiled Tailwind CSS Output & Standalone JS -->
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
    <script src="{{ asset('js/tailwind.min.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Local Alpine.js -->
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
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.07);
        }
        .glow-effect {
            box-shadow: 0 0 50px -10px rgba(99, 102, 241, 0.25);
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
</head>
<body class="h-full antialiased bg-slate-950 text-slate-100 flex flex-col selection:bg-indigo-500 selection:text-white" x-data="{ mobileMenuOpen: false }">

    <!-- Top Navigation Bar -->
    <header class="fixed top-0 inset-x-0 z-50 glass-panel border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-600 via-purple-600 to-pink-500 flex items-center justify-center font-bold text-white text-xl shadow-lg shadow-indigo-500/30 font-display shrink-0">
                    P
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-black text-lg tracking-wider text-white">PRAHLIX</span>
                    <span class="text-[10px] uppercase font-bold tracking-widest text-indigo-400">ERP PLATFORM</span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden lg:flex items-center gap-8 text-xs font-semibold text-slate-300">
                <a href="#modules" class="hover:text-indigo-400 transition-colors">ERP Modules</a>
                <a href="#roles" class="hover:text-indigo-400 transition-colors">RBAC Governance</a>
                <a href="#payroll" class="hover:text-indigo-400 transition-colors">Payroll & Tax Engine</a>
                <a href="#agile" class="hover:text-indigo-400 transition-colors">Agile Sprints</a>
                <a href="#security" class="hover:text-indigo-400 transition-colors">Audit & Telemetry</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:opacity-95 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2">
                        <span>Go to Dashboard</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:opacity-95 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2">
                        <span>Sign In to Workstation</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    </a>
                @endauth

                <!-- Mobile Hamburger Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-slate-300 hover:text-white p-2 rounded-xl hover:bg-slate-800 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             @click.away="mobileMenuOpen = false" 
             class="lg:hidden glass-panel border-t border-slate-800 p-6 space-y-4 text-sm font-semibold">
            <a href="#modules" @click="mobileMenuOpen = false" class="block text-slate-300 hover:text-white py-1">ERP Modules</a>
            <a href="#roles" @click="mobileMenuOpen = false" class="block text-slate-300 hover:text-white py-1">RBAC Governance</a>
            <a href="#payroll" @click="mobileMenuOpen = false" class="block text-slate-300 hover:text-white py-1">Payroll & Tax Engine</a>
            <a href="#agile" @click="mobileMenuOpen = false" class="block text-slate-300 hover:text-white py-1">Agile Sprints</a>
            <a href="#security" @click="mobileMenuOpen = false" class="block text-slate-300 hover:text-white py-1">Audit & Telemetry</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="pt-36 sm:pt-44 lg:pt-48 pb-20 px-4 sm:px-6 relative">
        <!-- Radial Glow Ambient Background -->
        <div class="absolute top-1/4 left-1/3 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-gradient-to-tr from-indigo-600/30 via-purple-600/20 to-pink-600/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 right-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-12 lg:gap-8">
                
                <!-- Left Column: Copy, CTAs & Quick Role Access -->
                <div class="lg:col-span-7 space-y-8 text-left">
                    
                    <!-- Live Status Pill -->
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass-panel border border-indigo-500/40 text-xs font-semibold text-indigo-300 shadow-md">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping shrink-0"></span>
                        <span>PRAHLIX ERP v1.0 — Statutory Payroll & Enterprise Suite</span>
                    </div>

                    <!-- Main Hero Headline -->
                    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight text-white font-display leading-[1.1]">
                        Next-Gen Enterprise <br>
                        <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-300 to-pink-400">
                            Governance & Payroll
                        </span>
                    </h1>

                    <!-- Hero Subtitle -->
                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl font-normal leading-relaxed">
                        Unify PRAHLIX TECHNOLOGIES PVT. LTD. across statutory payroll calculations (TDS/PF), 9-tier RBAC security, Agile sprint velocity, IT asset tracking, and real-time HTTP traffic telemetry.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold text-sm shadow-xl shadow-indigo-600/30 hover:opacity-95 transition-all text-center transform hover:-translate-y-0.5">
                                Open Workstation Dashboard →
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold text-sm shadow-xl shadow-indigo-600/30 hover:opacity-95 transition-all text-center transform hover:-translate-y-0.5">
                                Access Platform Sign In →
                            </a>
                        @endauth
                        <a href="#modules" class="px-8 py-4 rounded-2xl glass-panel text-slate-200 hover:text-white font-bold text-sm border border-slate-800 hover:border-slate-700 transition-all text-center">
                            Explore Enterprise Modules
                        </a>
                    </div>

                    <!-- Quick Role Direct Access Pills -->
                    <div class="pt-4 border-t border-slate-800/80 space-y-3">
                        <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Instant Role Access Points:</div>
                        <div class="flex flex-wrap gap-2 text-xs">
                            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-rose-500/30 text-rose-300 font-bold transition-all flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                <span>Super Admin</span>
                            </a>
                            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-amber-500/30 text-amber-300 font-bold transition-all flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                <span>Chairman</span>
                            </a>
                            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-purple-500/30 text-purple-300 font-bold transition-all flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>
                                <span>CEO</span>
                            </a>
                            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-emerald-500/30 text-emerald-300 font-bold transition-all flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span>Finance</span>
                            </a>
                            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-pink-500/30 text-pink-300 font-bold transition-all flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-pink-400"></span>
                                <span>HR Operations</span>
                            </a>
                            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-indigo-500/30 text-indigo-300 font-bold transition-all flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                                <span>Developer</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Right Column: Live Enterprise Dashboard Command Preview Window -->
                <div class="lg:col-span-5 relative">
                    <div class="glass-panel p-6 rounded-3xl border border-indigo-500/30 shadow-2xl shadow-indigo-600/20 space-y-5 relative z-10 glow-effect">
                        
                        <!-- Window Controls Header Bar -->
                        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-rose-500"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                                <span class="text-xs font-mono text-slate-400 ml-2">prahlix-erp-live-console</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span class="text-[10px] font-mono text-emerald-400 uppercase font-bold">INTERNAL ONLINE</span>
                            </div>
                        </div>

                        <!-- Mini Live Metric Grid -->
                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="glass-card p-3.5 rounded-2xl border-l-2 border-emerald-500">
                                <div class="text-slate-400 text-[11px] font-semibold">Monthly Payroll Cost</div>
                                <div class="text-xl font-extrabold text-emerald-400 font-display mt-0.5">₹2.37M</div>
                                <div class="text-[10px] text-emerald-300/80 mt-0.5">✓ Statutory Lock Active</div>
                            </div>

                            <div class="glass-card p-3.5 rounded-2xl border-l-2 border-purple-500">
                                <div class="text-slate-400 text-[11px] font-semibold">YTD Revenue Invoiced</div>
                                <div class="text-xl font-extrabold text-purple-400 font-display mt-0.5">₹5.20M</div>
                                <div class="text-[10px] text-purple-300/80 mt-0.5">Milestone Engine</div>
                            </div>
                        </div>

                        <!-- Telemetry & Sprint Status Panel -->
                        <div class="glass-card p-4 rounded-2xl space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-white flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    <span>Real-Time Request Telemetry</span>
                                </span>
                                <span class="text-[11px] font-mono text-cyan-400 font-bold">14ms latency</span>
                            </div>

                            <!-- Live Activity Stream Rows -->
                            <div class="space-y-2 text-[11px]">
                                <div class="p-2 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                                    <div class="flex items-center gap-2 truncate">
                                        <span class="px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-bold font-mono">POST</span>
                                        <span class="text-slate-300 truncate">/payroll/process-batch</span>
                                    </div>
                                    <span class="text-emerald-400 font-mono font-bold shrink-0">200 OK</span>
                                </div>

                                <div class="p-2 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                                    <div class="flex items-center gap-2 truncate">
                                        <span class="px-1.5 py-0.5 rounded bg-indigo-500/20 text-indigo-300 font-bold font-mono">GET</span>
                                        <span class="text-slate-300 truncate">/traffic/stream</span>
                                    </div>
                                    <span class="text-indigo-400 font-mono font-bold shrink-0">200 OK</span>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Security Badge -->
                        <div class="p-3 rounded-xl bg-slate-900/90 border border-indigo-500/20 flex items-center justify-between text-xs">
                            <span class="text-slate-300 flex items-center gap-2 font-medium">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>9-Tier RBAC & Audit Log Active</span>
                            </span>
                            <span class="text-[10px] text-slate-500 font-mono">SQLite DB</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Modules Section -->
    <section id="modules" class="py-24 px-4 sm:px-6 bg-slate-950/80 border-t border-slate-900 relative">
        <div class="max-w-7xl mx-auto space-y-16">
            
            <div class="text-center space-y-3">
                <span class="text-xs uppercase tracking-widest text-indigo-400 font-bold">Enterprise Architecture</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white font-display">Nine Integrated Operational Modules</h2>
                <p class="text-sm text-slate-400 max-w-2xl mx-auto">Built as a high-performance unified platform eliminating disconnected tools and manual calculations.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Module 1: Payroll Engine -->
                <div id="payroll" class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-emerald-500/40 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-emerald-400 transition-colors">1. Payroll & Statutory Engine</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Attendance Lock state machine freezing TDS tax slabs, EPF @ 12%, and LWP deductions with PDF payslip generation.</p>
                </div>

                <!-- Module 2: Salary Management -->
                <div class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-teal-500/40 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-teal-500/20 flex items-center justify-center text-teal-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-teal-400 transition-colors">2. Salary Structure & CTC Simulator</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Interactive CTC simulator, basic/HRA percentage split reviser, appraisal history log, and performance bonus manager.</p>
                </div>

                <!-- Module 3: Agile Sprints -->
                <div id="agile" class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-indigo-500/40 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 flex items-center justify-center text-indigo-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-indigo-400 transition-colors">3. Agile Sprint Operations</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">5-column Kanban board, bug severity classification, sprint burndown metrics, and Git webhook auto-status sync.</p>
                </div>

                <!-- Module 4: IT Asset Registry -->
                <div class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-amber-500/40 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/20 flex items-center justify-center text-amber-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-amber-400 transition-colors">4. IT Hardware Assets & Cloud Infra</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Hardware registry tracking serial numbers, MAC addresses, holder reassignment audit log, and cloud server expenses.</p>
                </div>

                <!-- Module 5: CRM & Invoicing -->
                <div class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-purple-500/40 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-purple-500/20 flex items-center justify-center text-purple-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-purple-400 transition-colors">5. CRM & Milestone Billing</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Lead pipeline stages, deal-to-project converter, milestone billing, Accounts Receivable Aging (0-90+ days), and payment ledger.</p>
                </div>

                <!-- Module 6: HR & Leaves -->
                <div class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-rose-500/40 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/20 flex items-center justify-center text-rose-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-rose-400 transition-colors">6. HR Leaves & Onboarding</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Sick, Casual, and Earned leave allowances with manager approval routing and automatic LWP feed to payroll engine.</p>
                </div>

                <!-- Module 7: DB Audit Logs -->
                <div id="security" class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-cyan-500/40 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-cyan-500/20 flex items-center justify-center text-cyan-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-cyan-400 transition-colors">7. Immutable DB Audit Logs</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Database activity log capturing logins, payroll approvals, salary revisions, and role changes with client IP tracking.</p>
                </div>

                <!-- Module 8: Web Traffic Telemetry -->
                <div class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-blue-500/40 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-blue-500/20 flex items-center justify-center text-blue-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-blue-400 transition-colors">8. Traffic Capture Telemetry</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Automated request capture middleware measuring server latency (ms), HTTP status codes, device types, and auto-polling JSON stream.</p>
                </div>

                <!-- Module 9: User RBAC Console -->
                <div class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-pink-500/40 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-pink-500/20 flex items-center justify-center text-pink-400 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white group-hover:text-pink-400 transition-colors">9. User Directory & RBAC Console</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Super Admin control center for creating employee accounts, assigning 9 role tiers, configuring CTC, and deactivating accounts.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Role Governance & RBAC Matrix Section -->
    <section id="roles" class="py-24 px-4 sm:px-6 relative">
        <div class="max-w-7xl mx-auto space-y-12">
            
            <div class="text-center space-y-3">
                <span class="text-xs uppercase tracking-widest text-pink-400 font-bold">Role-Based Access Control</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white font-display">Nine Role Tiers & Permission Matrix</h2>
                <p class="text-sm text-slate-400 max-w-2xl mx-auto">Every user logs in with email and password, automatically routing to their role-authorized dashboard view.</p>
            </div>

            <!-- Role Matrix Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div class="glass-card p-5 rounded-2xl border-l-4 border-rose-500 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-rose-400 uppercase">Tier 0 — Super Admin</span>
                        <span class="text-[10px] font-mono text-slate-400">`superadmin@prahlix.com`</span>
                    </div>
                    <h4 class="text-base font-bold text-white">Super Admin Control</h4>
                    <p class="text-xs text-slate-400">Unrestricted authority across all modules, DB backups, cache clearing, and user RBAC console.</p>
                </div>

                <div class="glass-card p-5 rounded-2xl border-l-4 border-amber-500 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-amber-400 uppercase">Tier 1 — Chairman</span>
                        <span class="text-[10px] font-mono text-slate-400">`chairman@prahlix.com`</span>
                    </div>
                    <h4 class="text-base font-bold text-white">Chairman Executive</h4>
                    <p class="text-xs text-slate-400">Macro financial totals only (Valuation, Headcount, YoY Cost). Individual salaries and bugs hidden.</p>
                </div>

                <div class="glass-card p-5 rounded-2xl border-l-4 border-purple-500 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-purple-400 uppercase">Tier 2 — CEO</span>
                        <span class="text-[10px] font-mono text-slate-400">`ceo@prahlix.com`</span>
                    </div>
                    <h4 class="text-base font-bold text-white">CEO Operational Board</h4>
                    <p class="text-xs text-slate-400">Company-wide P&L, departmental cost distribution, payroll batch sign-offs, and CRM deal pipeline.</p>
                </div>

                <div class="glass-card p-5 rounded-2xl border-l-4 border-emerald-500 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-400 uppercase">Tier 4 — Finance Manager</span>
                        <span class="text-[10px] font-mono text-slate-400">`finance@prahlix.com`</span>
                    </div>
                    <h4 class="text-base font-bold text-white">Finance & Accounts</h4>
                    <p class="text-xs text-slate-400">Payroll batch approval queue, Accounts Receivable Aging (0-90+ days), and client invoices.</p>
                </div>

                <div class="glass-card p-5 rounded-2xl border-l-4 border-pink-500 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-pink-400 uppercase">Tier 4 — HR Manager</span>
                        <span class="text-[10px] font-mono text-slate-400">`hr@prahlix.com`</span>
                    </div>
                    <h4 class="text-base font-bold text-white">HR & Talent Operations</h4>
                    <p class="text-xs text-slate-400">Attendance Lock trigger, payroll draft generator, leave approval queue, and onboarding checklists.</p>
                </div>

                <div class="glass-card p-5 rounded-2xl border-l-4 border-indigo-500 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-indigo-400 uppercase">Tier 5 — Software Developer</span>
                        <span class="text-[10px] font-mono text-slate-400">`dev@prahlix.com`</span>
                    </div>
                    <h4 class="text-base font-bold text-white">Developer Workstation</h4>
                    <p class="text-xs text-slate-400">My assigned Kanban sprint tasks, my hardware assets, leave applications, and downloadable payslips.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-900 bg-slate-950 py-12 px-4 sm:px-6 text-xs text-slate-400">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-white font-display">P</div>
                <div>
                    <div class="font-bold text-white">PRAHLIX TECHNOLOGIES PVT. LTD.</div>
                    <div class="text-[11px] text-slate-500">Unified Internal Enterprise Resource Planning System</div>
                </div>
            </div>
            <div class="text-center md:text-right">
                © 2026 PRAHLIX TECHNOLOGIES PVT. LTD. All rights reserved. Classification: Internal Enterprise Confidential.
            </div>
        </div>
    </footer>

</body>
</html>
