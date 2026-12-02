<x-layouts::app :title="t('403 - Not Authorized')">
    <x-prose>
        <p>{{ t('Sorry, you are not allowed to perform this action.') }}</p>
        <p><a href="{{ url('/') }}">{{ t('Return to Home') }}</a></p>
    </x-prose>
</x-layouts::app>
