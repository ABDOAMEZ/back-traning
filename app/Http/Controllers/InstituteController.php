<?php

namespace App\Http\Controllers;

use App\Models\TrainingRequest;
use Illuminate\Http\Request;

class InstituteController extends Controller
{
    public function requests()
    {
        try {
            $user = auth()->user();
            $requests = TrainingRequest::where('institute_id', $user->id )->with(['trainee','documents'])->get();
            return response()->json($requests);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'getting demandes faild',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function processRequest(Request $request, $id)
    {
        try {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date',  
                'commune_id' => 'required|integer|exists:users,id'
            ]);
    
            $trainingRequest = TrainingRequest::findOrFail($id);
            $trainingRequest->update([
                'commune_id' => $request->commune_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                
            ]);
            return response()->json(['message' => 'Request processed']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'creation des dates de stage faild',
                'error' => $e->getMessage()
            ]);
        }
    }

    
}