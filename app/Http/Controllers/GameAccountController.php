<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GameAccount;

class GameAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $game_accounts = GameAccount::all();
        return view('dashboard.game_accounts.index', compact('game_accounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.game_accounts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'email' => 'required',
            'password' => 'required',
            'additional_info' => 'nullable',
            'price' => 'required',
        ]);

        GameAccount::create($validate);

        return redirect()->route('game_accounts.index')->with('success', 'Game account created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $game_account = GameAccount::find($id);
        return view('dashboard.game_accounts.show', compact('game_account'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $game_account = GameAccount::find($id);
        return view('dashboard.game_accounts.edit', compact('game_account'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $game_account = GameAccount::find($id);
        $validate = $request->validate([
            'email' => 'required',
            'password' => 'required',
            'additional_info' => 'nullable',
            'price' => 'required',
        ]);

        $game_account->update($validate);
        return redirect()->route('game_accounts.index')->with('success', 'Game account updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $game_account = GameAccount::find($id);
        $game_account->delete();
        return redirect()->route('game_accounts.index')->with('success', 'Game account deleted successfully');
    }
}
