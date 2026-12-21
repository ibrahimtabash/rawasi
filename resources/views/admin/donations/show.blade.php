<x-layouts::app :title="__('admin.donations.show_title', ['name' => $pledge->name])">
    <div class="mx-auto max-w-6xl space-y-6">

        <div class="flex items-center justify-between gap-2">
            <flux:button size="sm" variant="ghost" icon="arrow-left" class="rtl:[&_svg]:rotate-180" :href="route('admin.donations.index')" wire:navigate>
                {{ __('admin.actions.back') }}
            </flux:button>
            <div class="flex gap-1">
                <flux:button size="sm" variant="ghost" :disabled="! $previous" :href="$previous ? route('admin.donations.show', $previous) : null" wire:navigate>{{ __('admin.actions.previous') }}</flux:button>
                <flux:button size="sm" variant="ghost" :disabled="! $next" :href="$next ? route('admin.donations.show', $next) : null" wire:navigate>{{ __('admin.actions.next') }}</flux:button>
            </div>
        </div>

        <x-admin.page-header :title="__('admin.donations.show_title', ['name' => $pledge->name])" :subtitle="$pledge->created_at->translatedFormat('j F Y، H:i')">
            <x-slot:actions>
                <x-admin.status-badge :status="$pledge->status" class="text-sm" />
            </x-slot:actions>
        </x-admin.page-header>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-xl border border-[#b9622c]/30 bg-[#b9622c]/[0.04] p-6 dark:border-[#b9622c]/40 dark:bg-[#b9622c]/10">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.fields.amount') }}</p>
                    <p class="mt-1 text-4xl font-semibold tracking-tight tabular-nums text-zinc-900 dark:text-white">{{ $pledge->formattedAmount() }}
                        <span class="text-base font-medium text-zinc-500">{{ $pledge->currency }}</span></p>
                </div>

                <x-admin.panel :title="__('admin.fields.message')">
                    @if ($pledge->message)
                        <div class="whitespace-pre-line text-[15px] leading-7 text-zinc-800 dark:text-zinc-200" dir="auto">{{ $pledge->message }}</div>
                    @else
                        <p class="text-sm text-zinc-400">—</p>
                    @endif
                </x-admin.panel>

                <x-admin.panel :title="__('admin.fields.notes')" :subtitle="__('admin.fields.notes_hint')">
                    <form method="POST" action="{{ route('admin.donations.update', $pledge) }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <flux:textarea name="notes" rows="4">{{ old('notes', $pledge->notes) }}</flux:textarea>
                        <div class="flex justify-end">
                            <flux:button type="submit" size="sm" variant="primary">{{ __('admin.actions.save_notes') }}</flux:button>
                        </div>
                    </form>
                </x-admin.panel>
            </div>

            <div class="space-y-6">
                <x-admin.panel :title="__('admin.fields.sender')">
                    <div class="flex items-center gap-3">
                        <flux:avatar :name="$pledge->name" />
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-zinc-900 dark:text-white">{{ $pledge->name }}</p>
                            <p class="truncate text-xs text-zinc-500" dir="ltr">{{ $pledge->email }}</p>
                        </div>
                    </div>
                    <flux:button size="sm" icon="envelope" class="mt-5 w-full" :href="'mailto:'.$pledge->email.'?subject='.rawurlencode('Rawasi')">{{ __('admin.actions.reply_email') }}</flux:button>
                </x-admin.panel>

                <x-admin.panel :title="__('admin.actions.change_status')">
                    <form method="POST" action="{{ route('admin.donations.update', $pledge) }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <flux:select name="status">
                            @foreach ($statuses as $s)
                                <flux:select.option :value="$s->value" :selected="$pledge->status === $s">{{ $s->label() }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <flux:button type="submit" size="sm" variant="primary" class="w-full">{{ __('admin.actions.save') }}</flux:button>
                    </form>
                </x-admin.panel>

                <x-admin.panel :title="__('admin.fields.details')">
                    <dl class="space-y-2 text-xs">
                        <div class="flex justify-between gap-4"><dt class="text-zinc-500">{{ __('admin.fields.received_at') }}</dt><dd class="text-zinc-800 dark:text-zinc-200" dir="ltr">{{ $pledge->created_at->format('Y-m-d H:i') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-zinc-500">{{ __('admin.fields.locale') }}</dt><dd class="text-zinc-800 dark:text-zinc-200">{{ strtoupper($pledge->locale ?? '—') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-zinc-500">{{ __('admin.fields.ip') }}</dt><dd class="text-zinc-800 dark:text-zinc-200" dir="ltr">{{ $pledge->ip_address ?? '—' }}</dd></div>
                    </dl>
                    <form method="POST" action="{{ route('admin.donations.destroy', $pledge) }}" class="mt-5 border-t border-zinc-200 pt-4 dark:border-zinc-700" onsubmit="return confirm(@js(__('admin.donations.delete_confirm')))">
                        @csrf @method('DELETE')
                        <flux:button type="submit" size="sm" variant="danger" icon="trash" class="w-full">{{ __('admin.actions.delete') }}</flux:button>
                    </form>
                </x-admin.panel>
            </div>
        </div>
    </div>
</x-layouts::app>
