<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PRAHLIX ERP</title>
    <!-- Local Compiled Tailwind CSS Output & Standalone JS -->
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
    <script src="{{ asset('js/tailwind.min.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } h1, h2, .font-display { font-family: 'Outfit', sans-serif; }</style>
</head>
<body class="h-full flex items-center justify-center p-6 relative overflow-hidden bg-slate-950">

    <!-- Background glowing gradients -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-600/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md bg-slate-900/80 backdrop-blur-xl border border-slate-800 p-8 rounded-3xl shadow-2xl space-y-6 z-10">
        
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-purple-600 mx-auto flex items-center justify-center font-bold text-white text-xl shadow-lg shadow-indigo-500/30 font-display">
                P
            </div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">PRAHLIX ERP</h1>
            <p class="text-xs text-slate-400">Enterprise Resource Planning Platform</p>
        </div>

        @if(session('error'))
            <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Standard Clean Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Company Email</label>
                <input type="email" name="email" required placeholder="name@prahlix.com" class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white text-xs focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white text-xs focus:border-indigo-500 focus:outline-none">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all">
                Sign In to Platform
            </button>
        </form>

        <div class="text-center pt-2 text-[11px] text-slate-500">
            Backend RBAC automatically loads your role-authorized dashboard.
        </div>

    </div>

</body>
</html>
