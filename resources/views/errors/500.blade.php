<x-layouts::app :title="\CraftCms\Cms\t('500 - Server Error', category: 'site')">
    <x-prose>
        <p>{{ \CraftCms\Cms\t('Sorry, an unexpected error occurred.', category: 'site') }}</p>
        <p>
            <a href="{{ url('/') }}">{{ \CraftCms\Cms\t('Return to Home', category: 'site') }}</a>
        </p>
    </x-prose>
</x-layouts::app>
