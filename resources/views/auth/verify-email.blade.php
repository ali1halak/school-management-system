<x-guest-layout>
    <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
       
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><rect x="4" y="6" width="16" height="12" rx="2"/><path d="m5 8 7 5 7-5"/></svg>
        </span>
        <h1 class="mt-4 text-xl font-extrabold text-slate-900">تأكيد البريد الإلكتروني</h1>
        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">
            شكراً لتسجيلك! قبل أن تبدأ، يرجى تأكيد بريدك الإلكتروني بالضغط على الرابط الذي أرسلناه لك للتو. إذا لم يصلك البريد، يسعدنا أن نرسل لك رابطاً جديداً.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="mt-4 flex items-center gap-2 rounded-md bg-emerald-50 px-3.5 py-2.5 text-sm font-medium text-emerald-700">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0"><path d="m5 13 4 4L19 7"/></svg>
                تم إرسال رابط تأكيد جديد إلى بريدك الإلكتروني.
            </div>
        @endif

        <div class="mt-6 flex flex-col gap-3">
        
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-200">
                    إعادة إرسال رابط التأكيد
                </button>
            </form>

            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex w-full items-center justify-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-slate-700">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
