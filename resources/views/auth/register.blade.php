<x-layout.app>
    <div>
        <h1> Register </h1>
        @if($message = session()->get('message'))
            <div>{{ $message }}</div>
        @endif
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div>
                <input type="name" name="name" placeholder="Name" value="<?=  old('name') ?>" />
                @error('name')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <div>
                <input type="email" name="email" placeholder="email" value="<?=  old('email') ?>" />
                @error('email')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <div>
                <input type="email" name="email_confirmation" placeholder="Confirmar Email" />
            </div>
            <div>
                <input type="password" name="password" placeholder="Senha">
                @error('password')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <button type="submit">Cadastrar</button>
        </form>
    </div>
</x-layout.app>
