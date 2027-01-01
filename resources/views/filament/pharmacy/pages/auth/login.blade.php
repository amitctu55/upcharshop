<x-filament-panels::page.simple>
    <form method="POST" action="{{ route('pharmacy-admin.login.submit') }}" class="space-y-5">
        @csrf

        @if($errors->any())
            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="space-y-1.5">
            <label for="email" class="block text-sm font-semibold text-gray-900 dark:text-gray-100">Email address *</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="owner@apollocare-rx.com"
                   class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3 py-2 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
        </div>

        <div class="space-y-1.5">
            <label for="password" class="block text-sm font-semibold text-gray-900 dark:text-gray-100">Password *</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3 py-2 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-400">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-gray-300 text-teal-600">
                <span>Remember me</span>
            </label>
            <a href="{{ url('/demo') }}" class="font-semibold text-teal-600 hover:underline">1-Click Demo Switcher &rarr;</a>
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition">
            Sign in
        </button>

        <div class="pt-3 border-t border-gray-200 dark:border-gray-800 text-[11px] text-gray-500 space-y-1">
            <div class="font-bold text-gray-700 dark:text-gray-300">Demo Credentials (Password: <code>password</code>):</div>
            <div>Owner: <code>owner@apollocare-rx.com</code> &bull; Purchase: <code>purchase@apollocare-rx.com</code></div>
            <div>Dispenser: <code>dispenser@apollocare-rx.com</code> &bull; Content: <code>gallery@apollocare-rx.com</code></div>
        </div>
    </form>
</x-filament-panels::page.simple>
