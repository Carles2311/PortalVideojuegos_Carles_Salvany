<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
{
    $games = Game::all();
    return view('games.index', compact('games'));
}

public function create()
{
    $games = Game::all();
    return view('games.create', compact('games'));
}
public function update(Request $request, Game $game)
{
    Game::where('id', $game->id)->update([
        'title' => $request->title,
        'description' => $request->description,
        'path' => $request->path,
        'updated_at' => now(),
    ]);

    return redirect()->route('games.edit.index')->with('success', 'Juego actualizado exitosamente.');
}

public function play($id){
    $game = Game::find($id);
    return view('games.play', compact('game'));
}
    public function show(Game $game)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $game = Game::find($id);
        return view('games.edit.form', compact('game'));
    }
    public function showGames()
    {
        $games = Game::all();
        return view('games.edit.index', compact('games'));
    }
    public function destroy(Game $game)
    {
        Game::destroy($game->id);
        return redirect()->route('games.edit.index')->with('success', 'Juego eliminado exitosamente.');
    }
   public function store(Request $request)
{  


    Game::create([
        'title' => $request->title,
        'description' => $request->description,
        'slug' => "",
        'path' => $request->path,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('games.create')->with('success', 'Juego creado exitosamente.');
}
}