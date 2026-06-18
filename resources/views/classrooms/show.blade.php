<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">تفاصيل الصف</h1>
    </x-slot>

    <div class="space-y-6">
        <nav class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('classrooms.index') }}" class="hover:text-brand-600">الصفوف الدراسية</a>
            <span>/</span>
            <span class="font-semibold text-slate-700">{{ $classroom->name }}</span>
        </nav>

        
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $classroom->name }}</h2>
                    <p class="mt-1 max-w-md text-sm text-slate-500">{{ $classroom->description ?? 'لا يوجد وصف.' }}</p>
                </div>
                <a href="{{ route('classrooms.edit', $classroom) }}" class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    تعديل
                </a>
            </div>
            <div class="mt-5 grid grid-cols-2 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-3">
                <div><p class="text-xs font-medium text-slate-500">السعة الاستيعابية</p><p class="mt-1 text-lg font-bold text-slate-900">{{ $classroom->capacity }}</p></div>
                <div><p class="text-xs font-medium text-slate-500">عدد المعلمين</p><p class="mt-1 text-lg font-bold text-slate-900">{{ $classroom->teachers->count() }}</p></div>
                <div><p class="text-xs font-medium text-slate-500">عدد الطلاب</p><p class="mt-1 text-lg font-bold text-slate-900">{{ $classroom->students->count() }}</p></div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
           
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-3.5">
                    <h3 class="font-bold text-slate-900">معلمو الصف</h3>
                </div>
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold text-slate-500">
                            <th class="px-5 py-3">الاسم</th>
                            <th class="px-5 py-3">التخصص</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($classroom->teachers as $teacher)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-slate-800">{{ $teacher->name }}</td>
                                <td class="px-5 py-3 text-slate-500">{{ $teacher->specialization ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-5 py-8 text-center text-sm text-slate-500">لا يوجد معلمون في هذا الصف.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-3.5">
                    <h3 class="font-bold text-slate-900">طلاب الصف</h3>
                </div>
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold text-slate-500">
                            <th class="px-5 py-3">الاسم</th>
                            <th class="px-5 py-3">تاريخ الميلاد</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($classroom->students as $student)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-slate-800">{{ $student->name }}</td>
                                <td class="px-5 py-3 text-slate-500" dir="ltr">{{ $student->birth_date?->format('Y/m/d') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-5 py-8 text-center text-sm text-slate-500">لا يوجد طلاب في هذا الصف.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
