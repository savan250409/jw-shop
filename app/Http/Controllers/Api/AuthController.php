<?php

// app/Http/Controllers/API/AuthController.php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Contracts\Service\Attribute\Required;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use DB;
use Carbon\Carbon;




class AuthController extends Controller
{
    /**
     * Register a new user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'number' => 'required',
            // 'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'profile_image' => 'nullable|mimetypes:image/*|max:20480',

            'shopname' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->first()
            ], 400);
        }

        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');

            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

            $directory = public_path('profile_images');
            if (!file_exists($directory)) {
                mkdir($directory, 0777, true);
            }

            $image->move($directory, $imageName);

            $imagePath = 'profile_images/' . $imageName;
        }
        // return $request ;
        // die();
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'number' => $request->number,
            'shop_name' => $request->shopname,
            'verified' => 1,
            'set_limit' => 1,
            // 'is_subscription' => $request->has('is_subscription') ? $request->is_subscription : false,
            'is_subscription' => $request->has('is_subscription') ? $request->is_subscription : 'true',

            'profile_image' => $imagePath,
        ]);

        $token = $user->createToken('MyApp')->plainTextToken;

        $userData = $user->toArray();
        // $userData['profile_image'] = $imagePath ? asset('storage/' . $imagePath) : null;
        $userData['profile_image'] = $imagePath ? asset($imagePath) : null;
        if (isset($userData['shop_name'])) {
            $userData['shopname'] = $userData['shop_name'];
            unset($userData['shop_name']);
        }
        return response()->json([
            'message' => 'Client registered successfully.',
            'user' => $userData,
            'token' => $token,
        ], 201);
    }



    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'number' => 'required|string|exists:users,number',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            return response()->json(['error' => $errors[0]], 400);
        }

        $user = User::where('number', $request->number)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Invalid number or password.'], 401);
        }

        if ($user->verified == 0) {
            $user->verified = 1;
        } else {
            $user->verified += 1;
        }
        $user->save();

        $token = $user->createToken('MyApp')->plainTextToken;

        $userData = $user->toArray();

        $userData['profile_image'] = $user->profile_image ? asset($user->profile_image) : null;

        unset($userData['token']);

        if (isset($userData['shop_name'])) {
            $userData['shopname'] = $userData['shop_name'];
        }
        unset($userData['shop_name']);

        if (is_object($userData)) {
            $userData = $userData->toArray();
        }

        $userData['verified'] = (string) $userData['verified'];
        return response()->json([
            'message' => 'Client logged in successfully.',
            'user' => $userData,
            'token' => $token,
        ], 200);
    }


    public function logout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'number' => 'required|string|exists:users,number'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'The number field is required.'], 400);
        }

        $user = User::where('number', $request->number)->first();

        $loginLimit = $user->set_limit;

        if ($user->verified <= 0) {
            return response()->json([
                'error' => "You have reached the logout limit. Cannot log out anymore.",
            ], 429);
        }

        Log::info("User {$user->id} is logging out.");

        $user->verified = max(0, $user->verified - 1);

        $user->save();

        return response()->json([
            'message' => 'Client logged out successfully.',
            'user' => $user,
            'remaining_logins' => $loginLimit - $user->verified,
        ], 200);
    }

    public function updateprofile(request $request)
    {

        if (!$request->has('client_id')) {
            return response()->json([
                'status' => false,
                'message' => 'client are Not'
            ], 400);
        }

        $user = User::where('id', $request->client_id)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Client not found'
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'shop_name' => 'nullable|string',
            'number' => 'nullable|string',
            'shop_logo' => 'nullable|image',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->messages()], 422);
        }

        if ($request->has('name')) {
            $user->name = $request->name;
        }

        if ($request->has('shop_name')) {
            $user->shop_name = $request->shop_name;
        }

        if ($request->filled('number')) {
            $user->number = $request->number;
        }

        if ($request->hasFile('shop_logo')) {
            if ($user->profile_image && File::exists(public_path($user->profile_image))) {
                File::delete(public_path($user->profile_image));
            }

            $image = $request->file('shop_logo');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = 'profile_images/' . $imageName;
            $image->move(public_path('profile_images'), $imageName);

            $user->profile_image = $imagePath;
        }

        $user->save();
        $userData = $user->toArray();
        $userData['profile_image'] = url($user->profile_image);  // full URL bana do

        return response()->json([
            // 'status' => true,
            'message' => 'Profile updated successfully',
            'user' => $userData
        ]);
    }

    public function forget_password(request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ], 400);
        }

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email does not exist'
            ], 404);
        }

        $otp = rand(100000, 999999);

        try {
            Mail::to($email)->send(new OtpMail($otp));

            DB::table('verify_otps')->updateOrInsert(
                ['email' => $email],
                [
                    'otp' => $otp,
                    'expires_at' => Carbon::now()->addMinutes(5),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            return response()->json([
                'status' => true,
                'message' => 'OTP sent successfully to ' . $email
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to send OTP. Mail error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|digits:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ], 400);
        }

        $otpData = DB::table('verify_otps')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$otpData) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP.'
            ], 400);
        }

        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully.'
        ]);
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'new_password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->messages()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found with this email.'
            ], 404);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Password updated successfully.'
        ], 200);
    }

}
