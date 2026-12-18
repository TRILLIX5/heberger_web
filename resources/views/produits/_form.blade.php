@csrf
@if(isset($produit)) @method('PUT') @endif

<div>
    <x-input-label for="nom" value="Nom" />
    <x-text-input id="nom" name="nom" class="block mt-1 w-full" :value="old('nom', $produit->nom ?? '')" required />
    <x-input-error :messages="$errors->get('nom')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="categorie_id" value="Catégorie" />
    <select id="categorie_id" name="categorie_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
        <option value="">-- Choisir --</option>
        @foreach($categories as $categorie)
            <option value="{{ $categorie->id }}" @selected(old('categorie_id', $produit->categorie_id ?? '') == $categorie->id)>{{ $categorie->nom }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('categorie_id')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $produit->description ?? '') }}</textarea>
</div>

<div class="mt-4">
    <x-input-label for="photo" value="Photo" />
    @if(isset($produit) && $produit->photo)
        <img src="{{ asset('storage/'.$produit->photo) }}" class="h-24 mb-2 rounded" alt="">
    @endif
    <input id="photo" type="file" name="photo" accept="image/*" class="block mt-1">
    <x-input-error :messages="$errors->get('photo')" class="mt-2" />
</div>

<div class="mt-6 flex gap-3">
    <x-primary-button>Enregistrer</x-primary-button>
    <a href="{{ route('produits.index') }}" class="px-4 py-2 text-gray-600">Annuler</a>
</div>