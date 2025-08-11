<?php

namespace App\Http\Controllers;
use App\Models\PublicUser;
use Illuminate\Http\Request;

class AdminPublicUserController extends Controller
{
    public function index()
    {
        $users = PublicUser::all();
        return view('admin.publicuser.puser', compact('users'));
    }

    public function edit($id)
    {
        $user = PublicUser::findOrFail($id);
        return view('admin.publicuser.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user = PublicUser::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('admin.publicuser.index')->with('success', 'User updated successfully.');
    }
    
     public function destroy($id)
    {
        $user = PublicUser::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.publicuser.index')->with('success', 'User deleted successfully.');
    }
}