@php
    use Illuminate\Pagination\Paginator;
    use function CraftCms\Cms\t;
    /** @var Paginator $paginator */
@endphp

@if ($paginator->hasPages())
    <div class="flex justify-between">
        <div>
            @if (! $paginator->onFirstPage())
                <flux:button
                    variant="filled"
                    wire:click="previousPage()"
                    :loading="false"
                    icon="chevron-double-left"
                >
                    {{ t('Previous', category: 'site') }}
                </flux:button>
            @else
                <flux:button variant="filled" icon="chevron-double-left" disabled>
                    {{ t('Previous', category: 'site') }}
                </flux:button>
            @endif
        </div>
        <div>
            @if (! $paginator->onLastPage())
                <flux:button
                    variant="filled"
                    wire:click="nextPage()"
                    :loading="false"
                    icon:trailing="chevron-double-right"
                >
                    {{ t('Next', category: 'site') }}
                </flux:button>
            @else
                <flux:button variant="filled" icon:trailing="chevron-double-right" disabled>
                    {{ t('Next', category: 'site') }}
                </flux:button>
            @endif
        </div>
    </div>
@endif
