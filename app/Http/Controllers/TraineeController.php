<?php
namespace App\Http\Controllers;

use App\Models\TrainingRequest;
use App\Models\Document;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;

class TraineeController extends Controller
{
    public function submitRequest(Request $request)
    {
        try {
            $request->validate([
                'cv_file' => 'required|file|mimes:pdf',
                'application_letter_file' => 'required|file|mimes:pdf',
                'national_id' => 'required|string',
                'national_id_image_back' => 'required|file|mimes:jpg,jpeg,png',
                'national_id_image_front' => 'required|file|mimes:jpg,jpeg,png',
                'specialty' => 'required|string',
                'institute_id' => 'required|integer|exists:users,id',
            ]);
    
            
            $trainee = auth()->user();
            $traineeName = $trainee->name;
            $nationalId = $request->national_id;
    
           
            $folderName = str_replace(' ', '_', $traineeName) . '_' . $nationalId;
            $basePath = "public/trainee_files/{$folderName}"; 
    
            
            $fullPath = storage_path("app/{$basePath}");
            if (!file_exists($fullPath)) {
                mkdir($fullPath, 0775, true);
            }
    
            
            $cvPath = $request->file('cv_file')->storeAs($basePath, $traineeName.'_cv.pdf');
            $letterPath = $request->file('application_letter_file')->storeAs($basePath, $traineeName.'_demande.pdf');
            $idImagePathFront = $request->file('national_id_image_front')->storeAs($basePath, $traineeName.'_id_image_front.' . $request->file('national_id_image_front')->getClientOriginalExtension());
            $idImagePathBack = $request->file('national_id_image_back')->storeAs($basePath, $traineeName.'_id_image_back.' . $request->file('national_id_image_back')->getClientOriginalExtension());
    
            
            $trainingRequest = TrainingRequest::where('trainee_id', auth()->id())->first();
    
            if ($trainingRequest) {
                
                $trainingRequest->update([
                    'cv_file' => $cvPath,
                    'application_letter_file' => $letterPath,
                    'national_id' => $request->national_id,
                    'national_id_image_front' => $idImagePathFront,
                    'national_id_image_back' => $idImagePathBack,
                    'specialty' => $request->specialty,
                ]);
            } else {
                
                $trainingRequest = TrainingRequest::create([
                    'trainee_id' => auth()->id(),
                    'cv_file' => $cvPath,
                    'application_letter_file' => $letterPath,
                    'national_id' => $request->national_id,
                    'national_id_image_front' => $idImagePathFront,
                    'national_id_image_back' => $idImagePathBack,
                    'specialty' => $request->specialty,
                    'institute_id' =>  $request->institute_id,
                ]);
            }
    
            
            // $this->generateDocuments($trainingRequest, $basePath);
    
            return response()->json(['message' => 'Creation de Demande Complete avec successfully', 'request' => $trainingRequest->load('documents')]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Creation de Demande Failed', 'error' => $e->getMessage()]);
        }
    }

    private function generateDocuments($trainingRequest, $basePath)
    {
        try {
            $phpWord = new \PhpOffice\PhpWord\PhpWord();

            
            $directory = storage_path("app/{$basePath}");
            if (!file_exists($directory)) {
                mkdir($directory, 0775, true);
            }

            
            $section = $phpWord->addSection();
            $section->addText("CONTRAT DE STAGE DE FIN DE FORMATION");
            $section->addText("Trainee: " . $trainingRequest->trainee->name);
            $section->addText("National ID: " . $trainingRequest->national_id);

            

            $contractPath = "{$basePath}/contract_de_stage.docx";
            $phpWord->save(storage_path("app/{$contractPath}"));

            Document::updateOrCreate(
                ['training_request_id' => $trainingRequest->id, 'type' => 'contract'],
                ['file_path' => $contractPath]
            );

            
            $phpWord = new \PhpOffice\PhpWord\PhpWord(); 
            $section = $phpWord->addSection();
            $section->addText("FICHE D’APPRECIATION DU STAGIAIRE");
            $section->addText("A REMPLIR PAR LE CORRESPONDANT DE L’ENTREPRISE");

            $evaluationPath = "{$basePath}/Fiche_d'appreciation.docx";
            $phpWord->save(storage_path("app/{$evaluationPath}"));

            Document::updateOrCreate(
                ['training_request_id' => $trainingRequest->id, 'type' => 'evaluation'],
                ['file_path' => $evaluationPath]
            );

            
            $phpWord = new \PhpOffice\PhpWord\PhpWord(); 
            $section = $phpWord->addSection();
            $section->addText("FEUILLE DE REPONSE");

            $responsePath = "{$basePath}/response_de_stage.docx";
            $phpWord->save(storage_path("app/{$responsePath}"));

            Document::updateOrCreate(
                ['training_request_id' => $trainingRequest->id, 'type' => 'response'],
                ['file_path' => $responsePath]
            );
        }catch(\Exception $e){
            return response()->json([
                'message' => 'createion des fichier de stage faild',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function requests()
    {   
        
        try{
            
            $requests = TrainingRequest::where('trainee_id', auth()->id())->with(['trainee', 'documents', 'institute'])->get(); 

            
            $requests->each(function ($request) {
                $request->cv_file = $this->getPublicPath($request->cv_file);
                $request->application_letter_file = $this->getPublicPath($request->application_letter_file);
                $request->national_id_image_front = $this->getPublicPath($request->national_id_image_front);
                $request->national_id_image_back = $this->getPublicPath($request->national_id_image_back);
                if ($request->documents) {
                    $request->documents->each(function ($document) {
                        $document->file_path = $this->getPublicPath($document->file_path);
                    });
                }
            });

            return response()->json($requests);
        } catch (\Exception $e) {
            response()->json([
                'message' => 'Geting',
                'error' => $e->getMessage()
            ]);
        }
    }

    private function getPublicPath($filePath)
    {
        try{
            return $filePath ? str_replace('public/', '', $filePath) : '';
        }catch (\Exception $e) {
            response()->json([
                'message' => 'error in getPublicPath function in TraineeController',
                'error' => $e->getMessage()
            ]);
        }
    }

    
}