<x-layouts::app :title="t('404 - Page Not Found')">
    <x-prose>
        <p>{{ t('Sorry, the page you are looking for could not be found.') }}</p>
        <p><a href="{{ url('/') }}">{{ t('Return to Home') }}</a></p>
    </x-prose>
</x-layouts::app>
