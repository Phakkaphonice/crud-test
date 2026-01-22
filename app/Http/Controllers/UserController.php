<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data['users'] = User::all();
        return view('users.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        if($request->input('file')) {
              $file_upload = $request->input('file')->store('uploads','public');
            print_r($file_upload);
        }

        $user->save();
        return redirect('/users');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['user_update'] = User::find($id);
        $data['users'] = User::all();
        return view('users.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, string $id)
    {
        //
        $user = User::find($id);
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        if($request->input('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        if($request->hasFile('file')) {
            $user->photo_path = $request->file('file')->store('uploads','public');
        } 

        $user->save();

        return redirect('/users');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect('/users');
    }
}
