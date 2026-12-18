<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl">Catégories</h2>
            <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Ajouter</a>
        </div>
    </x-slot>
    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        <div class="bg-white shadow sm:rounded-lg p-4">
            <table class="w-full text-left">
                <thead><tr class="border-b"><th class="p-2">ID</th><th class="p-2">Nom</th><th class="p-2">Description</th><th class="p-2"></th></tr></thead>
                <tbody>
                @forelse($categories as $categorie)
                    <tr class="border-b">
                        <td class="p-2">{{ $categorie->id }}</td>
                        <td class="p-2">{{ $categorie->nom }}</td>
                        <td class="p-2">{{ \Illuminate\Support\Str::limit($categorie->description, 60) }}</td>
                        <td class="p-2 flex gap-3">
                            <a href="{{ route('categories.edit', $categorie) }}" class="text-indigo-600">Modifier</a>
                            <form method="POST" action="{{ route('categories.destroy', $categorie) }}" onsubmit="return confirm('Supprimer cette catégorie et ses produits ?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-gray-500">Aucune catégorie.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $categories->links() }}</div>
        </div>
    </div>
</x-app-layout>