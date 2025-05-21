<?php
namespace App\Http\Controllers;

use App\Models\TrainingRequest;
use App\Models\Appreciation;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\PhpWord;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

class AppreciationController extends Controller
{
    public function submiteAppreciation(Request $request)
    {
        try {
            // Check if user is authenticated
            if (!Auth::check()) {
                return response()->json(['error' => 'يجب تسجيل الدخول أولاً'], 401);
            }

            // Check user role
            if (Auth::user()->role !== 'municipality') {
                return response()->json(['error' => 'غير مصرح لك بإنشاء تقييم'], 403);
            }

            // Validate input data
            $validatedData = $request->validate([
                'training_request_id' => 'required|integer|exists:training_requests,id',
                'raison_sociale_de_lentreprise' => 'required|string|max:255',
                'nom_du_responsable_du_stage' => 'required|string|max:255',
                'fonction' => 'required|string|max:255',
                'nom_du_stagiaire' => 'required|string|max:255',
                'etablissement' => 'required|string|max:255',
                'spécialité' => 'required|string|max:255',
                'période_du_stage_au' => 'required|date',
                'période_du_stage_de' => 'required|date|before_or_equal:période_du_stage_au',
                'ponctualite_assiduite' => 'required|in:TB,B,AB,P,INS',
                'ponctualite_assiduite_observation' => 'nullable|string|max:1000',
                'initiative' => 'required|in:TB,B,AB,P,INS',
                'initiative_observation' => 'nullable|string|max:1000',
                'connaissances_professionnaelles' => 'required|in:TB,B,AB,P,INS',
                'connaissances_professionnaelles_observation' => 'nullable|string|max:1000',
                'connaissances_des_equipe_utilisees' => 'required|in:TB,B,AB,P,INS',
                'connaissances_des_equipe_utilisees_observation' => 'nullable|string|max:1000',
                'qualite_des_travaux_realises' => 'required|in:TB,B,AB,P,INS',
                'qualite_des_travaux_realises_observation' => 'nullable|string|max:1000',
                'rapidite' => 'required|in:TB,B,AB,P,INS',
                'rapidite_observation' => 'nullable|string|max:1000',
                'ordre_methode_proprete' => 'required|in:TB,B,AB,P,INS',
                'ordre_methode_proprete_observation' => 'nullable|string|max:1000',
                'capacite_dadaptation' => 'required|in:TB,B,AB,P,INS',
                'capacite_dadaptation_observation' => 'nullable|string|max:1000',
                'appreciation_globale_sur_le_stagaire' => 'required|string|max:1000',
            ]);

            // Check if training request exists and is completed
            $trainingRequest = TrainingRequest::findOrFail($validatedData['training_request_id']);
            if ($trainingRequest->status !== 'completed') {
                return response()->json(['error' => 'لا يمكن تقييم طلب لم يتم قبوله بعد'], 400);
            }

            // Check if appreciation already exists
            if ($trainingRequest->appreciation) {
                return response()->json(['error' => 'هذا الطلب لديه تقييم بالفعل'], 400);
            }

            // Create appreciation
            $appreciation = Appreciation::create($validatedData);

            // Generate documents
            if ($appreciation) {
                $this->generateDocuments($trainingRequest, $appreciation);
            }

            return response()->json(['message' => 'تم إنشاء التقييم بنجاح', 'appreciation' => $appreciation], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'فشل إنشاء التقييم', 'error' => $e->getMessage()], 500);
        }
    }

    // private function generateDocuments($trainingRequest, $appreciation)
    // {
    //     try {
    //         $folderName = str_replace(' ', '_', $trainingRequest->trainee->name) . '_' . $trainingRequest->national_id;
    //         $basePath = "public/trainee_files/{$folderName}";
    //         $phpWord = new PhpWord();

    //         // Create directory if it doesn't exist
    //         $directory = storage_path("app/{$basePath}");
    //         if (!file_exists($directory)) {
    //             mkdir($directory, 0775, true);
    //         }

    //         // Create appreciation.docx
    //         $section = $phpWord->addSection();
    //         $section->addText("                                  FICHE D’APPRECIATION DU STAGIAIRE");
    //         $section->addText("                             A REMPLIR PAR LE CORRESPONDANT DE L’ENTREPRISE");
    //         $section->addText("                                                                   ");
    //         $section->addText("                                                                   ");
    //         $section->addText("Raison sociale de l’entreprise : {$appreciation->raison_sociale_de_lentreprise}");
    //         $section->addText("Nom du responsable du stage : {$appreciation->nom_du_responsable_du_stage}");
    //         $section->addText("Fonction : {$appreciation->fonction}");
    //         $section->addText("                                                                   ");
    //         $section->addText("                                                                   ");
    //         $section->addText("Nom du stagiaire : {$appreciation->nom_du_stagiaire}");
    //         $section->addText("Etablissement : {$appreciation->etablissement}            Spécialité : {$appreciation->spécialité}");
    //         $section->addText("Période du stage : du {$appreciation->période_du_stage_de} au {$appreciation->période_du_stage_au}");
    //         $section->addText("                                                                   ");
    //         $section->addText("                                                                   ");
    //         $section->addText("CRITERES D’APPRECIATIONS TB | B | AB | P | INS | OBSERVATIONS");
    //         $section->addText("                                                                   ");
    //         $section->addText("PONCTUALITE - ASSIDUITE : {$appreciation->ponctualite_assiduite} OBSERVATIONS : {($appreciation->ponctualite_assiduite_observation) ? $appreciation->ponctualite_assiduite_observation : '-'}");
    //         $section->addText("                                                                   ");
    //         $section->addText("INITIATIVE : {$appreciation->initiative} OBSERVATIONS : {($appreciation->initiative_observation) ? $appreciation->initiative_observation : '-'}");
    //         $section->addText("                                                                   ");
    //         $section->addText("CONNAISSANCES PROFESSIONNELLES : {$appreciation->connaissances_professionnaelles} OBSERVATIONS : {($appreciation->connaissances_professionnaelles_observation) ? $appreciation->connaissances_professionnaelles_observation : '-'}");
    //         $section->addText("                                                                   ");
    //         $section->addText("CONNAISSANCES DES EQUIP. UTILISEES : {$appreciation->connaissances_des_equipe_utilisees} OBSERVATIONS : {($appreciation->connaissances_des_equipe_utilisees_observation) ? $appreciation->connaissances_des_equipe_utilisees_observation :'-'}");
    //         $section->addText("                                                                   ");
    //         $section->addText("QUALITE DES TRAVAUX REALISES : {$appreciation->qualite_des_travaux_realises} OBSERVATIONS : {($appreciation->qualite_des_travaux_realises_observation) ? $appreciation->qualite_des_travaux_realises_observation : '-'}");
    //         $section->addText("                                                                   ");
    //         $section->addText("RAPIDITE : {$appreciation->rapidite} OBSERVATIONS : {($appreciation->rapidite_observation) ? $appreciation->rapidite_observation : '-'}");
    //         $section->addText("                                                                   ");
    //         $section->addText("ORDRE – METHODE – PROPRETE : {$appreciation->ordre_methode_proprete} OBSERVATIONS : {($appreciation->ordre_methode_proprete_observation) ? $appreciation->ordre_methode_proprete_observation : '-'}");
    //         $section->addText("                                                                   ");
    //         $section->addText("CAPACITE D’ADAPTATION : {$appreciation->capacite_dadaptation} OBSERVATIONS : {($appreciation->capacite_dadaptation_observation) ? $appreciation->capacite_dadaptation_observation : '-'}");
    //         $section->addText("_____________________________________________________________________________");
    //         $section->addText("APPRECIATION GLOBALE SUR LE STAGIAIRE : {$appreciation->appreciation_globale_sur_le_stagaire}");
    //         $section->addText("                                                                   ");
    //         $section->addText("                                                                   ");
    //         $section->addText("                                                 Signature du Responsable :");
    //         $section->addText("                                                                   ");
    //         $section->addText("                                                                   ");
    //         $section->addText("                                                                   ");
    //         $section->addText("          Institut Spécialisé de Technologie                               BP 61    Route de Rabat  Larache ");
    //         $section->addText("                Appliquée LARACHE                                              Tél & Fax : 0539 91 26 46 ");

    //         $responsePath = "{$basePath}/appreciation.docx";
    //         $phpWord->save(storage_path("app/{$responsePath}"));

    //         // Store document in documents table
    //         Document::updateOrCreate(
    //             ['training_request_id' => $trainingRequest->id, 'type' => 'evaluation'],
    //             ['file_path' => $responsePath]
    //         );

            

    //         return true;
    //     } catch (\Exception $e) {
    //         throw new \Exception('فشل إنشاء ملفات التدريب: ' . $e->getMessage());
    //     }
    // }



    private function generateDocuments($trainingRequest, $appreciation)
{
    try {
        $folderName = str_replace(' ', '_', $trainingRequest->trainee->name) . '_' . $trainingRequest->national_id;
        $basePath = "public/trainee_files/{$folderName}";
        $phpWord = new PhpWord();

        // Create directory if it doesn't exist
        $directory = storage_path("app/{$basePath}");
        if (!file_exists($directory)) {
            mkdir($directory, 0775, true);
        }

        // إعداد قيم الملاحظات مسبقًا
        $ponctualiteObservation = $appreciation->ponctualite_assiduite_observation ? $appreciation->ponctualite_assiduite_observation : '-';
        $initiativeObservation = $appreciation->initiative_observation ? $appreciation->initiative_observation : '-';
        $connaissancesObservation = $appreciation->connaissances_professionnaelles_observation ? $appreciation->connaissances_professionnaelles_observation : '-';
        $equipObservation = $appreciation->connaissances_des_equipe_utilisees_observation ? $appreciation->connaissances_des_equipe_utilisees_observation : '-';
        $qualiteObservation = $appreciation->qualite_des_travaux_realises_observation ? $appreciation->qualite_des_travaux_realises_observation : '-';
        $rapiditeObservation = $appreciation->rapidite_observation ? $appreciation->rapidite_observation : '-';
        $ordreObservation = $appreciation->ordre_methode_proprete_observation ? $appreciation->ordre_methode_proprete_observation : '-';
        $adaptationObservation = $appreciation->capacite_dadaptation_observation ? $appreciation->capacite_dadaptation_observation : '-';

        // Create appreciation.docx
        $section = $phpWord->addSection();
        $section->addText("                                  FICHE D’APPRECIATION DU STAGIAIRE");
        $section->addText("                             A REMPLIR PAR LE CORRESPONDANT DE L’ENTREPRISE");
        $section->addText("                                                                   ");
        $section->addText("                                                                   ");
        $section->addText("Raison sociale de l’entreprise : {$appreciation->raison_sociale_de_lentreprise}");
        $section->addText("Nom du responsable du stage : {$appreciation->nom_du_responsable_du_stage}");
        $section->addText("Fonction : {$appreciation->fonction}");
        $section->addText("                                                                   ");
        $section->addText("                                                                   ");
        $section->addText("Nom du stagiaire : {$appreciation->nom_du_stagiaire}");
        $section->addText("Etablissement : {$appreciation->etablissement}            Spécialité : {$appreciation->spécialité}");
        $section->addText("Période du stage : du {$appreciation->période_du_stage_de} au {$appreciation->période_du_stage_au}");
        $section->addText("                                                                   ");
        $section->addText("                                                                   ");
        $section->addText("CRITERES D’APPRECIATIONS TB | B | AB | P | INS | OBSERVATIONS");
        $section->addText("                                                                   ");
        $section->addText("PONCTUALITE - ASSIDUITE : {$appreciation->ponctualite_assiduite} OBSERVATIONS : {$ponctualiteObservation}");
        $section->addText("                                                                   ");
        $section->addText("INITIATIVE : {$appreciation->initiative} OBSERVATIONS : {$initiativeObservation}");
        $section->addText("                                                                   ");
        $section->addText("CONNAISSANCES PROFESSIONNELLES : {$appreciation->connaissances_professionnaelles} OBSERVATIONS : {$connaissancesObservation}");
        $section->addText("                                                                   ");
        $section->addText("CONNAISSANCES DES EQUIP. UTILISEES : {$appreciation->connaissances_des_equipe_utilisees} OBSERVATIONS : {$equipObservation}");
        $section->addText("                                                                   ");
        $section->addText("QUALITE DES TRAVAUX REALISES : {$appreciation->qualite_des_travaux_realises} OBSERVATIONS : {$qualiteObservation}");
        $section->addText("                                                                   ");
        $section->addText("RAPIDITE : {$appreciation->rapidite} OBSERVATIONS : {$rapiditeObservation}");
        $section->addText("                                                                   ");
        $section->addText("ORDRE – METHODE – PROPRETE : {$appreciation->ordre_methode_proprete} OBSERVATIONS : {$ordreObservation}");
        $section->addText("                                                                   ");
        $section->addText("CAPACITE D’ADAPTATION : {$appreciation->capacite_dadaptation} OBSERVATIONS : {$adaptationObservation}");
        $section->addText("_____________________________________________________________________________");
        $section->addText("APPRECIATION GLOBALE SUR LE STAGIAIRE : {$appreciation->appreciation_globale_sur_le_stagaire}");
        $section->addText("                                                                   ");
        $section->addText("                                                                   ");
        $section->addText("                                                 Signature du Responsable :");
        $section->addText("                                                                   ");
        $section->addText("                                                                   ");
        $section->addText("                                                                   ");
        $section->addText("          Institut Spécialisé de Technologie                               BP 61    Route de Rabat  Larache ");
        $section->addText("                Appliquée LARACHE                                              Tél & Fax : 0539 91 26 46 ");

        $responsePath = "{$basePath}/appreciation.docx";
        $phpWord->save(storage_path("app/{$responsePath}"));

        // Store document in documents table
        Document::updateOrCreate(
            ['training_request_id' => $trainingRequest->id, 'type' => 'evaluation'],
            ['file_path' => $responsePath]
        );

        return true;
    } catch (\Exception $e) {
        throw new \Exception('فشل إنشاء ملفات التدريب: ' . $e->getMessage());
    }
}

   
}