<x-layout.app>
    <x-container>
        <x-card title="Add link">
            <x-form :route="route('links.create')" post id="form">
                <x-input name="name" placeholder="Name" value="{{ old('name') }}" />
                <x-input name="link" placeholder="Link" value="{{ old('link') }}" />
            </x-form>
            <x-slot:actions>
                <x-a :href="route('dashboard')">
                    Cancel
                </x-a>
                <x-button form="form" type="submit">
                    Salvar
                </x-button>
            </x-slot:actions>
        </x-card>
    </x-container>
</x-layout.app>
