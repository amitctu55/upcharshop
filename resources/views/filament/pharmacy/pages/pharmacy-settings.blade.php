<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}
        <div>
            <x-filament::button type="submit" icon="heroicon-o-check">
                Save Website CMS &amp; Theme Settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
