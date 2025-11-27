<x-layout.app>
    <x-container>
        <div class="absolute top-10 left-10 flex flex-col gap-2">
            <x-button :href="route('profile')" ghost>
                Update profile
            </x-button>
            <x-button :href="route('links.create')" ghost>
                Add link
            </x-button>
            <x-button :href="route('logout')" outline>
                <x-icons.logout class="w-4 h-4"/>
            </x-button>
        </div>

        <div class="text-center space-y-2 w-2/3">
            <x-img
                src="/storage/{{ $user->photo }}"
                alt="User's profile photo"
            />
            <div class="text-2xl font-bold tracking-wide"> {{ $user->name }} </div>
            <div class="text-sm opacity-80 mb-6"> {{ $user->description }} </div>

            <ul class="space-y-2 text-center">
                @foreach ($links as $link)
                    <li class="flex items-center justify-center gap-2">
                        @unless ($loop->last)
                            <x-form :route="route('links.down', $link)" patch>
                                <x-button ghost>
                                    <x-icons.chevron-down class="w-4 h-4"/>
                                </x-button>
                            </x-form>
                        @else
                            <x-button ghost disabled>
                                <x-icons.chevron-down class="w-4 h-4"/>
                            </x-button>
                        @endunless

                        @unless ($loop->first)
                            <x-form :route="route('links.up', $link)" patch>
                                <x-button ghost>
                                    <x-icons.chevron-up class="w-4 h-4"/>
                                </x-button>
                            </x-form>
                        @else
                            <x-button ghost disabled>
                                <x-icons.chevron-up class="w-4 h-4"/>
                            </x-button>
                        @endunless
                        {{-- 
                            Send model instead of id. In the route, I expect receive a model instead of if.
                            Then, if the sufix (edit) changing, the route still working.
                            Route::get('/links/{link}/edit', [LinkController::class, 'edit'])->name('links.edit');
                        --}}
                        <x-button href="{{ route('links.edit', $link) }}" block outline info>
                            {{ $link->name }}
                        </x-button>
                        <x-form :route="route('links.destroy', $link)" delete onsubmit="return confirm('Tem certeza que deseja remover esse link?')">
                            <x-button ghost> <x-icons.trash class="w-4 h-4"/> </x-button>
                        </x-form>
                    </li>
                @endforeach
            </ul>

        </div>
    </x-container>
</x-layout.app>