<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\BoardList;
use Illuminate\Http\Request;

class BoardListController extends Controller
{
    public function store(Request $request, Board $board)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $position = $board->lists()->max('position') + 1;

        $board->lists()->create([
            'name' => $validated['name'],
            'position' => $position,
        ]);

        return redirect()->route('boards.show', $board)->with('success', 'Liste créée!');
    }

    public function update(Request $request, BoardList $list)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $list->update($validated);

        return response()->json(['success' => true]);
    }

    public function destroy(BoardList $list)
    {
        $boardId = $list->board_id;
        $list->delete();

        return redirect()->route('boards.show', $boardId)->with('success', 'Liste supprimée!');
    }

    public function updatePosition(Request $request)
    {
        $validated = $request->validate([
            'list_id' => 'required|exists:board_lists,id',
            'position' => 'required|integer|min:0',
        ]);

        $list = BoardList::find($validated['list_id']);
        $list->update(['position' => $validated['position']]);

        return response()->json(['success' => true]);
    }
}
