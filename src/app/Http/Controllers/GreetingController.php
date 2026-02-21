<?php

namespace App\Http\Controllers;

use App\Models\Greeting;
use App\Models\Person;
use Illuminate\Http\Request;

class GreetingController extends Controller
{
    public function index()
    {
        $greetings = Greeting::with('person')->get();
        $persons   = Person::all();
        return view('greetings.index', compact('greetings', 'persons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'person_id' => 'required|exists:people,id',
            'message'   => 'required|string|max:255',
        ]);

        Greeting::create($request->only('person_id', 'message'));

        return redirect()->route('greetings.index');
    }

    public function destroy(Greeting $greeting)
    {
        $greeting->delete();
        return redirect()->route('greetings.index');
    }
}
