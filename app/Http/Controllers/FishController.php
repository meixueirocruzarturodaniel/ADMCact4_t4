<?php

namespace App\Http\Controllers;

use App\Models\Fish;
use App\Http\Resources\FishResource;
use Illuminate\Http\Request;

class FishController extends Controller
{
    public function index()
    {
        return FishResource::collection(Fish::paginate(5));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'water_type' => 'required|string|in:Salada,Dulce',
            'size_cm' => 'required|integer|min:1',
        ]);

        $fish = Fish::create($validated);
        return new FishResource($fish);
    }

    public function show(Fish $fish)
    {
        return new FishResource($fish);
    }

    public function update(Request $request, Fish $fish)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'species' => 'sometimes|string|max:255',
            'water_type' => 'sometimes|string|in:Salada,Dulce',
            'size_cm' => 'sometimes|integer|min:1',
        ]);

        $fish->update($validated);
        return new FishResource($fish);
    }

    public function destroy(Fish $fish)
    {
        $fish->delete();
        return response()->json(['message' => 'Registro eliminado'], 200);
    }
}