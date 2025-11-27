<x-layout.app>
    <div>
        @csrf
        <h1>Dashboard</h1>
        <h2> User {{ auth()->user()->name }} :: {{ auth()->id() }}</h2>

        <a
            href="{{ route('profile') }}"
        >
            Atualizar perfil
        </a>


        @if ($message = session()->get('message'))
            <div>{{ $message }}</div>
        @endif

        <a
            href="{{ route('links.create') }}"
        >
            Adicionar Link
        </a>

        <ul>
            @foreach ($links as $link)
                <li style="display:flex; margin: 5">

                    @unless ($loop->last)
                        <form action="{{ route('links.down', $link) }}" method="POST">
                            @csrf
                            @method('patch')
                            <button> 🔽 </button>
                        </form>
                    @endunless
                    @unless ($loop->first)
                        <form action="{{ route('links.up', $link) }}" method="POST">
                            @csrf
                            @method('patch')
                            <button> 🔼</button>
                        </form>
                    @endunless
                    {{-- 
                        Send model instead of id. In the route, I expect receive a model instead of if.
                        Then, if the sufix (edit) changing, the route still working.
                        Route::get('/links/{link}/edit', [LinkController::class, 'edit'])->name('links.edit');
                    --}}
                    <a href="{{ route('links.edit', $link) }}">
                        {{ $link->name }}
                    </a>
                    <form action="{{ route('links.destroy', $link) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja remover esse link?')">
                        @csrf
                        @method('delete')
                        <button> Deletar </button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</x-layout.app>