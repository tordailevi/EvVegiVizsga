<?php

namespace App\Http\Controllers;

use App\Models\Tema;
use Illuminate\Http\Request;

class TemaController extends Controller
{
    public function index() {
        return Tema::all();
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'temanev' => 'required|string|max:255',
        ]);

        $tema = Tema::create($validated);

        return response()->json($tema, 201);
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
        $tema = Tema::find($id);

        if (!$tema) {
            return response()->json(['message' => 'Téma nem található'], 404);
        }

        $tema->delete();

        return response()->json(['message' => 'Téma sikeresen törölve']); 
    }
}
