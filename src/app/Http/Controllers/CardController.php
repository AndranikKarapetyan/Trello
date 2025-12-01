<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\BoardList;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function store(Request $request, BoardList $list)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'due_date' => 'nullable|date',
        ]);

        $position = $list->cards()->max('position') + 1;

        $list->cards()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'color' => $validated['color'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'position' => $position,
        ]);

        return redirect()->back()->with('success', 'Carte créée!');
    }

    public function update(Request $request, Card $card)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'due_date' => 'nullable|date',
        ]);

        $card->update($validated);

        return response()->json(['success' => true, 'card' => $card]);
    }

    public function destroy(Card $card)
    {
        $card->delete();

        return redirect()->back()->with('success', 'Carte supprimée!');
    }

    public function move(Request $request)
    {
        $validated = $request->validate([
            'card_id' => 'required|exists:cards,id',
            'list_id' => 'required|exists:board_lists,id',
            'position' => 'required|integer|min:0',
        ]);

        $card = Card::find($validated['card_id']);
        $card->update([
            'board_list_id' => $validated['list_id'],
            'position' => $validated['position'],
        ]);

        return response()->json(['success' => true]);
    }
}
