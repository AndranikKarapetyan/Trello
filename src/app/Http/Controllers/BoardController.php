<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::all();
        return view('boards.index', compact('boards'));
    }

    public function create()
    {
        return view('boards.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
        ]);

        Board::create($validated);

        return redirect()->route('boards.index')->with('success', 'Board créé avec succès!');
    }

    public function show(Board $board)
    {
        $board->load('lists.cards');
        return view('boards.show', compact('board'));
    }

    public function edit(Board $board)
    {
        return view('boards.edit', compact('board'));
    }

    public function update(Request $request, Board $board)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
        ]);

        $board->update($validated);

        return redirect()->route('boards.show', $board)->with('success', 'Board mis à jour!');
    }

    public function destroy(Board $board)
    {
        $board->delete();

        return redirect()->route('boards.index')->with('success', 'Board supprimé!');
    }
}
