<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalhes do Contato</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Nome</label>
                        <p class="mt-1 block w-full border-gray-300 rounded-md bg-gray-100 px-3 py-2">
                            {{ $contact->name }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Contato</label>
                        <p class="mt-1 block w-full border-gray-300 rounded-md bg-gray-100 px-3 py-2">
                            {{ $contact->contact }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <p class="mt-1 block w-full border-gray-300 rounded-md bg-gray-100 px-3 py-2">
                            {{ $contact->email }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 mt-4">
                        <a href="{{ route('contacts.index') }}">
                            <x-secondary-button>
                                Voltar
                            </x-secondary-button>
                        </a>

                        <a href="{{ route('contacts.edit', $contact->id) }}">
                            <x-secondary-button class="bg-yellow-200 text-yellow-800 hover:bg-yellow-300">
                                Editar
                            </x-secondary-button>
                        </a>

                        @php
                            $canDelete = is_null($contact->user_id) || (auth()->check() && $contact->user_id === auth()->id());
                        @endphp

                        @if($canDelete)
                            <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" 
                                  onsubmit="return confirm('Tem certeza que deseja deletar este contato?');">
                                @csrf
                                @method('DELETE')
                                <x-danger-button type="submit">
                                    Deletar
                                </x-danger-button>
                            </form>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
