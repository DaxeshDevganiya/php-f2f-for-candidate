<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Hash;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //
    public function register(Request $request){
        
         $validator = Validator::make($request->all(), [
        'name' => 'required|string',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
    ], [
        'name.required' => 'Please enter name',
        'name.string' => 'Name must be a valid string.',
        'email.required' => 'Please enter your email.',
        'email.email' => 'Please enter a valid email address.',
        'email.unique' => 'This email is already registered.',
        'password.required' => 'Please enter your password.',
        'password.min' => 'Password must be at least 6 characters long.',
    ]);
        if ($validator->fails()) {
        return response()->json([
        'message' => $validator->errors()->first(),  
        'status' => 422
    ], 422);
    }
    $data = $validator->validated();
            try{
                $data['password']=Hash::make($data['password']);
                $user=User::create($data);
                return response()->json([
                    'message'=>'User register successfully',
                    'status'=>201
                ]);
            }catch(Exception $e){
                 return response()->json([
                    'message' => 'Something went wrong while creating the user.',
                    'error'   => $e->getMessage(),
                    'status'=>500
                ]);
            }
    }

    public function login(Request $request){
        // $data=$request()
        $validator = Validator::make($request->all(),
        [
        'email' => 'required|email',
        'password' => 'required|min:6'
        ], 
        [
        'email.required' => 'Please enter your email.',
        'email.email' => 'Please enter a valid email address.',
        'password.required' => 'Please enter your password.',
        'password.min' => 'Password must be at least 6 characters long.',
        ]);
        if ($validator->fails())
        {
            return response()->json(
            [
            'message' => $validator->errors()->first(),  
            'status' => 422
            ], 422);
        }
         $data = $validator->validated();
         try{
            if(!$token = JWTAuth::attempt($data)){
                return response()->json(['error' => 'Email or password is wrong'], 401);
            }
            return response()->json(['token' => $token]);
         }catch(Exception $e){
            return response()->json([
                    'message' => 'Something went wrong while login.',
                    'error'   => $e->getMessage(),
                    'status'=>500
                ]);
         }
    }
}