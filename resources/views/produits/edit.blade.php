<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Modifier le produit</h2></x-slot>
    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('produits.update', $produit) }}" enctype="multipart/form-data" class="bg-white p-6 shadow sm:rounded-lg">
            @include('produits._form')
        </form>
    </div>
</x-app-layout>