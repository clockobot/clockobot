<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function login(): JsonResponse
    {
        if (Auth::attempt(['email' => request('email'), 'password' => request('password')])) {
            $user = Auth::user();
            $success['token'] = $user->createToken('api-token')->plainTextToken;

            return response()->json(['success' => $success], $this->httpStatusOk);
        } else {
            return response()->json(['error' => 'Unauthorised'], 401);
        }
    }

    public function register(Request $request): JsonResponse
    {
        abort_unless((bool) config('app.allow_registration'), 404);

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', Password::defaults()],
            'c_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 401);
        }

        $input = $request->only(['name', 'email', 'password']);
        $input['is_admin'] = User::doesntExist(); // only the very first account is an admin
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        $user->sendEmailVerificationNotification();
        $success['token'] = $user->createToken('api-token')->plainTextToken;
        $success['name'] = $user->name;

        return response()->json(['success' => $success], $this->httpStatusOk);
    }

    public function list(): JsonResponse
    {
        $users = User::all()->map($this->visibleDetails(...));

        return response()->json(['success' => $users], $this->httpStatusOk);
    }

    public function get_user(): JsonResponse
    {
        $user = Auth::user();

        return response()->json(['success' => $user], $this->httpStatusOk);
    }

    public function get_user_details_by_id($id): JsonResponse
    {
        $user = User::find($id);

        if ($user) {
            return response()->json(['success' => $this->visibleDetails($user)], $this->httpStatusOk);
        } else {
            return response()->json(['error' => 'User not found'], 404);
        }
    }

    public function update_user(Request $request, $id): JsonResponse
    {
        $user = User::find($id);

        if (! $user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        if (! Auth::user()->is_admin && Auth::id() !== $user->id) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'notifications' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422); // 422 Unprocessable Entity
        }

        $user->fill($request->only(['name', 'email', 'notifications']));

        // Same rule as on the settings page: a new address has to be confirmed again.
        if ($user->isDirty('email') && config('app.verify_email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return response()->json(['success' => $user], $this->httpStatusOk);
    }

    /**
     * Emails, roles and settings of the others are for admins only.
     */
    private function visibleDetails(User $user): User
    {
        return Auth::user()?->is_admin || Auth::id() === $user->id
            ? $user
            : $user->setVisible(['id', 'name', 'avatar']);
    }
}
