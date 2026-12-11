<?php

namespace App\Http\Controllers;

use App\Http\Requests\users\StoreUserRequest;
use App\Http\Requests\users\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //abort_if(!$request->user()?->hasPermission('users.view'), Response::HTTP_UNAUTHORIZED, 'Access denied');

        $users = User::whereHas('role', static function ($q) {
            $q->where('slug', '!=', 'super-admin');
        })
            ->latest()->get();
        $roles = Role::where('slug', '!=', 'super-admin')->get();
        return view('system.pages.users.index', compact('users', 'roles'));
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
    public function store(StoreUserRequest $request): ?JsonResponse
    {
        if(!hasPermissionTo('users.create'))
        {
            return response()->json(['status' => 'error', 'message' => 'Access denied'], Response::HTTP_FORBIDDEN);
        }

        $data = $request->validated();

        try {
            $code = strtoupper(Str::random(6));
            $data['password'] = $code;
            $data['verified'] = 'yes';
            $data['user_type'] = 'staff';
            $data['status'] = 'active';
            $user = User::create($data);

            //notify user on registration
            $to = $data['email'];
            $subject = 'Registration';
            $body = "Hi {$user->fname},\nYou have been registered to Genenter Plot Booking System.\nPlease use your email ({$user->email}) and {$code} as password to login to your account.\nLogin link ".url('login');
            $sendEmail = sendEmail($to, $subject, $body);

            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully',
                'data' => $user,
            ], Response::HTTP_CREATED);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Operation failed: '.$e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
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
    public function edit(Request $request, User $user)
    {
        //abort_if(!$request->user()?->hasPermission('users.update'), Response::HTTP_UNAUTHORIZED, 'Access denied');

        $roles = Role::where('slug', '!=', 'super-admin')->get();
        return view('system.pages.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user): ?JsonResponse
    {
        if(!hasPermissionTo('users.update'))
        {
            return response()->json(['status' => 'error', 'message' => 'Access denied'], Response::HTTP_FORBIDDEN);
        }

        $data = $request->validated();
        try {
            $user->update($data);
            return response()->json([
                'status' => 'success',
                'message' => 'User updated successfully',
            ], Response::HTTP_OK);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Operation failed: '.$e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): ?JsonResponse
    {
        if(!hasPermissionTo('users.delete'))
        {
            return response()->json(['status' => 'error', 'message' => 'Access denied'], Response::HTTP_FORBIDDEN);
        }

        try {
            $user->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'User deleted successfully',
            ], Response::HTTP_OK);
        }
        catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Operation failed: '.$e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
