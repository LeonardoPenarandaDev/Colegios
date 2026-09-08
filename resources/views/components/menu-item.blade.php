@props(['item'])

@if (empty($item['permiso']) || auth()->user()?->puedeAcceder($item['permiso']))
    @if (!empty($item['children']))
        <details class="group/item relative" data-submenu>
            <summary class="flex cursor-pointer list-none items-center justify-between gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-700">
                {{ $item['label'] }}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 0-1.06L11.94 10 7.21 5.29a.75.75 0 1 1 1.06-1.06l5.25 5.25a.75.75 0 0 1 0 1.06l-5.25 5.25a.75.75 0 0 1-1.06 0Z" clip-rule="evenodd"/>
                </svg>
            </summary>
            <div class="absolute left-full top-0 z-20 ml-1 min-w-[14rem] rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
                @foreach ($item['children'] as $child)
                    <x-menu-item :item="$child" />
                @endforeach
            </div>
        </details>
    @else
        <a href="{{ $item['href'] ?? route('coming-soon', ['titulo' => $item['label']]) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-indigo-50 hover:text-indigo-700">
            {{ $item['label'] }}
        </a>
    @endif
@endif
