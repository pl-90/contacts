<x-guest-layout>
    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-lg font-medium">Contatos</p>

                        <div class="flex items-center gap-4">
                            @if(auth()->check())
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-black hover:underline px-2 py-1">
                                        Logout
                                    </button>
                                </form>

                                <x-primary-button 
                                    onclick="window.location.href='{{ route('contacts.create') }}'">
                                    + Adicionar Contato
                                </x-primary-button>
                            @else
                                <a href="{{ route('login') }}" class="text-black hover:underline px-2 py-1">
                                    Login
                                </a>
                            @endif
                        </div>
                    </div>

                    @if(isset($contacts) && $contacts->count())
                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full table-auto">
                                <thead>
                                    <tr class="text-left bg-gray-100">
                                        <th class="px-4 py-2">Nome</th>
                                        <th class="px-4 py-2">Contato</th>
                                        <th class="px-4 py-2">Email</th>
                                        @if(auth()->check())
                                            <th class="px-4 py-2">Ações</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contacts as $c)
                                        <tr class="border-t">
                                            <td class="px-4 py-2">
                                                <a href="{{ route('contacts.show', $c->id) }}" class="text-blue-600 hover:underline">
                                                    {{ $c->name }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-2">
                                                <a href="{{ route('contacts.show', $c->id) }}" class="text-blue-600 hover:underline">
                                                    {{ $c->contact }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-2">
                                                <a href="{{ route('contacts.show', $c->id) }}" class="text-blue-600 hover:underline">
                                                    {{ $c->email }}
                                                </a>
                                            </td>

                                            @if(auth()->check())
                                                <td class="px-4 py-2 flex gap-2">
                                                    <a href="{{ route('contacts.edit', $c->id) }}">
                                                        <x-secondary-button>
                                                            Editar
                                                        </x-secondary-button>
                                                    </a>

                                                    @php
                                                        $canDelete = is_null($c->user_id) || $c->user_id === auth()->id();
                                                    @endphp

                                                    @if($canDelete)
                                                        <form action="{{ route('contacts.destroy', $c->id) }}" method="POST"
                                                              onsubmit="return confirm('Tem certeza que deseja deletar este contato?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <x-danger-button type="submit">
                                                                Deletar
                                                            </x-danger-button>
                                                        </form>
                                                    @endif
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="mt-4 text-sm text-gray-600">Nenhum contato público encontrado.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
