<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Status;
use Illuminate\Support\Facades\Validator;
use App\Models\Verger;

class FilterController extends Controller
{
    public function filter(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'refver' => 'required|string', // Make refver required
            'date_from' => 'nullable|date', // Make dates optional
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Start the query
        $query = Status::where('refver', $request->refver);

        // Add date filters if provided
        if ($request->filled('date_from')) {
            $query->where('dtver', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('dtver', '<=', $request->date_to);
        }

        // Get the filtered results
        $statuses = $query->get();
        // Get the authenticated user's ID
        $userId = auth()->id();


        // Get the authenticated user's vergers for the dropdown
         $userVergers = Verger::whereHas('users', function ($query) use ($userId) {
            $query->where('id_user', $userId);
        })->get();

        return view('dashboard', [
            'statuses' => $statuses,
            'userVergers' => $userVergers,
            'role' => auth()->user()->role,
            "isFiltered" => true
        ]);
    }
}
