<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">لوحة التحكم</h1>
    </x-slot>

    
    <div class="mb-6">
        <h2 class="text-xl font-extrabold text-slate-900">مرحباً، {{ Auth::user()->name }}</h2>
    </div>

    
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
       
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">إجمالي الصفوف</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $classroomsCount ?? 0 }}</p>
                </div>
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M9 8h.01M9 12h.01M9 16h.01M15 8h.01M15 12h.01M15 16h.01"/></svg>
                </span>
            </div>
        </div>

        
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">إجمالي المعلمين</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $teachersCount ?? 0 }}</p>
                </div>
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
                </span>
            </div>
        </div>

       
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">إجمالي الطلاب</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $studentsCount ?? 0 }}</p>
                </div>
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><path d="M12 4 2 9l10 5 8-4v6"/><path d="M6 11.5V16c0 1.4 2.7 2.5 6 2.5s6-1.1 6-2.5v-4.5"/></svg>
                </span>
            </div>
        </div>
    </div>

    
    <div class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <h3 class="font-bold text-slate-900">أحدث الطلاب المسجّلين</h3>
            <a href="{{ route('students.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">عرض الكل</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($recentStudents ?? [] as $student)
                <div class="flex items-center gap-3 px-5 py-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-600">{{ mb_substr($student->name, 0, 1) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-800">{{ $student->name }}</p>
                        <p class="text-xs text-slate-500">{{ $student->classroom?->name ?? 'بدون صف' }}</p>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <p class="text-sm font-bold text-slate-700">لا يوجد طلاب بعد</p>
                    <p class="mt-1 text-xs text-slate-500">سجّل أول طالب لعرضه هنا.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
