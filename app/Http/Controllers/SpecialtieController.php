<?php

namespace App\Http\Controllers;

use App\Models\specialtie; // نموذج التخصص (تم تغيير الاسم إلى Specialty)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpecialtieController extends Controller
{
    public function addSpecialty(Request $request)
    {
        try {
            
            // التحقق من صحة البيانات
            $request->validate([
                'nom' => 'required|string|max:255', 
                'institute_id' => 'required|integer|exists:users,id', // institute_id مطلوب ويجب أن يكون موجودًا في جدول institutes
            ]);

            // التحقق من وجود المستخدم ودوره
            $user = Auth::user();
            if (!$user || $user->role !== 'institute') {
                return response()->json(['message' => 'غير مصرح'], 403);
            }

            // // التأكد من أن المستخدم ينشئ تخصصًا لمعهده فقط
            // if ($user->id !== $request->institute_id) {
            //     return response()->json(['message' => 'لا يمكنك إنشاء تخصص لهذا المعهد', '$user->institute_id' => $user->institute_id, '$request->institute_id' => $request->institute_id], 403);
            // }

            // إنشاء التخصص
            $specialty = specialtie::create([
                'nom' => $request->nom,
                'institute_id' => $request->institute_id,
            ]);

            return response()->json([
                'message' => 'creation de specialites completed avec succes',
                'specialty' => $specialty
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'creation de specialites faild',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSpecialties()
    {
        try {
            // جلب جميع التخصصات الفرعية والأساسية
            $user = auth()->user();
            $sousSpecialites = specialtie::select('nom' , 'institute_id')->get();
            // $specialitesParent = specialtie::whereNull('parent_id')->where('institute_id', $user->id)->get();

            // $sousSpecialitesForStagaire = specialtie::whereNotNull('parent_id')->get();

            return response()->json([
                'message' => 'getting specialites completed avec succes',
                'sousSpecialites' => $sousSpecialites,
                // 'specialitesParent' => $specialitesParent,
                // 'sousSpecialitesForStagaire' => $sousSpecialitesForStagaire,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'getting specialites faild',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}