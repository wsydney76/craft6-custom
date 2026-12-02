<flux:dropdown x-data align="end" {{ $attributes }}>
    <flux:button variant="subtle" square class="group" :aria-label="t('Preferred color scheme')">
        <flux:icon.sun
            x-show="$flux.appearance === 'light'"
            variant="mini"
            class="text-zinc-500 dark:text-white"
        />
        <flux:icon.moon
            x-show="$flux.appearance === 'dark'"
            variant="mini"
            class="text-zinc-500 dark:text-white"
        />
        <flux:icon.moon x-show="$flux.appearance === 'system' && $flux.dark" variant="mini" />
        <flux:icon.sun x-show="$flux.appearance === 'system' && ! $flux.dark" variant="mini" />
    </flux:button>

    <flux:menu>
        <flux:menu.item icon="sun" x-on:click="$flux.appearance = 'light'">{{ t('Light') }}</flux:menu.item>
        <flux:menu.item icon="moon" x-on:click="$flux.appearance = 'dark'">{{ t('Dark') }}</flux:menu.item>
        <flux:menu.item icon="computer-desktop" x-on:click="$flux.appearance = 'system'">
            {{ t('System') }}
        </flux:menu.item>
    </flux:menu>
</flux:dropdown>
