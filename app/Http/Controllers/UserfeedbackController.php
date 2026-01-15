<?php

namespace App\Http\Controllers;

// use App\userfeedback;
use App\Models\userfeedback;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class UserfeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     public function feedback(){
        $result['getfeedback']=userfeedback::join('users', 'userfeedbacks.client_id', '=', 'users.id')
        ->select('userfeedbacks.*', 'users.name')
        ->get();
        return view('client.feedback',$result);
    }

    public function clientfeeedback(request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required',
            'feedback' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->messages()], 422);
        }

        // Check if user exists
        $user = User::where('id', $request->client_id)->first();
        if (!$user) {
            return response()->json(['error' => 'User not found.'], 404);
        }

        // Store feedback only if user exists
        $validatedData = $validator->validated();
        $newFeedback = userfeedback::create($validatedData);

        return response()->json([
            'message' => 'Feedback added successfully.',
            'data' => $newFeedback
        ], 201);
    }

}
