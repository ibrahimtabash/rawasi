<x-layouts::app :title="__('admin.messages.show_title', ['name' => $message->name])">
    <div class="mx-auto max-w-6xl space-y-6">

        <div class="flex items-center justify-between gap-2">
            <flux:button size="sm" variant="ghost" icon="arrow-left" class="rtl:[&_svg]:rotate-180" :href="route('admin.messages.index')" wire:navigate>
                {{ __('admin.actions.back') }}
            </flux:button>
            <div class="flex gap-1">
                <flux:button size="sm" variant="ghost" :disabled="! $previous" :href="$previous ? route('admin.messages.show', $previous) : null" wire:navigate>{{ __('admin.actions.previous') }}</flux:button>
                <flux:button size="sm" variant="ghost" :disabled="! $next" :href="$next ? route('admin.messages.show', $next) : null" wire:navigate>{{ __('admin.actions.next') }}</flux:button>
            </div>
        </div>

        <x-admin.page-header :title="__('admin.messages.show_title', ['name' => $message->name])" :subtitle="$message->subject->label().' · '.$message->created_at->translatedFormat('j F Y، H:i')">
            <x-slot:actions>
                <x-admin.status-badge :status="$message->status" class="text-sm" />
            </x-slot:actions>
        </x-admin.page-header>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <x-admin.panel :title="__('admin.fields.message')">
                    <div class="whitespace-pre-line text-[15px] leading-7 text-zinc-800 dark:text-zinc-200" dir="auto">{{ $message->message }}</div>
                </x-admin.panel>

                <x-admin.panel :title="__('admin.fields.notes')" :subtitle="__('admin.fields.notes_hint')">
                    <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <flux:textarea name="notes" rows="4">{{ old('notes', $message->notes) }}</flux:textarea>
                        <div class="flex justify-end">
                            <flux:button type="submit" size="sm" variant="primary">{{ __('admin.actions.save_notes') }}</flux:button>
                        </div>
                    </form>
                </x-admin.panel>
            </div>

            <div class="space-y-6">
                <x-admin.panel :title="__('admin.fields.sender')">
                    <div class="flex items-center gap-3">
                        <flux:avatar :name="$message->name" />
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-zinc-900 dark:text-white">{{ $message->name }}</p>
                            <p class="truncate text-xs text-zinc-500">{{ $message->subject->label() }}</p>
                        </div>
                    </div>
                    <dl class="mt-5 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-zinc-500">{{ __('admin.fields.email') }}</dt>
                            <dd class="mt-0.5 break-all font-medium text-zinc-900 dark:text-white" dir="ltr">{{ $message->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500">{{ __('admin.fields.phone') }}</dt>
                            <dd class="mt-0.5 font-medium text-zinc-900 dark:text-white" dir="ltr">{{ $message->phone }}</dd>
                        </div>
                    </dl>
                    <div class="mt-5 grid gap-2">
                        <flux:button size="sm" icon="envelope" :href="'mailto:'.$message->email.'?subject='.rawurlencode('Rawasi — '.$message->subject->label())">{{ __('admin.actions.reply_email') }}</flux:button>
                        <div class="grid grid-cols-2 gap-2">
                            <flux:button size="sm" icon="phone" :href="'tel:'.$message->phone">{{ __('admin.actions.call') }}</flux:button>
                            <flux:button size="sm" icon="chat-bubble-oval-left" :href="$message->whatsappUrl()" target="_blank">{{ __('admin.actions.whatsapp') }}</flux:button>
                        </div>
                    </div>
                </x-admin.panel>

                <x-admin.panel :title="__('admin.actions.change_status')">
                    <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <flux:select name="status">
                            @foreach ($statuses as $s)
                                <flux:select.option :value="$s->value" :selected="$message->status === $s">{{ $s->label() }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <flux:button type="submit" size="sm" variant="primary" class="w-full">{{ __('admin.actions.save') }}</flux:button>
                    </form>
                </x-admin.panel>

                <x-admin.panel :title="__('admin.fields.details')">
                    <dl class="space-y-2 text-xs">
                        <div class="flex justify-between gap-4"><dt class="text-zinc-500">{{ __('admin.fields.received_at') }}</dt><dd class="text-zinc-800 dark:text-zinc-200" dir="ltr">{{ $message->created_at->format('Y-m-d H:i') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-zinc-500">{{ __('admin.fields.locale') }}</dt><dd class="text-zinc-800 dark:text-zinc-200">{{ strtoupper($message->locale ?? '—') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-zinc-500">{{ __('admin.fields.ip') }}</dt><dd class="text-zinc-800 dark:text-zinc-200" dir="ltr">{{ $message->ip_address ?? '—' }}</dd></div>
                    </dl>
                    <div class="mt-5 flex flex-col gap-2 border-t border-zinc-200 pt-4 dark:border-zinc-700">
                        <form method="POST" action="{{ route('admin.messages.unread', $message) }}">
                            @csrf
                            <flux:button type="submit" size="sm" variant="ghost" icon="envelope" class="w-full">{{ __('admin.messages.mark_unread') }}</flux:button>
                        </form>
                        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm(@js(__('admin.messages.delete_confirm')))">
                            @csrf @method('DELETE')
                            <flux:button type="submit" size="sm" variant="danger" icon="trash" class="w-full">{{ __('admin.actions.delete') }}</flux:button>
                        </form>
                    </div>
                </x-admin.panel>
            </div>
        </div>
    </div>
</x-layouts::app>
