<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Competition;
use App\Models\Sport;

class CompetitionController extends Controller
    
{

    public function signUp(Request $request, $competitionId){
        $competition = Competition::findOrFail($competitionId);
        $user = $request->user();
        
        if (!$competition->users()->where('user_id', $user->id)->exists()) {
            $competition->users()->attach($user->id);
            return back()->with('success', 'You have signed up for this competition!');
        }
        return back()->with('warning', 'You are already signed up for this competition.');
    }


    public function index(Request $request){
        $query = Competition::query();
        if ($request->filled('sport_id')) {
            $query->where('sport_id', $request->input('sport_id'));
        }
        $competitions = $query->get();
        return view('competition.index', ['competitions' => $competitions]);
    }

    public function create(){
        $sports = Sport::all();
        return view('competition.create', ['sports' => $sports]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255|min:10',
            'sport_id' => 'required|exists:sports,id',
            'adress' => 'required|string|max:600|min:10',
            'about' => 'required|string|max:1000|min:10',
            'date' => 'required|date|after:now',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('competition_photos', 'public');
            $validated['photo'] = $path;
        }

        Competition::create($validated);

        return redirect()->route('competition.index')->with('success', 'Competition created successfully!');
    }

    public function show(Competition $competition)
    {
        return view('competition.show', compact('competition'));
    }
}
