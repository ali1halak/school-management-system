<!DOCTYPE html>
<html dir="rtl" lang="ar">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

       
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 antialiased">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-slate-50">

            
            <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
                class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" style="display: none;"></div>

           
            <aside x-show="sidebarOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="fixed inset-y-0 right-0 z-50 w-64 shadow-xl lg:hidden" style="display: none;">
                @include('layouts.navigation')
            </aside>

            <div class="flex min-h-screen">
               
                <aside class="hidden w-64 shrink-0 lg:block">
                    @include('layouts.navigation')
                </aside>

                
                <div class="flex min-w-0 flex-1 flex-col">
                  
                    <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-5">
                        <div class="flex items-center gap-3">
                            <button @click="sidebarOpen = true" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </button>
                            @isset($header)
                                {{ $header }}
                            @endisset
                        </div>

                        <div class="flex items-center gap-2">
                           
                          

                           
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = ! open" class="flex items-center gap-2 rounded-lg p-1 pe-2 transition hover:bg-slate-100">
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                                    <span class="hidden text-right leading-tight md:block">
                                        <span class="block text-sm font-bold text-slate-800">{{ Auth::user()->name }}</span>
                                        <span class="block text-xs text-slate-500">{{ Auth::user()->email }}</span>
                                    </span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 text-slate-400"><path d="m6 9 6 6 6-6"/></svg>
                                </button>

                                <div x-show="open" @click.outside="open = false"
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 -translate-y-1"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="absolute left-0 top-14 z-30 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1.5 shadow-lg"
                                    style="display: none;">
                                    <div class="border-b border-slate-100 px-4 py-2.5">
                                        <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                                    </div>
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 text-slate-400"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
                                        الملف الشخصي
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-2.5 px-4 py-2.5 text-right text-sm text-red-600 hover:bg-red-50">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                                            تسجيل الخروج
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </header>

                    
                    <main class="flex-1 p-6">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
       
        <div x-data="{ open: false, action: '', name: '' }"
            @confirm-delete.window="open = true; action = $event.detail.action; name = $event.detail.name"
            x-show="open"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            style="display: none;">
            <div @click="open = false" class="absolute inset-0 bg-slate-900/50"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start gap-4">
                    <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></svg>
                    </span>
                    <div class="flex-1">
                        <h4 class="text-lg font-extrabold text-slate-900">تأكيد الحذف</h4>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">هل أنت متأكد من حذف "<span class="font-semibold text-slate-700" x-text="name"></span>"؟ لا يمكن التراجع عن هذا الإجراء.</p>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button @click="open = false" type="button" class="rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">إلغاء</button>
                    <form :action="action" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-md bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700">نعم، احذف</button>
                    </form>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="-translate-y-4 opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed top-6 right-6 z-50" style="display: none;">
                <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-white px-4 py-3 shadow-lg">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="h-4 w-4"><path d="m5 13 4 4L19 7"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-800">تمّ بنجاح</p>
                        <p class="text-xs text-slate-500">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="ms-2 rounded-md p-1 text-slate-400 hover:bg-slate-100">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
            </div>
        @endif
    </body>
</html>
