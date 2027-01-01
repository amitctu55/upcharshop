<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Demo &amp; Account Switcher &bull; Upchar.shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">
    <div class="bg-slate-950 text-slate-300 text-xs py-2.5 px-4 sm:px-8 border-b border-slate-800">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded bg-amber-400 text-slate-950 font-extrabold text-[10px] uppercase">DEMO MODE</span>
                <span>Upchar.shop (Workboat Media Private Limited) &bull; Sandboxed Evaluator Portal</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ url('/pharmacy') }}" class="hover:text-white">&larr; Agency Storefront</a>
                <a href="{{ url('/p/apollocare-rx') }}" class="text-teal-400 hover:text-teal-300 font-semibold">View Demo Storefront &nearr;</a>
            </div>
        </div>
    </div>

    <main class="max-w-6xl mx-auto py-12 px-4 sm:px-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">One-Click Evaluator Access</span>
                <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Demo Pharmacy Admin &amp; Staff Portals</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Test role-scoped RBAC panels in one click on <strong>{{ $demoTenant?->name ?? 'ApolloCare Rx Pharmacy' }}</strong>.
                    Every staff login opens an isolated panel showing only permitted modules.
                </p>
            </div>
            <form method="POST" action="{{ route('pharmacy.demo.reset') }}">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-800 text-xs font-bold transition">
                    Reset Demo Data
                </button>
            </form>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-100 border border-emerald-200 text-emerald-900 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid md:grid-cols-2 gap-6">
            @foreach($demoAccounts as $acc)
            @php $isAdmin = $acc->role_key === 'pharmacy_admin'; @endphp
            <div class="bg-white rounded-3xl border {{ $isAdmin ? 'border-teal-300 ring-2 ring-teal-500/10' : 'border-slate-200' }} p-6 shadow-sm flex flex-col justify-between gap-5">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $isAdmin ? 'bg-teal-100 text-teal-800' : 'bg-slate-100 text-slate-700' }}">
                            {{ $isAdmin ? 'Tenant Owner' : 'Role-Scoped Staff' }} &bull; {{ $acc->role_key }}
                        </span>
                        <span class="text-[11px] font-mono text-slate-400">{{ $acc->portal_url }}</span>
                    </div>
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $acc->label }}</h2>
                    <p class="text-sm text-slate-600">{{ $acc->description }}</p>
                    <div class="pt-2 text-xs font-mono bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-700">
                        <div>Email: <strong>{{ $acc->user?->email }}</strong></div>
                        <div>Password: <strong>password</strong></div>
                    </div>
                </div>

                <form method="POST" action="{{ route('pharmacy.demo.login', $acc) }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-3 rounded-xl font-bold text-sm text-white transition {{ $isAdmin ? 'bg-teal-600 hover:bg-teal-700' : 'bg-slate-900 hover:bg-slate-800' }}">
                        {{ $isAdmin ? 'Demo Pharmacy Admin Login' : 'Demo ' . $acc->label . ' Login' }} &rarr;
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </main>
</body>
</html>
