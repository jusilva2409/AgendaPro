
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestão de Usuários
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Nome</th>
                                <th class="border p-2">E-mail</th>
                                <th class="border p-2">Tipo</th>
                                <th class="border p-2">Status</th>
                                <th class="border p-2">Ação</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td class="border p-2">{{ $user->name }}</td>
                                    <td class="border p-2">{{ $user->email }}</td>
                                    <td class="border p-2">{{ $user->role }}</td>

                                    <td class="border p-2">
                                        {{ $user->active ? 'Ativo' : 'Pendente' }}
                                    </td>

                                    <td class="border p-2">
                                        <div class="flex justify-center gap-2">

                                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="active" value="1">

                                                <button type="submit"
                                                    class="px-3 py-1 rounded text-white bg-blue-600 hover:bg-blue-700">
                                                    Ativar
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="active" value="0">

                                                <button type="submit"
                                                    class="px-3 py-1 rounded text-white bg-red-600 hover:bg-red-700">
                                                    Desativar
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="border p-4 text-center">
                                        Nenhum usuário cadastrado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
