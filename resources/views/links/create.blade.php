<x-layout.app>
    <div>
        <h1> Add link </h1>
    
        @if($message = session()->get('message'))
            <div>{{ $message }}</div>
        @endif
    
        <form action="{{ route('links.create') }}" method="POST">
            @csrf
            <div>
                <input type="text" name="name" placeholder="Name" value="<?=  old('name') ?>" />
                @error('name')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <div>
                <input type="text" name="link" placeholder="Link" value="<?=  old('link') ?>" />
                @error('link')
                    <div>{{ $message }}</div>
                @enderror
            </div>
    
            <button type="submit">Salvar</button>
        </form>
    </div>
</x-layout.app>
