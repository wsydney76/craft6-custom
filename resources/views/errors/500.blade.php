<x-layouts::app :title="t('500 - Server Error')">
    <x-prose>
        <p>{{ t('Sorry, an unexpected error occurred.') }}</p>
        <p>
            <a href="{{ url('/') }}">{{ t('Return to Home') }}</a>
        </p>
    </x-prose>
</x-layouts::app>
