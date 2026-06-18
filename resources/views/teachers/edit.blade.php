<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">تعديل معلم</h1>
    </x-slot>

    <div class="mx-auto max-w-2xl">
        <nav class="mb-4 flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('teachers.index') }}" class="hover:text-brand-600">المعلمون</a>
            <span>/</span>
            <span class="font-semibold text-slate-700">تعديل: {{ $teacher->name }}</span>
        </nav>

        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-extrabold text-slate-900">تعديل بيانات المعلم</h2>
            </div>

            <form method="POST" action="{{ route('teachers.update', $teacher) }}">
                @csrf
                @method('PUT')

                <div class="space-y-5 p-6">
                    @include('teachers._form')
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
                    <a href="{{ route('teachers.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">إلغاء</a>
                    <button type="submit" class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
