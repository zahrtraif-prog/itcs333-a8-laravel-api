<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Item::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'price' => ['required', 'numeric', 'gte:0'],
            'stock' => ['required', 'integer', 'gte:0'],
        ]);

        $item = Item::create($validated);

        return response()->json($item, 201);
    }

    public function show(string $id)
    {
        $item = Item::find($id);

        if (! $item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        return response()->json($item);
    }

    public function update(Request $request, string $id)
    {
        $item = Item::find($id);

        if (! $item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string'],
            'price' => ['required', 'numeric', 'gte:0'],
            'stock' => ['required', 'integer', 'gte:0'],
        ]);

        $item->update($validated);

        return response()->json($item);
    }

    public function destroy(string $id)
    {
        $item = Item::find($id);

        if (! $item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $item->delete();

        return response()->json(['message' => 'Item deleted']);
    }
}
