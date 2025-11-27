<x-layout.app>
    <div>
        <h1>Editar Link :: {{ $link->id }}</h1>
        @if($message = session()->get('message'))
            <div>{{ $message }}</div>
        @endif

        <form action="{{ route('links.edit', $link) }}" method="POST">
            @csrf
            @method('put')
            <div>
                <input type="text" name="name" placeholder="Name" value="<?=  old('name', $link->name) ?>" />
                @error('name')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <div>
                <input type="text" name="link" placeholder="Link" value="<?=  old('link', $link->link) ?>" />
                @error('link')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <a
                href="{{ route('dashboard') }}"
            >
                Cancelar
            </a>
            <button type="submit">Salvar</button>
        </form>
    </div>
</x-layout.app>