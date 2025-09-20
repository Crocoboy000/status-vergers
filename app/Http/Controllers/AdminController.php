<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Verger; // Import the Verger model
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    
    public function showusers()
    {
        $role = Auth::user()->role;
        $users = User::select('id', 'name', 'email', 'role', 'created_at')->get();
        return view('laravel-examples/user-management', compact("users", "role")); 
    }

    public function editUserVergerAssignment(User $user)
    {
        $userId = $user->id; // Get the user ID from the User model instance
        // Eager load the relationship to minimize queries
        $assignedVergers = Verger::whereHas('users', function ($query) use ($userId) {
                $query->where('id_user', $userId);
            })->get();
        $unassignedVergers = Verger::whereNotIn('refver', $assignedVergers->pluck('refver'))->get(['refver', 'nomver']);
    
        // Fetch only the necessary fields and optimize query performance
    
        $role = Auth::user()->role; // Retrieve the role in a single call
        return view('edit', compact('user', 'assignedVergers', 'unassignedVergers', 'role'));
    }

    public function shownewuser(){
        $role = Auth::user()->role;
        return view('new-user', compact("role"));
    }

    public function showtables(){
        $role = Auth::user()->role;
        return view('tables', compact("role"));
    }

    public function edit($request)
    {
        $user = User::find($request->id_user);
        $verger = Verger::where('refver', $request->verger)->first();
    
        if ($user && $verger) {
            // Detach the user from all vergers
            $user->vergers()->detach();
    
            // Attach the user to the selected verger
            $user->vergers()->attach($verger->refver);
    
            return redirect()->route('user-management')->with('success', 'User updated successfully.');
        }
    
        return redirect()->back()->with('error', 'User or Verger not found.');
    
    }

    // New/Modified method to handle the form submission
    public function updateUserVerger(Request $request, User $user)
    {
        $validated = $request->validate([
            'verger_refver' => ['required', 'string', 'exists:verger,refver'], // Ensure the verger exists in 'vergers' table
        ]);

        $verger = Verger::where('refver', $validated['verger_refver'])->first();

        if ($verger) { 
            $user->vergers()->attach($verger->refver);

            return redirect()->route('user-management')->with('success', 'User verger assignment updated successfully. New verger added.');
        }

        return redirect()->back()->with('error', 'Selected Verger not found.');
    }
}