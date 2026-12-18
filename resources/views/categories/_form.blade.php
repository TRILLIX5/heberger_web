@csrf
@if(isset($categorie)) @method('PUT') @endif

<div>
    <x-input-label for="nom" value="Nom" />
    <x-text-input id="nom" name="nom" class="block mt-1 w-full" :value="old('nom', $categorie->nom ?? '')" required />
    <x-input-error :messages="$errors->get('nom')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $categorie->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-6 flex gap-3">
    <x-primary-button>Enregistrer</x-primary-button>
    <a href="{{ route('categories.index') }}" class="px-4 py-2 text-gray-600">Annuler</a>
</div>