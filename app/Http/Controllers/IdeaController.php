<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $ideas = session()->get('ideas');
        // dd($idea);

        // $ideas = DB::table('ideas')->get();
        // return $ideas;
        // dd($ideas);
        $ideas = Idea::all();
        // $ideas = Idea::where('status', 'pending')->get();

        // return view('welcome', compact(['omer']));
        return view('ideas.index', [
            "ideas" => $ideas
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ideas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $idea = request('idea');
        // $idea = Request::input('idea');
        // $idea = $request->idea;
        // dd($idea);
        // dd(request()->all());
        // $idea = request('idea');
        // session()->push('ideas', $idea);

        $request->validate([
            // "description" => 'required|min:10'
            "description" => ['required', 'min:10']
        ]);

        Idea::create([
            "description" => $request->description,
            "status" => "pending"
        ]);

        return redirect('/ideas');
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {
        // $idea = Idea::find($id);
        // $idea = Idea::findOrFail($id);
        // dd($idea);

        return view('ideas.show', [
            "idea" => $idea,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        return view('ideas.edit', [
            "idea" => $idea
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Idea $idea)
    {
        $request->validate([
            // "description" => 'required|min:10'
            "description" => ['required', 'min:10']
        ]);

        $idea->update([
            "description" => $request->description
        ]);

        return redirect()->route('ideas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        $idea->delete();
        return redirect()->route('ideas.index');
    }
}
