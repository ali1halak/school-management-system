<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">الصفوف الدراسية</h1>
    </x-slot>

    
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900">الصفوف الدراسية</h2>
            <p class="mt-0.5 text-sm text-slate-500">إدارة جميع الصفوف الدراسية في المدرسة</p>
        </div>
        <a href="{{ route('classrooms.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="h-4 w-4"><path d="M12 5v14M5 12h14"/></svg>
            إضافة صف
        </a>
    </div>

   
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-right text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold text-slate-500">
                        <th class="px-5 py-3.5">الاسم</th>
                        <th class="px-5 py-3.5">الوصف</th>
                        <th class="px-5 py-3.5">السعة</th>
                        <th class="px-5 py-3.5">عدد المعلمين</th>
                        <th class="px-5 py-3.5">عدد الطلاب</th>
                        <th class="px-5 py-3.5 text-left">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($classrooms as $classroom)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $classroom->name }}</td>
                            <td class="px-5 py-3.5 text-slate-500">{{ $classroom->description ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $classroom->capacity }}</td>
                            <td class="px-5 py-3.5"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $classroom->teachers_count }}</span></td>
                            <td class="px-5 py-3.5"><span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">{{ $classroom->students_count }}</span></td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('classrooms.show', $classroom) }}" title="عرض" class="rounded-md p-1.5 text-slate-500 hover:bg-slate-100 hover:text-brand-600">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </a>
                                    <a href="{{ route('classrooms.edit', $classroom) }}" title="تعديل" class="rounded-md p-1.5 text-slate-500 hover:bg-slate-100 hover:text-brand-600">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                    </a>
                                    <button type="button" title="حذف"
                                        @click="$dispatch('confirm-delete', { action: '{{ route('classrooms.destroy', $classroom) }}', name: '{{ $classroom->name }}' })"
                                        class="rounded-md p-1.5 text-slate-500 hover:bg-red-50 hover:text-red-600">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="text-sm font-bold text-slate-700">لا توجد صفوف بعد</p>
                                <p class="mt-1 text-xs text-slate-500">ابدأ بإضافة أول صف دراسي.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="mt-4">
        {{ $classrooms->links() }}
    </div>
</x-app-layout>
