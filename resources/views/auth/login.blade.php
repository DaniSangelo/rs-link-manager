<x-layout.app>
    <div>
        <h1> Login </h1>

        @if($message = session()->get('message'))
            <div>{{ $message }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div>
                <input type="email" name="email" placeholder="Email" value="<?=  old('email') ?>" />
                @error('email')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <div>
                <input type="password" name="password" placeholder="Senha">
                @error('password')
                    <div>{{ $message }}</div>
                @enderror
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</x-layout.app>
