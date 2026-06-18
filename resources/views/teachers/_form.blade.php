{{-- فورم مشترك بين إضافة وتعديل المعلم --}}
<div>
    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">الاسم <span class="text-red-500">*</span></label>
    <input id="name" type="text" name="name" value="{{ old('name', $teacher->name ?? '') }}" required
        placeholder="الاسم الكامل"
        @class([
            'w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:outline-none focus:ring-2',
            'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('name'),
            'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('name'),
        ]) />
    @error('name')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">البريد الإلكتروني <span class="text-red-500">*</span></label>
    <input id="email" type="email" name="email" value="{{ old('email', $teacher->email ?? '') }}" required dir="ltr"
        placeholder="name@school.edu"
        @class([
            'w-full rounded-md border bg-white px-3.5 py-2.5 text-right text-sm text-slate-800 placeholder-slate-400 transition focus:outline-none focus:ring-2',
            'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('email'),
            'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('email'),
        ]) />
    @error('email')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700">رقم الهاتف <span class="text-slate-400">(اختياري)</span></label>
    <input id="phone" type="text" name="phone" value="{{ old('phone', $teacher->phone ?? '') }}" dir="ltr"
        placeholder="05XXXXXXXX"
        @class([
            'w-full rounded-md border bg-white px-3.5 py-2.5 text-right text-sm text-slate-800 placeholder-slate-400 transition focus:outline-none focus:ring-2',
            'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('phone'),
            'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('phone'),
        ]) />
    @error('phone')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="specialization" class="mb-1.5 block text-sm font-medium text-slate-700">التخصص <span class="text-slate-400">(اختياري)</span></label>
    <input id="specialization" type="text" name="specialization" value="{{ old('specialization', $teacher->specialization ?? '') }}"
        placeholder="مثال: الرياضيات"
        @class([
            'w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:outline-none focus:ring-2',
            'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('specialization'),
            'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('specialization'),
        ]) />
    @error('specialization')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="classroom_id" class="mb-1.5 block text-sm font-medium text-slate-700">الصف الدراسي <span class="text-red-500">*</span></label>
    <select id="classroom_id" name="classroom_id"
        @class([
            'w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-700 transition focus:outline-none focus:ring-2',
            'border-slate-300 focus:border-brand-500 focus:ring-brand-100' => ! $errors->has('classroom_id'),
            'border-red-400 bg-red-50/40 focus:border-red-500 focus:ring-red-100' => $errors->has('classroom_id'),
        ])>
        <option value="">اختر الصف الدراسي</option>
        @foreach ($classrooms as $classroom)
            <option value="{{ $classroom->id }}" @selected(old('classroom_id', $teacher->classroom_id ?? '') == $classroom->id)>{{ $classroom->name }}</option>
        @endforeach
    </select>
    @error('classroom_id')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
</div>
