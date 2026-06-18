
<div>
    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">الاسم <span class="text-red-500">*</span></label>
    <input id="name" type="text" name="name" value="{{ old('name', $classroom->name ?? '') }}" required
        placeholder="مثال: الصف الأول - أ"
        @class([
            'w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:outline-none focus:ring-2',
            'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('name'),
            'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('name'),
        ]) />
    @error('name')
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">الوصف <span class="text-slate-400">(اختياري)</span></label>
    <textarea id="description" name="description" rows="3"
        placeholder="وصف مختصر للصف الدراسي..."
        @class([
            'w-full resize-none rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:outline-none focus:ring-2',
            'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('description'),
            'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('description'),
        ])>{{ old('description', $classroom->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="capacity" class="mb-1.5 block text-sm font-medium text-slate-700">السعة الاستيعابية <span class="text-red-500">*</span></label>
    <input id="capacity" type="number" name="capacity" min="1" value="{{ old('capacity', $classroom->capacity ?? 30) }}" required
        @class([
            'w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-800 transition focus:outline-none focus:ring-2 sm:w-48',
            'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('capacity'),
            'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('capacity'),
        ]) />
    
    @error('capacity')
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
