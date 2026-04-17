<?php

namespace App\Http\Controllers;

use App\Models\Szavak;
use Illuminate\Http\Request;

class SzavakController extends Controller
{
    public function index() {
        return Szavak::with('tema')->get();
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'angol' => 'required|string|max:255',
            'magyar' => 'required|string|max:255',
            'temaId' => 'required|exists:temak,id'
        ]);

        $szavak = Szavak::create($validated);

        return response()->json($szavak, 201);
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy($id)
    {
        $szo = Szavak::find($id);

        if (!$szo) {
            return response()->json(['message' => 'Szó nem található'], 404);
        }

        $szo->delete();

        return response()->json(['message' => 'Szó sikeresen törölve']); 
    }
}
