<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Modifier la catégorie</h2></x-slot>
    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('categories.update', $categorie) }}" class="bg-white p-6 shadow sm:rounded-lg">
            @include('categories._form')
        </form>
    </div>
</x-app-layout>