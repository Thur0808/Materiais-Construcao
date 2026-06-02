<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriaisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materiais = Material::all();
        $categorias = Categoria::all();
        return view('materiais.index', compact('materiais', 'categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();

        return view('materiais.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
    {
    
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'text'         => 'required|string',
            'cor'          => 'nullable|string|max:255',
            'tamanho'      => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB
            'estoque' => 'required|integer|min:0',
        ], [
            'image.image' => 'O arquivo deve ser uma imagem válida.',
            'image.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'image.max'   => 'A imagem não pode ser maior que 2MB.',
            'estoque' => 'required|integer|min:0',
        ]);

    
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('materiais', 'public');
            $validated['image'] = $imagePath;
        }

     
        Material::create($validated);

        return redirect()->route('materiais.index')->with('success', 'Material criado com sucesso!');
    }
    /**
     * Display the specified resource.
     */
    public function show(Material $material)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Material $material)
    {
        $categorias = Categoria::all();

        return view('materiais.edit', compact('material', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Material $material)
    {
    
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'text'         => 'required|string',
            'cor'          => 'nullable|string|max:255',
            'tamanho'      => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'estoque' => 'required|integer|min:0',
        ], [
            'image.image' => 'O arquivo deve ser uma imagem válida.',
            'image.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'image.max'   => 'A imagem não pode ser maior que 2MB.',
            'estoque' => 'required|integer|min:0',
        ]);


        if ($request->hasFile('image')) {
 
            if ($material->image && Storage::disk('public')->exists($material->image)) {
                Storage::disk('public')->delete($material->image);
            }


            $imagePath = $request->file('image')->store('materiais', 'public');
            $validated['image'] = $imagePath;
        }


        $material->update($validated);

        return redirect()->route('materiais.index')->with('success', 'Material atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Material $material)
    {
      
        if ($material->image && Storage::disk('public')->exists($material->image)) {
            Storage::disk('public')->delete($material->image);
        }

        $material->delete();

        return redirect()->route('materiais.index')->with('success', 'Material deletado com sucesso!');
    }
}
