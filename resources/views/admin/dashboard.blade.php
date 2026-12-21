@php
    $money = fn (float $v) => '$'.number_format($v, $v == (int) $v ? 0 : 2);
    $trend = $stats['messages_trend'];
@endphp

<x-layouts::app :title="__('admin.dashboard.title')">
    <div class="mx-auto max-w-7xl space-y-6">

        <x-admin.page-header
            :title="__('admin.dashboard.welcome', ['name' => auth()->user()->name])"
            :subtitle="__('admin.dashboard.subtitle')">
            <x-slot:actions>
                <span class="text-xs text-zinc-500 dark:text-zinc-400">
                    {{ __('admin.dashboard.updated_at', ['time' => now()->translatedFormat('j F Y، H:i')]) }}
                </span>
            </x-slot:actions>
        </x-admin.page-header>

        {{-- KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-admin.stat-card accent icon="envelope"
                :label="__('admin.dashboard.stats.unread_messages')"
                :value="number_format($stats['unread_messages'])"
                :hint="__('admin.dashboard.stats.of_total', ['total' => number_format($stats['total_messages'])])"
                :href="route('admin.messages.index', ['filter' => 'unread'])" />

            <x-admin.stat-card icon="chat-bubble-left-right"
                :label="__('admin.dashboard.stats.open_messages')"
                :value="number_format($stats['open_messages'])"
                :hint="__('admin.dashboard.stats.needs_reply')"
                :href="route('admin.messages.index', ['status' => 'new'])" />

            <x-admin.stat-card icon="calendar-days"
                :label="__('admin.dashboard.stats.messages_this_month')"
                :value="number_format($stats['messages_this_month'])"
                :hint="$trend === null
                    ? __('admin.dashboard.stats.new_this_month')
                    : ($trend >= 0 ? '+' : '').$trend.'% '.__('admin.dashboard.stats.vs_last_month')" />

            <x-admin.stat-card icon="banknotes"
                :label="__('admin.dashboard.stats.pledged_amount')"
                :value="$money($stats['pledged_amount'])"
                :hint="__('admin.dashboard.stats.received_amount').': '.$money($stats['received_amount']).' · '.__('admin.dashboard.stats.total_pledges').': '.$stats['total_pledges']"
                :href="route('admin.donations.index')" />
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            {{-- Activity chart --}}
            <x-admin.panel class="xl:col-span-2" :title="__('admin.dashboard.activity')" :subtitle="__('admin.dashboard.activity_hint')">
                <x-slot:action>
                    <div class="flex items-center gap-4 text-xs text-zinc-500 dark:text-zinc-400">
                        <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-[#b9622c]"></span>{{ __('admin.nav.messages') }}</span>
                        <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-[#5a9c42]"></span>{{ __('admin.nav.donations') }}</span>
                    </div>
                </x-slot:action>

                <div class="flex h-52 items-end gap-1.5 sm:gap-2" dir="ltr">
                    @foreach ($chart['days'] as $day)
                        @php $sum = $day['messages'] + $day['pledges']; @endphp
                        <div class="group relative flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <div class="pointer-events-none absolute bottom-full z-10 mb-1 hidden whitespace-nowrap rounded-md bg-zinc-900 px-2 py-1 text-[11px] text-white shadow group-hover:block dark:bg-zinc-700">
                                {{ $day['label'] }} — {{ $day['messages'] }} / {{ $day['pledges'] }}
                            </div>
                            <div class="flex w-full max-w-8 flex-col-reverse overflow-hidden rounded-t-[3px]"
                                 style="height: {{ $sum ? max(4, round($sum / $chart['max'] * 100)) : 0 }}%">
                                <div class="bg-[#b9622c]" style="flex: {{ $day['messages'] }}"></div>
                                <div class="bg-[#5a9c42]" style="flex: {{ $day['pledges'] }}"></div>
                            </div>
                            @if ($sum === 0)
                                <div class="h-px w-full max-w-8 bg-zinc-200 dark:bg-zinc-700"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex gap-1.5 sm:gap-2" dir="ltr">
                    @foreach ($chart['days'] as $i => $day)
                        <div class="flex-1 text-center text-[10px] text-zinc-400 tabular-nums">
                            {{ $i % 2 === 0 || $loop->last ? $day['label'] : '' }}
                        </div>
                    @endforeach
                </div>
            </x-admin.panel>

            {{-- By subject --}}
            <x-admin.panel :title="__('admin.dashboard.by_subject')">
                <ul class="space-y-4">
                    @foreach ($subjects as $subject)
                        <li>
                            <div class="mb-1.5 flex items-center justify-between text-sm">
                                <span class="text-zinc-700 dark:text-zinc-300">{{ $subject['label'] }}</span>
                                <span class="font-semibold tabular-nums text-zinc-900 dark:text-white">{{ $subject['value'] }}</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                                <div class="h-full rounded-full bg-[#343634] dark:bg-zinc-300" style="width: {{ round($subject['value'] / $subjectsMax * 100) }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-6 rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800/60">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('admin.dashboard.stats.partnership_requests') }}</p>
                    <p class="mt-1 text-2xl font-semibold tabular-nums text-zinc-900 dark:text-white">{{ $stats['partnership_requests'] }}</p>
                </div>
            </x-admin.panel>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            {{-- Latest messages --}}
            <x-admin.panel class="xl:col-span-2" :title="__('admin.dashboard.recent_messages')" :padded="false">
                <x-slot:action>
                    <flux:button size="sm" variant="ghost" :href="route('admin.messages.index')" wire:navigate>{{ __('admin.dashboard.view_all') }}</flux:button>
                </x-slot:action>

                @if ($recentMessages->isEmpty())
                    <p class="px-5 py-12 text-center text-sm text-zinc-500">{{ __('admin.dashboard.empty_messages') }}</p>
                @else
                    <ul class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($recentMessages as $m)
                            <li>
                                <a href="{{ route('admin.messages.show', $m) }}" wire:navigate class="flex items-start gap-4 px-5 py-4 transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                    <flux:avatar size="sm" :name="$m->name" />
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <p @class(['truncate text-sm text-zinc-900 dark:text-white', 'font-semibold' => ! $m->read_at, 'font-medium' => $m->read_at])>{{ $m->name }}</p>
                                            @unless ($m->read_at)<span class="size-2 shrink-0 rounded-full bg-[#b9622c]"></span>@endunless
                                            <span class="ms-auto shrink-0 text-xs text-zinc-400">{{ $m->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="mt-0.5 text-xs text-zinc-500">{{ $m->subject->label() }}</p>
                                        <p class="mt-1 line-clamp-1 text-sm text-zinc-600 dark:text-zinc-400">{{ $m->message }}</p>
                                    </div>
                                    <x-admin.status-badge :status="$m->status" class="mt-0.5 hidden sm:inline-flex" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.panel>

            {{-- Latest pledges --}}
            <x-admin.panel :title="__('admin.dashboard.recent_pledges')" :padded="false">
                <x-slot:action>
                    <flux:button size="sm" variant="ghost" :href="route('admin.donations.index')" wire:navigate>{{ __('admin.dashboard.view_all') }}</flux:button>
                </x-slot:action>

                @if ($recentPledges->isEmpty())
                    <p class="px-5 py-12 text-center text-sm text-zinc-500">{{ __('admin.dashboard.empty_pledges') }}</p>
                @else
                    <ul class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($recentPledges as $p)
                            <li>
                                <a href="{{ route('admin.donations.show', $p) }}" wire:navigate class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                    <div class="min-w-0 flex-1">
                                        <p @class(['truncate text-sm text-zinc-900 dark:text-white', 'font-semibold' => ! $p->read_at])>{{ $p->name }}</p>
                                        <p class="text-xs text-zinc-400">{{ $p->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="text-end">
                                        <p class="text-sm font-semibold tabular-nums text-zinc-900 dark:text-white">{{ $p->formattedAmount() }}</p>
                                        <x-admin.status-badge :status="$p->status" class="mt-1" />
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.panel>
        </div>
    </div>
</x-layouts::app>
