@props(['title' => null, 'subtitle' => null, 'padded' => true])

<section {{ $attributes->class('rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900') }}>
    @if ($title || isset($action))
        <header class="flex items-center justify-between gap-4 border-b border-zinc-200 px-5 py-4 dark:border-zinc-700">
            <div>
                <h2 class="text-sm font-semibold text-zinc-900 dark:text-white">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($action)
                <div class="shrink-0">{{ $action }}</div>
            @endisset
        </header>
    @endif

    <div @class(['p-5' => $padded])>
        {{ $slot }}
    </div>
</section>
