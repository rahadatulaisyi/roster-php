<?php

namespace App\Http\Controllers;

use App\Models\Roster;
use Illuminate\Http\Request;

class RosterController extends Controller
{
    public function index()
    {
        $rosters = Roster::all();
        return view('roster.index', compact('rosters'));
    }

    public function create()
    {
        return view('roster.create');
    }

    public function store(Request $request)
    {
        Roster::create($request->all());
        return redirect('/roster');
    }

    public function delete($id)
    {
        $roster = Roster::find($id);

        if ($roster) {
            $roster->delete();
        }

        return redirect('/roster');
    }
}

