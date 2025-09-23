<?php

namespace App\Http\Controllers;

use App\Models\food;
use Illuminate\Http\Request;

class ComidaController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        return view('food.index', compact('foods'));
    }

    public function create()
    {
        return view('food.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
        ]);

        food::create($request->all());
        return redirect()->route('food.index')->with('success','Comida adicionada!');
    }

    public function edit(food $food)
    {
        return view('food.edit', compact('food'));
    }

    public function update(Request $request, food $food)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
        ]);

        $food->update($request->all());
        return redirect()->route('food.index')->with('success','Comida atualizada!');
    }

    public function destroy(food $food)
    {
        $food->delete();
        return redirect()->route('food.index')->with('success','Comida excluída!');
    }
}
