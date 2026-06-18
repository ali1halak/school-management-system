<x-guest-layout>
    
    <div class="mb-8 flex flex-col items-center text-center">
        <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-600 text-white shadow-sm">
            <svg viewBox="0 0 24 24" fill="currentColor" class="h-8 w-8">
                <path d="M12 3 1 9l11 6 9-4.9V17h2V9L12 3Z" />
                <path d="M5 13.2V17c0 1.7 3.1 3 7 3s7-1.3 7-3v-3.8l-7 3.8-7-3.8Z" />
            </svg>
        </span>
        <h1 class="mt-4 text-2xl font-extrabold text-slate-900">مرحباً بك</h1>
        <p class="mt-1 text-sm text-slate-500">سجّل دخولك للمتابعة إلى لوحة التحكم</p>
    </div>

    
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

        
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="name@school.edu"
                    @class([
                        'w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:outline-none focus:ring-2',
                        'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('email'),
                        'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('email'),
                    ]) />
                @error('email')
                    <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            
            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="password" class="block text-sm font-medium text-slate-700">كلمة المرور</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">نسيت كلمة المرور؟</a>
                    @endif
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    placeholder="••••••••"
                    @class([
                        'w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:outline-none focus:ring-2',
                        'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('password'),
                        'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('password'),
                    ]) />
                @error('password')
                    <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            
            <label for="remember_me" class="flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" name="remember"
                    class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-200" />
                تذكّرني
            </label>
            <button type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-200">
                تسجيل الدخول
            </button>
        </form>
    </div>

    <p class="mt-6 text-center text-sm text-slate-500">
        ليس لديك حساب؟
        <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-700">إنشاء حساب جديد</a>
    </p>
</x-guest-layout>
