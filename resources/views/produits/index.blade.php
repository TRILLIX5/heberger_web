<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl">Produits</h2>
            <a href="{{ route('produits.create') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Ajouter</a>
        </div>
    </x-slot>
    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        <div class="bg-white shadow sm:rounded-lg p-4">
            <table class="w-full text-left">
                <thead><tr class="border-b"><th class="p-2">Photo</th><th class="p-2">Nom</th><th class="p-2">Catégorie</th><th class="p-2"></th></tr></thead>
                <tbody>
                @forelse($produits as $produit)
                    <tr class="border-b">
                        <td class="p-2">
                            @if($produit->photo)
                                <img src="{{ asset('storage/'.$produit->photo) }}" class="h-12 rounded" alt="">
                            @endif
                        </td>
                        <td class="p-2">{{ $produit->nom }}</td>
                        <td class="p-2">{{ $produit->categorie->nom }}</td>
                        <td class="p-2 flex gap-3">
                            <a href="{{ route('produits.edit', $produit) }}" class="text-indigo-600">Modifier</a>
                            <form method="POST" action="{{ route('produits.destroy', $produit) }}" onsubmit="return confirm('Supprimer ce produit ?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-gray-500">Aucun produit.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $produits->links() }}</div>
        </div>
    </div>
</x-app-layout>