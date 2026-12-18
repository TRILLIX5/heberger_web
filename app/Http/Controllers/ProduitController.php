<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    private function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'categorie_id' => 'required|exists:categories,id',
        ];
    }

    public function index()
    {
        $produits = Produit::with('categorie')->latest()->paginate(10);
        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        return view('produits.create', ['categories' => Categorie::orderBy('nom')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('produits', 'public');
        }
        Produit::create($data);
        return redirect()->route('produits.index')->with('success', 'Produit ajouté.');
    }

    public function edit(Produit $produit)
    {
        return view('produits.edit', [
            'produit' => $produit,
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, Produit $produit)
    {
        $data = $request->validate($this->rules());
        if ($request->hasFile('photo')) {
            if ($produit->photo) {
                Storage::disk('public')->delete($produit->photo);
            }
            $data['photo'] = $request->file('photo')->store('produits', 'public');
        } else {
            unset($data['photo']);
        }
        $produit->update($data);
        return redirect()->route('produits.index')->with('success', 'Produit modifié.');
    }

    public function destroy(Produit $produit)
    {
        if ($produit->photo) {
            Storage::disk('public')->delete($produit->photo);
        }
        $produit->delete();
        return redirect()->route('produits.index')->with('success', 'Produit supprimé.');
    }
}