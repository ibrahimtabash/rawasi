@props(['label', 'value', 'icon', 'hint' => null, 'href' => null, 'accent' => false])

<{{ $href ? 'a' : 'div' }} @if ($href) href="{{ $href }}" wire:navigate @endif
    {{ $attributes->class([
        'group relative flex flex-col justify-between rounded-xl border p-5 transition',
        'border-[#b9622c]/30 bg-[#b9622c]/[0.04] dark:border-[#b9622c]/40 dark:bg-[#b9622c]/10' => $accent,
        'border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900' => ! $accent,
        'hover:border-zinc-300 hover:shadow-sm dark:hover:border-zinc-600' => $href,
    ]) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $label }}</p>
        <span @class([
            'grid size-9 shrink-0 place-items-center rounded-lg',
            'bg-[#b9622c] text-white' => $accent,
            'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300' => ! $accent,
        ])>
            <flux:icon :name="$icon" variant="mini" class="size-5" />
        </span>
    </div>

    <div class="mt-4">
        <p class="text-3xl font-semibold tracking-tight text-zinc-900 tabular-nums dark:text-white">{{ $value }}</p>
        @if ($hint)
            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $hint }}</p>
        @endif
    </div>
</{{ $href ? 'a' : 'div' }}>
