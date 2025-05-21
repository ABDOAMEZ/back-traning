<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TrainingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $rules = [
                'name' => 'required|string',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:6',
                'role' => 'required|in:trainee,institute,municipality',
                'ville' => 'required|string',
            ];
    
            
            
            $messages = [
                'email.required' => 'Email Required',
                'email.email' => 'Email Invalid (Corrcet Example: example@domain.com)',
                'email.unique' => 'Email Already Used',
                'role.required' => 'Role Required',
                'role.in' => 'Role Should Be in trainee, institute, municipality',
                'ville.required' => 'Role Required',
            ];
    
            $request->validate($rules, $messages);
    
            
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'ville' =>$request->ville
            ]);
    
            $token = $user->createToken('auth_token')->plainTextToken;
    
            return response()->json(['token' => $token, 'user' => $user]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'regestertion faild', 'error' => $e->getMessage()]);
        }
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);
    
            $user = User::where('email', $request->email)->first();
    
            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json(['message' => 'Invalid credentials'], 401);
            }

            // $user->role === 'municipality'
            if ($user) {
                // $traineeRequests = TrainingRequest::where('end_date', '<=', now()->toDateString())->get();
                $traineeRequests = TrainingRequest::where('end_date', '<=', now()->toDateString())
                ->where('status', 'accepted')
                ->get();
                

                foreach ($traineeRequests as $request) {
                    $request->status = 'completed';
                    $request->save();
                }
            }
    
            $token = $user->createToken('auth_token')->plainTextToken;
    
            return response()->json(['token' => $token, 'user' => $user]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Login faild', 'error' => $e->getMessage()]);
        }
    }

    public function logout(Request $request)
    {
        try{
            $request->user()->tokens()->delete();
            return response()->json(['message' => 'Logged out']);
        }catch(\Exception $e){
            return response()->json(['message' => 'Logout faild', 'error' => $e->getMessage()]);
        }
    }


    public function getInstitutes()
    {
        try {
            // التحقق من وجود المستخدم المصادق
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'غير مصرح، يرجى تسجيل الدخول'], 401);
            }

            // جلب المعاهد في نفس المدينة
            $institutes = User::where('role', 'institute')
                             ->where('ville', $user->ville)
                             ->get();

            return response()->json([
                'message' => 'getting instituetes complete avec succes',
                'institutes' => $institutes
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'getting instituetes faild',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function getCommunes()
    {
        try {
            // التحقق من وجود المستخدم المصادق
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'غير مصرح، يرجى تسجيل الدخول'], 401);
            }

            // جلب البلديات في نفس المدينة
            $communes = User::where('role', 'municipality')
                            ->where('ville', $user->ville)
                            ->get();

            return response()->json([
                'message' => 'getting communes complete avec succes',
                'communes' => $communes
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'getting communes faild',
                'error' => $th->getMessage()
            ], 500);
        }
    }

}