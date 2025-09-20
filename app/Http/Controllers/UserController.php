<?php

namespace App\Http\Controllers;

use App\Models\Status; // Ensure Status model is imported
use Illuminate\Support\Facades\Auth;
use App\Models\Verger;
use Illuminate\Support\Facades\DB;
 // Ensure Verger model is imported (though not directly used in the corrected query like this)

class UserController extends Controller
{
    /**
     * Display the user dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function showdash()
    {
        $role = Auth::user()->role;
        $userId = Auth::id();
        $user = Auth::user(); // Get the authenticated user instance

        // Fetch all Verger models associated with the user
        $userVergers = Verger::whereHas('users', function ($query) use ($userId) {
            $query->where('id_user', $userId);
        })->get();

        
        $vergerRefs = $userVergers->pluck('refver')->toArray();

        $statuses = [];
        if (!empty($vergerRefs)) {
            $statuses = Status::whereIn('refver', $vergerRefs)->get();
        }
        
        $isFiltered = false;
        

        // Pass 'role', 'statuses', and 'userVergers' to the view
        return view('dashboard', compact('role', 'statuses', 'userVergers',"isFiltered"));
    }
}