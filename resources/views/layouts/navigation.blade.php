<div class="flex h-full w-full flex-col border-l border-slate-200 bg-white">
    
    <div class="flex h-16 items-center gap-2.5 border-b border-slate-200 px-5">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-brand-600 text-white">
            <svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path d="M12 3 1 9l11 6 9-4.9V17h2V9L12 3Z"/><path d="M5 13.2V17c0 1.7 3.1 3 7 3s7-1.3 7-3v-3.8l-7 3.8-7-3.8Z"/></svg>
        </span>
        <span class="text-base font-extrabold text-slate-900">Midad School</span>
    </div>

   
    <nav class="flex flex-1 flex-col gap-1 p-3">
        <p class="px-3 pb-1.5 pt-2 text-[11px] font-bold uppercase tracking-wide text-slate-400">القائمة الرئيسية</p>

        <a href="{{ route('dashboard') }}"
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition',
                'bg-brand-50 font-bold text-brand-700' => request()->routeIs('dashboard'),
                'font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs('dashboard'),
            ])>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
            لوحة التحكم
        </a>

       
        <a href="{{ route('classrooms.index') }}"
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition',
                'bg-brand-50 font-bold text-brand-700' => request()->routeIs('classrooms.*'),
                'font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs('classrooms.*'),
            ])>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M9 8h.01M9 12h.01M9 16h.01M15 8h.01M15 12h.01M15 16h.01"/></svg>
            الصفوف الدراسية
        </a>

        
        <a href="{{ route('teachers.index') }}"
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition',
                'bg-brand-50 font-bold text-brand-700' => request()->routeIs('teachers.*'),
                'font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs('teachers.*'),
            ])>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
            المعلمون
        </a>

      
        <a href="{{ route('students.index') }}"
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition',
                'bg-brand-50 font-bold text-brand-700' => request()->routeIs('students.*'),
                'font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs('students.*'),
            ])>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5"><path d="M12 4 2 9l10 5 8-4v6"/><path d="M6 11.5V16c0 1.4 2.7 2.5 6 2.5s6-1.1 6-2.5v-4.5"/></svg>
            الطلاب
        </a>
    </nav>

   
    <div class="border-t border-slate-200 p-3">
        <div class="flex items-center gap-3 rounded-lg p-2">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
            <div class="min-w-0">
                <p class="truncate text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
</div>
