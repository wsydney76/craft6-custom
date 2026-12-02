<?php

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public function render(): View
    {
        return $this->view()
            ->title($this->translate('Notifications'))
            ->with(
                't',
                fn (string $message, array $params = []): string => $this->translate(
                    $message,
                    $params,
                ),
            );
    }

    #[Url(keep: true)]
    #[Validate('in:all,unread,read')]
    public string $show = 'unread';

    #[Computed]
    public function notifications(): LengthAwarePaginator
    {
        $this->validate();

        return auth()
            ->user()
            ->notifications()
            ->where('type', 'contact-notification')
            ->when($this->show === 'unread', fn ($q) => $q->unread())
            ->when($this->show === 'read', fn ($q) => $q->read())
            ->latest()
            ->paginate(12);
    }

    public function markAsRead(DatabaseNotification $notification): void
    {
        $this->guard($notification);
        $notification->markAsRead();
    }

    public function markAsUnRead(DatabaseNotification $notification): void
    {
        $this->guard($notification);
        $notification->markAsUnRead();
    }

    public function delete(DatabaseNotification $notification): void
    {
        $this->guard($notification);
        $notification->delete();
    }

    private function guard(DatabaseNotification $notification): void
    {
        abort_unless(auth()->user()->id === $notification->notifiable_id, 403);
    }

    public function updatedShow(): void
    {
        $this->resetPage();
    }

    private function translate(string $message, array $params = []): string
    {
        return CraftCms\Cms\t($message, $params, 'site');
    }
};
?>

<div class="space-y-4">
    <flux:radio.group
        wire:model.live="show"
        label="{{ $t('Select notifications') }}"
        variant="segmented"
    >
        <flux:radio icon="inbox" value="all" label="{{ $t('All') }}" />
        <flux:radio icon="envelope" value="unread" label="{{ $t('Unread') }}" />
        <flux:radio icon="envelope-open" value="read" label="{{ $t('Read') }}" />
    </flux:radio.group>

    @forelse ($this->notifications as $notification)
        <flux:card
            wire:key="notification-{{ $notification->id }}"
            class="flex justify-between gap-4"
        >
            <div>
                {{ $t('Date:') }} {{ $notification->created_at->isoFormat('lll') }}
                <br />
                {{ $t('Name:') }} {{ $notification->data['name'] }}
                <br />
                {{ $t('Email:') }} {{ $notification->data['email'] }}
                <br />
                <br />
                <x-nl2br :text="$notification->data['message']" />
            </div>

            <div class="flex flex-col gap-2">
                @if ($notification->read())
                    <flux:button
                        wire:click="markAsUnRead('{{ $notification->id }}')"
                        variant="outline"
                        color="blue"
                        icon="envelope"
                        size="xs"
                    >
                        {{ $t('Mark as unread') }}
                    </flux:button>
                @else
                    <flux:button
                        wire:click="markAsRead('{{ $notification->id }}')"
                        variant="outline"
                        color="green"
                        icon="envelope-open"
                        size="xs"
                    >
                        {{ $t('Mark as read') }}
                    </flux:button>
                @endif

                <flux:button
                    wire:click="delete('{{ $notification->id }}')"
                    variant="outline"
                    color="red"
                    icon="trash"
                    size="xs"
                    wire:confirm="{{ $t('Are you sure you want to delete this notification?') }}"
                >
                    {{ $t('Delete') }}
                </flux:button>
            </div>
        </flux:card>
    @empty
        <p>{{ $t('No notifications found.') }}</p>
    @endforelse

    {{ $this->notifications->links() }}
</div>
