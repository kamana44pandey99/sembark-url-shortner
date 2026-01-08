<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;

class InvitationController extends Controller
{
    public function create()
    {
        return view('invitations.create');
    }

    public function store(Request $request)
    {
        if (! $inviter->hasAnyRole(['SuperAdmin', 'Admin'])) {
            abort(403);
        }

        $request->validate([
            'email' => 'required|email|unique:users,email',
            'role'  => 'required|in:Admin,Member'
        ]);

        $inviter = auth()->user();
        $company = null;
        // SuperAdmin => can only invite Admin into new company
        if ($inviter->hasRole('SuperAdmin')) {
            if ($request->role !== 'Admin') {
                abort(403, 'SuperAdmin can only invite Admin.');
            }

            $company = Company::create([
                'name' => 'Company ' . uniqid()
            ]);
        }

        // Admin => can invite Admin or Member in same company
        if ($inviter->hasRole('Admin')) {
            $company = $inviter->company;
        }

        $user = User::create([
            'name' => explode('@', $request->email)[0],
            'email' => $request->email,
            'password' => bcrypt('password'),
            'company_id' => $company->id,
        ]);

        $user->assignRole($request->role);

        return redirect()->back();
    }
}

