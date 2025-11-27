<x-layout.app>
    <div>
        <h1> Profile </h1>
        @if ($message = session()->get('message'))
            <div>{{ $message }}</div>
        @endif

        <form action="{{ route('profile') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div>
                <img
                    src="/storage/{{ $user->photo }}"
                    alt="User's profile photo"
                />
                <input type="file" name="photo" />
            </div>
            <div>
                <input type="text" name="name" placeholder="Name" value="<?=  old('name', $user->name) ?>" />
                @error('name')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <div>
                <textarea name="description" placeholder="Bio"><?=  old('description', $user->description) ?></textarea>
                @error('description')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <div>
                <span>biolinks.com.br/</span>
                <input name="handler" placeholder="@seulink" value="{{ old('handler', $user->handler) }}" />
                @error('handler')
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