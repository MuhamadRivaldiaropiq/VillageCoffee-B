<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return response()->json(User::all());
        } catch (\Throwable $th) {
            return response()->json([
                'notification' => [
                    'status' => 'Error',
                    'messages' => 'Failed to Retrieve User Data'
                ],
            ], 500);
        }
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
        $validate = Validator::make($request->all(), [
            'image_user' => 'required|file|mimes:png,jpg,jpeg',
            'name_user' => 'required|string',
            'email_user' => 'required|email|unique:users,email',
            'role_user' => 'required|in:Admin,Kasir,Chef',
            'password_user' => 'required|min:8'
        ]);
        if ($validate->fails()) {
            return response()->json([
                'error' => $validate->errors(),
            ], 422);
        }
        try {
            $user = new User();
            $user->id = 'USR' . rand(100, 999) . now()->timestamp;
            $user->name = $request->name_user;
            $user->email = $request->email_user;
            $user->role = $request->role_user;
            $user->password = Hash::make($request->password_user);
            $file = $request->file('image_user');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $user->image = $fileName;
            $user->save();
            $file->storeAs(
                'images/User/' . $user->id,
                $fileName,
                'public'
            );
            return response()->json([
                'notification' => [
                    'status' => 'Success',
                    'messages' => 'User Data Successfully Added'
                ],
                'data' => $user
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'notification' => [
                    'status' => 'Error',
                    'messages' => 'An Error Occurred While Saving The User.',
                ],
                // 'error' => $th->getMessage()
            ], 500);
        }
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validate = Validator::make($request->all(), [
            'images_user' => 'sometimes|file|mimes:png,jpg,jpeg',
            'name_user' => 'required|string',
            'email_user' => 'required|email|unique:users,email,' . $user->id . ',id',
            'role_user' => 'sometimes|in:Admin,Chef,Kasir',
            'password_user' => 'sometimes|required|min:8'

        ]);
        if ($validate->fails()) {
            return response()->json([
                'error' => $validate->errors(),
            ], 422);
        }
        try {
            $user->name = $request->name_user;
            $user->email = $request->email_user;
            if ($request->role_user) {
                $user->role = $request->role_user;
            }
            if ($request->password_user) {
                $user->password = Hash::make($request->password_user);
                if ($request->user()->id === $user->id) {
                    Auth::guard('web')->login($user); // gunakan guard 'web'
                    $request->session()->regenerate();
                }
            }
            if ($request->hasFile('image_user')) {
                if ($user->image) {
                    Storage::disk('public')->delete('images/User/' . $user->id . '/' . $user->image);
                }
                $file = $request->file('image_user');
                $fileName = time() . '.' . $file->getClientOriginalExtension();
                $user->image = $fileName;
                $user->save();
                $file->storeAs(
                    'images/User/' . $user->id,
                    $fileName,
                    'public'
                );
            } else {
                $user->save();
            }
            return response()->json([
                'notification' => [
                    'status' => 'Success',
                    'messages' => 'User Data Successfully Updated',
                ],
                'data' => $user
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'notification' => [
                    'status' => 'Error',
                    'messages' => 'User Data Failed To Update'
                ],
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            $path = public_path('storage/images/User/' . $user->id);
            if (File::exists($path)) {
                File::deleteDirectory($path);
            }
            $user->delete();
            return response()->json([
                'notification' => [
                    'status' => 'Success',
                    'messages' => 'User Successfully Remove'
                ],
                'data' => $user
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'notification' => [
                    'status' => 'Error',
                    'messages' => 'User Failed To Remove'
                ]
            ], 500);
        }
    }
}
