@props([
    'entry',
])

@php
    /**@var\CraftCms\Cms\Entry\Elements\Entry*/ $entry;
@endphp

<flux:card size="sm">
    {{
        t(
            'Created by {author}, {date}.',
            [
                'author' => $entry->author->fullName,
                'date' => $entry->postDate?->diffForHumans(),
            ],
        )
    }}
</flux:card>
