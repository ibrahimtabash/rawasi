<x-layouts::app :title="__('admin.messages.title')">
    <div class="mx-auto max-w-7xl space-y-6">

        <x-admin.page-header :title="__('admin.messages.title')" :subtitle="__('admin.messages.subtitle')">
            <x-slot:actions>
                <flux:button size="sm" icon="arrow-down-tray" :href="route('admin.messages.export', request()->query())">
                    {{ __('admin.actions.export') }}
                </flux:button>
            </x-slot:actions>
        </x-admin.page-header>

        {{-- Status tabs --}}
        <nav class="flex flex-wrap gap-2">
            @php $current = request('status'); @endphp
            <a href="{{ route('admin.messages.index', request()->except(['status', 'page'])) }}" wire:navigate
               @class(['rounded-lg px-3 py-1.5 text-sm font-medium transition', 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' => ! $current, 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' => $current])>
                {{ __('admin.total') }} <span class="ms-1 tabular-nums opacity-70">{{ $total }}</span>
            </a>
            @foreach ($statuses as $s)
                <a href="{{ route('admin.messages.index', [...request()->except(['status', 'page']), 'status' => $s->value]) }}" wire:navigate
                   @class(['rounded-lg px-3 py-1.5 text-sm font-medium transition', 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' => $current === $s->value, 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' => $current !== $s->value])>
                    {{ $s->label() }} <span class="ms-1 tabular-nums opacity-70">{{ $counts[$s->value] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        <x-admin.panel :padded="false">
            {{-- Filters --}}
            <form method="GET" class="flex flex-col gap-3 border-b border-zinc-200 p-4 sm:flex-row sm:items-center dark:border-zinc-700">
                @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <div class="flex-1">
                    <flux:input name="q" :value="request('q')" icon="magnifying-glass" size="sm" :placeholder="__('admin.actions.search_placeholder')" />
                </div>
                <flux:select name="subject" size="sm" class="sm:max-w-52">
                    <flux:select.option value="">{{ __('admin.actions.all_subjects') }}</flux:select.option>
                    @foreach ($subjects as $sub)
                        <flux:select.option :value="$sub->value" :selected="request('subject') === $sub->value">{{ $sub->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
                <label class="flex items-center gap-2 whitespace-nowrap text-sm text-zinc-600 dark:text-zinc-400">
                    <input type="checkbox" name="filter" value="unread" @checked(request('filter') === 'unread') class="rounded border-zinc-300 text-[#b9622c] focus:ring-[#b9622c]">
                    {{ __('admin.actions.unread_only') }}
                </label>
                <div class="flex gap-2">
                    <flux:button type="submit" size="sm" variant="primary">{{ __('admin.actions.filter') }}</flux:button>
                    @if (request()->hasAny(['q', 'subject', 'filter', 'status']))
                        <flux:button size="sm" variant="ghost" :href="route('admin.messages.index')">{{ __('admin.actions.reset') }}</flux:button>
                    @endif
                </div>
            </form>

            @if ($messages->isEmpty())
                <div class="px-5 py-16 text-center">
                    <flux:icon.inbox class="mx-auto size-10 text-zinc-300 dark:text-zinc-600" />
                    <p class="mt-3 text-sm text-zinc-500">{{ $total ? __('admin.messages.empty') : __('admin.dashboard.empty_messages') }}</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-zinc-50 text-xs font-medium text-zinc-500 dark:bg-zinc-800/50 dark:text-zinc-400">
                            <tr>
                                <th class="px-5 py-3 text-start">{{ __('admin.fields.sender') }}</th>
                                <th class="px-5 py-3 text-start">{{ __('admin.fields.subject') }}</th>
                                <th class="hidden px-5 py-3 text-start lg:table-cell">{{ __('admin.fields.message') }}</th>
                                <th class="px-5 py-3 text-start">{{ __('admin.fields.status') }}</th>
                                <th class="px-5 py-3 text-start">{{ __('admin.fields.date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach ($messages as $m)
                                <tr onclick="window.location='{{ route('admin.messages.show', $m) }}'"
                                    @class(['cursor-pointer transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50', 'bg-[#b9622c]/[0.03]' => ! $m->read_at])>
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <span @class(['size-2 shrink-0 rounded-full', 'bg-[#b9622c]' => ! $m->read_at, 'bg-transparent' => $m->read_at])></span>
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.messages.show', $m) }}" @class(['block truncate text-zinc-900 dark:text-white', 'font-semibold' => ! $m->read_at, 'font-medium' => $m->read_at])>{{ $m->name }}</a>
                                                <p class="truncate text-xs text-zinc-500" dir="ltr">{{ $m->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-zinc-600 dark:text-zinc-300">{{ $m->subject->label() }}</td>
                                    <td class="hidden max-w-sm px-5 py-3.5 text-zinc-500 lg:table-cell"><p class="line-clamp-1">{{ $m->message }}</p></td>
                                    <td class="px-5 py-3.5"><x-admin.status-badge :status="$m->status" /></td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-xs text-zinc-500" title="{{ $m->created_at->format('Y-m-d H:i') }}">{{ $m->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($messages->hasPages())
                    <div class="border-t border-zinc-200 px-5 py-3 dark:border-zinc-700">{{ $messages->links() }}</div>
                @endif
            @endif
        </x-admin.panel>
    </div>
</x-layouts::app>
