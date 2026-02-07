<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Contato</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('contacts.update', $contact->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Nome</label>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name', $contact->name) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                                required
                            >
                            @error('name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Contato</label>
                            <input 
                                type="text" 
                                name="contact" 
                                value="{{ old('contact', $contact->contact) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                                required
                            >
                            @error('contact')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                value="{{ old('email', $contact->email) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                                required
                            >
                            @error('email')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-2 mt-4">
                            <x-primary-button type="submit">
                                Salvar
                            </x-primary-button>

                            <a href="{{ route('contacts.index') }}">
                                <x-secondary-button>
                                    Voltar
                                </x-secondary-button>
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
