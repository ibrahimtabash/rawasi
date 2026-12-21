@php $money = fn (float $v) => '$'.number_format($v, $v == (int) $v ? 0 : 2); @endphp

<x-layouts::app :title="__('admin.donations.title')">
    <div class="mx-auto max-w-7xl space-y-6">

        <x-admin.page-header :title="__('admin.donations.title')" :subtitle="__('admin.donations.subtitle')">
            <x-slot:actions>
                <flux:button size="sm" icon="arrow-down-tray" :href="route('admin.donations.export', request()->query())">
                    {{ __('admin.actions.export') }}
                </flux:button>
            </x-slot:actions>
        </x-admin.page-header>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-admin.stat-card accent icon="banknotes" :label="__('admin.donations.pledged')" :value="$money($pledgedAmount)" />
            <x-admin.stat-card icon="check-badge" :label="__('admin.donations.received')" :value="$money($receivedAmount)" />
            <x-admin.stat-card icon="users" :label="__('admin.dashboard.stats.total_pledges')" :value="number_format($total)" />
        </div>

        <nav class="flex flex-wrap gap-2">
            @php $current = request('status'); @endphp
            <a href="{{ route('admin.donations.index', request()->except(['status', 'page'])) }}" wire:navigate
               @class(['rounded-lg px-3 py-1.5 text-sm font-medium transition', 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' => ! $current, 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' => $current])>
                {{ __('admin.total') }} <span class="ms-1 tabular-nums opacity-70">{{ $total }}</span>
            </a>
            @foreach ($statuses as $s)
                <a href="{{ route('admin.donations.index', [...request()->except(['status', 'page']), 'status' => $s->value]) }}" wire:navigate
                   @class(['rounded-lg px-3 py-1.5 text-sm font-medium transition', 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' => $current === $s->value, 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' => $current !== $s->value])>
                    {{ $s->label() }} <span class="ms-1 tabular-nums opacity-70">{{ $counts[$s->value] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        <x-admin.panel :padded="false">
            <form method="GET" class="flex flex-col gap-3 border-b border-zinc-200 p-4 sm:flex-row sm:items-center dark:border-zinc-700">
                @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <div class="flex-1">
                    <flux:input name="q" :value="request('q')" icon="magnifying-glass" size="sm" :placeholder="__('admin.actions.search_placeholder')" />
                </div>
                <label class="flex items-center gap-2 whitespace-nowrap text-sm text-zinc-600 dark:text-zinc-400">
                    <input type="checkbox" name="filter" value="unread" @checked(request('filter') === 'unread') class="rounded border-zinc-300 text-[#b9622c] focus:ring-[#b9622c]">
                    {{ __('admin.actions.unread_only') }}
                </label>
                <div class="flex gap-2">
                    <flux:button type="submit" size="sm" variant="primary">{{ __('admin.actions.filter') }}</flux:button>
                    @if (request()->hasAny(['q', 'filter', 'status']))
                        <flux:button size="sm" variant="ghost" :href="route('admin.donations.index')">{{ __('admin.actions.reset') }}</flux:button>
                    @endif
                </div>
            </form>

            @if ($pledges->isEmpty())
                <div class="px-5 py-16 text-center">
                    <flux:icon.heart class="mx-auto size-10 text-zinc-300 dark:text-zinc-600" />
                    <p class="mt-3 text-sm text-zinc-500">{{ $total ? __('admin.donations.empty') : __('admin.dashboard.empty_pledges') }}</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-zinc-50 text-xs font-medium text-zinc-500 dark:bg-zinc-800/50 dark:text-zinc-400">
                            <tr>
                                <th class="px-5 py-3 text-start">{{ __('admin.fields.name') }}</th>
                                <th class="px-5 py-3 text-start">{{ __('admin.fields.amount') }}</th>
                                <th class="hidden px-5 py-3 text-start lg:table-cell">{{ __('admin.fields.message') }}</th>
                                <th class="px-5 py-3 text-start">{{ __('admin.fields.status') }}</th>
                                <th class="px-5 py-3 text-start">{{ __('admin.fields.date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach ($pledges as $p)
                                <tr onclick="window.location='{{ route('admin.donations.show', $p) }}'"
                                    @class(['cursor-pointer transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50', 'bg-[#b9622c]/[0.03]' => ! $p->read_at])>
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <span @class(['size-2 shrink-0 rounded-full', 'bg-[#b9622c]' => ! $p->read_at, 'bg-transparent' => $p->read_at])></span>
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.donations.show', $p) }}" @class(['block truncate text-zinc-900 dark:text-white', 'font-semibold' => ! $p->read_at, 'font-medium' => $p->read_at])>{{ $p->name }}</a>
                                                <p class="truncate text-xs text-zinc-500" dir="ltr">{{ $p->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 font-semibold tabular-nums text-zinc-900 dark:text-white">{{ $p->formattedAmount() }}</td>
                                    <td class="hidden max-w-sm px-5 py-3.5 text-zinc-500 lg:table-cell"><p class="line-clamp-1">{{ $p->message ?: '—' }}</p></td>
                                    <td class="px-5 py-3.5"><x-admin.status-badge :status="$p->status" /></td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-xs text-zinc-500" title="{{ $p->created_at->format('Y-m-d H:i') }}">{{ $p->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($pledges->hasPages())
                    <div class="border-t border-zinc-200 px-5 py-3 dark:border-zinc-700">{{ $pledges->links() }}</div>
                @endif
            @endif
        </x-admin.panel>
    </div>
</x-layouts::app>
