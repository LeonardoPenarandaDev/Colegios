@props(['group'])

<details class="group relative" data-menu>
    <summary class="flex cursor-pointer list-none items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 group-open:bg-slate-100 group-open:text-slate-900">
        {{ $group['label'] }}
        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06 0L10 10.94l3.71-3.73a.75.75 0 1 1 1.06 1.06l-4.24 4.25a.75.75 0 0 1-1.06 0L5.23 8.27a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/>
        </svg>
    </summary>
    <div class="absolute left-0 top-full z-20 mt-1.5 min-w-[15rem] rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
        @foreach ($group['items'] as $item)
            <x-menu-item :item="$item" />
        @endforeach
    </div>
</details>
