<?php
namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    
    public function store(StoreUserRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'status' => $request->status,
            ]);

            $user->roles()->attach($request->roles);

            DB::commit();

            return new UserResource($user->load('roles'));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'User creation failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function show($id)
    {
        $user = User::with('roles')->findOrFail($id);
        return new UserResource($user);
    }

 
    public function index()
    {
        $users = User::with('roles')->get();
        return UserResource::collection($users);
    }
}
?>