<x-guest-layout>
    <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
      
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><rect x="4" y="6" width="16" height="12" rx="2"/><path d="m5 8 7 5 7-5"/></svg>
        </span>
        <h1 class="mt-4 text-xl font-extrabold text-slate-900">نسيت كلمة المرور؟</h1>
        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">
             أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة المرور.
        </p>

        
        <x-auth-session-status class="mt-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
            @csrf

          
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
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

            
            <button type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-200">
                إرسال رابط إعادة التعيين
            </button>

            <a href="{{ route('login') }}" class="flex items-center justify-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-slate-700">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="m9 6 6 6-6 6"/></svg>
                العودة لتسجيل الدخول
            </a>
        </form>
    </div>
</x-guest-layout>
