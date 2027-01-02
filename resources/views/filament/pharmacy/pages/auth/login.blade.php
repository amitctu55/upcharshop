<x-filament-panels::page.simple>
    <form method="POST" action="{{ route('pharmacy-admin.login.submit') }}" class="space-y-4"
          onsubmit="const b=document.getElementById('rx-login-btn'); b.disabled=true; b.textContent='Signing in...';">
        @csrf

        @if($errors->any())
            <div role="alert" class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="space-y-1.5">
            <label for="rx-email" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                Email Address *
            </label>
            <input id="rx-email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="owner@apollocare-rx.com"
                   class="w-full min-h-[44px] rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-500/25">
        </div>

        <div class="space-y-1.5">
            <label for="rx-password" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                Password *
            </label>
            <div class="relative">
                <input id="rx-password" name="password" type="password" required autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full min-h-[44px] rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 pl-3.5 pr-16 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-500/25">
                <button type="button" onclick="toggleRxPassword()"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 px-2 py-1 rounded-md text-xs font-bold text-gray-500 hover:text-gray-800 dark:hover:text-gray-200">
                    <span id="rx-pw-toggle-label">Show</span>
                </button>
            </div>
        </div>

        <div class="flex items-center">
            <label class="inline-flex items-center gap-2 text-xs font-medium text-gray-600 dark:text-gray-400 cursor-pointer">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                <span>Keep me signed in</span>
            </label>
        </div>

        <div class="space-y-2.5 pt-1">
            <button type="submit" id="rx-login-btn"
                    class="w-full min-h-[44px] py-2.5 px-4 rounded-xl bg-teal-600 hover:bg-teal-700 active:scale-[0.99] text-white font-bold text-sm shadow-sm transition">
                Sign in
            </button>

            <a href="{{ url('/demo') }}"
               class="w-full min-h-[42px] py-2 px-4 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/60 hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-800 dark:text-gray-200 font-bold text-xs flex items-center justify-center gap-1.5 transition">
                <span>1-Click Demo Switcher</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        {{-- Interactive Demo Accounts --}}
        <div class="pt-4 border-t border-gray-200 dark:border-gray-800 space-y-2.5">
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold uppercase tracking-wider">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                    Demo Mode
                </span>
                <span class="text-[11px] text-gray-500">Click to autofill &bull; Pass: <code class="font-mono font-bold text-gray-700 dark:text-gray-300">password</code></span>
            </div>

            <div class="grid grid-cols-2 gap-2">
                @foreach([
                    ['role' => 'Owner', 'email' => 'owner@apollocare-rx.com'],
                    ['role' => 'Purchase', 'email' => 'purchase@apollocare-rx.com'],
                    ['role' => 'Dispenser', 'email' => 'dispenser@apollocare-rx.com'],
                    ['role' => 'Content', 'email' => 'gallery@apollocare-rx.com'],
                ] as $chip)
                <button type="button" onclick="fillRxDemo('{{ $chip['email'] }}')"
                        class="text-left p-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 hover:border-teal-500 hover:bg-teal-50/40 dark:hover:bg-teal-950/30 transition">
                    <div class="text-xs font-bold text-gray-900 dark:text-white">{{ $chip['role'] }}</div>
                    <div class="text-[10px] font-mono text-gray-500 truncate">{{ $chip['email'] }}</div>
                </button>
                @endforeach
            </div>
        </div>
    </form>

    <script>
        function toggleRxPassword() {
            const input = document.getElementById('rx-password');
            const label = document.getElementById('rx-pw-toggle-label');
            if (!input || !label) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            label.textContent = show ? 'Hide' : 'Show';
        }
        function fillRxDemo(email) {
            const e = document.getElementById('rx-email');
            const p = document.getElementById('rx-password');
            if (e) e.value = email;
            if (p) p.value = 'password';
        }
    </script>
</x-filament-panels::page.simple>
