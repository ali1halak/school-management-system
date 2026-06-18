<x-guest-layout>
    <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
        
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
        </span>
        <h1 class="mt-4 text-xl font-extrabold text-slate-900">تعيين كلمة مرور جديدة</h1>
        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">اختر كلمة مرور قوية لم تستخدمها من قبل.</p>

        <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
            @csrf

            
            <input type="hidden" name="token" value="{{ $request->route('token') }}">


            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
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
                <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">كلمة المرور الجديدة</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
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

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">تأكيد كلمة المرور</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    placeholder="••••••••"
                    @class([
                        'w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:outline-none focus:ring-2',
                        'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('password_confirmation'),
                        'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('password_confirmation'),
                    ]) />
                @error('password_confirmation')
                    <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <button type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-200">
                حفظ كلمة المرور
            </button>
        </form>
    </div>
</x-guest-layout>
