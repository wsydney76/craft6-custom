@props([
    'articleOfTheDay',
])

<x-articles.featured {{ $attributes }} :heading="t('Article of the Day')" :article="$articleOfTheDay" />
