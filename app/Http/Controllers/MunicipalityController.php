<?php
namespace App\Http\Controllers;

use App\Models\TrainingRequest;
use App\Models\Document;
use Illuminate\Http\Request;
use App\Models\User;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Style\Language;
use Illuminate\Http\Response;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class MunicipalityController extends Controller
{
    public function requests()
    {
        try {
            $user = auth()->user();
            
            $requests = TrainingRequest::where('commune_id', $user->id)
            ->whereNotNull('institute_id')
            ->with(['trainee', 'institute','documents'])
            ->get();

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
                'status' => 'required|in:accepted,rejected,completed',
                
                'responsble' => 'required|string',
                'company_name' =>'required|string',
                'company_activity' =>'required|string',
                'company_address'=>'required|string',
                'company_phone'=>'required|string',
            ]);
            
            $trainingRequest = TrainingRequest::findOrFail($id);
            $trainingRequest->update([
                'status' => $request->status,
                'responsble' => $request->responsble,
                'company_name' => $request->company_name,
                'company_activity' => $request->company_activity,
                'company_address' => $request->company_address,
                'company_phone' => $request->company_phone,
            ]);

            
    
            

            // $target_trainee = User::where('id', $trainingRequest->trainee_id)->first();
            if($request->status === 'accepted'){
                $this->generateDocuments($trainingRequest,$request->signature);
            }
            return response()->json(['message' => 'Request processed', 'sin' => $request->signature]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'accepte demande faild',
                'error' => $e->getMessage()
            ]);
        }
    }

    private function generateDocuments($trainingRequest,$signature)
    {
        try {
            $folderName = str_replace(' ', '_',  $trainingRequest->trainee->name) . '_' . $trainingRequest->national_id;
            $basePath = "public/trainee_files/{$folderName}"; 
            $phpWord = new \PhpOffice\PhpWord\PhpWord();

            $commune_user = User::where('id',auth()->id())->first();

            $directory = storage_path("app/{$basePath}");
            if (!file_exists($directory)) {
                mkdir($directory, 0775, true);
            }

            // CREATION DE CONTRAT.DOCX
            $section = $phpWord->addSection();
            $section->addText("                                  CONTRAT DE STAGE DE FIN DE FORMATION");
            $section->addText("                                                                   ");
            $section->addText("                                                                   ");
            $section->addText("Filière : TS Développement Digital option ". $trainingRequest->specialty);
            $section->addText("                                                                   ");
            $section->addText("                                                                   ");
            $section->addText("Conformément à la législation marocaine du travail en vigueur et dans le cadre de la politique d’adaptation de la formation professionnelle aux éxigences du marché d’emploi.");
            $section->addText("                                                                   ");
            $section->addText("Il a été arrêté et convenu ce qui suit : ");
            $section->addText("                                                                   ");
            $section->addText("Article 1 : ");
            $section->addText("                                                                   ");
            $section->addText("L’entreprise COMMUNE de LARACHE. ");
            $section->addText("                                                                   ");
            $section->addText("représentée par : Mr. " . $trainingRequest->responsble);
            $section->addText("                                                                   ");
            $section->addText("Accépte d’accueillir le stagiaire ".$trainingRequest->trainee->name." " . $trainingRequest->national_id ." Pendant la période de stage pratique qu’il sera appelé à effectuer à l’entreprise. ");
            $section->addText("                                                                   ");
            $section->addText("Article 2 : ");
            $section->addText("                                                                   ");
            $section->addText("L’entreprise participe à la formation du stagiaire en lui confiant les taches et les travaux lui permettant l’acquisition du métier.");
            $section->addText("                                                                   ");
            $section->addText("Article 3 : ");
            $section->addText("                                                                   ");
            $section->addText(" La durée du stage est du 02/04/2025 au 26/04/2025, le suivi du stagiaire est assuré par un tuteur désigné par l’entreprise et un encadrant désigné par l’EFP. ");
            $section->addText("                                                                   ");
            $section->addText("Article 4 : ");
            $section->addText("                                                                   ");
            $section->addText("Durant la durée du stage ,l’entreprise peut octoyer une indémnité à fixer en commun accord entre le Chef de l’entreprise et le stagiaire .");
            $section->addText("                                                                   ");
            $section->addText("Article 5 : ");
            $section->addText("                                                                   ");
            $section->addText("Le stagiaire est tenu de respecter scrupuleusement les règles intérieures de l’entreprise , notamment l’horaire du travail, l’assiduité et les normes de sécurité.");
            $section->addText("                                                                   ");
            $section->addText("Article 6 : ");
            $section->addText("                                                                   ");
            $section->addText(" Pendant la période du stage, l’OFPPT assure le stagiaire contre les risques d’accident de travail auprès de la compagnie SAHAM ASSURANCE sous le N° de police 0705220000329. ");
            $section->addText("                                                                   ");
            setlocale(LC_TIME, 'fr_FR.UTF-8');
            $section->addText("                                                                   ");
            $date = strtoupper(strftime('%d %b %Y'));
            $section->addText("                                                                   ");
            $section->addText("                                  Fait en trois exemplaires à Larache le " . $date. " .");
            $section->addText("                                                                   ");
            $section->addText("                                             Signatures :");
            $section->addText("                                                                   ");
            $section->addText("L’entreprise                                            Le stagiaire                                           Le directeur");
            $section->addText("                                                                   ");
            $section->addText("DJJOIDJ43KIU32CR3KJNV9NR7R32NUR0ENMBV                                    DJJOIDJ43KIU32CR3KJNV9NR7R32NUR0ENMBV                                 DJJOIDJ43KIU32CR3KJNV9NR7R32NUR0ENMBV");
            $section->addText("                                                                   ");
            $section->addText("          Institut Spécialisé  de Technologie                               BP 61    Route de Rabat  Larache ");
            $section->addText("                Appliquée  LARACHE                                              Tél & Fax  :  0539 91 26 46 ");

            $contractPath = "{$basePath}/contract_de_stage.docx";
            $phpWord->save(storage_path("app/{$contractPath}"));

            Document::updateOrCreate(
                ['training_request_id' => $trainingRequest->id, 'type' => 'contract'],
                ['file_path' => $contractPath],
                ['signature' => $signature]
            );

            

            

            // CREATION DE REPOSNSE.FOCX
            $phpWord = new \PhpOffice\PhpWord\PhpWord(); 
            $section = $phpWord->addSection();
            $section->addText("                                  FEUILLE DE REPONSE");
            $section->addText("                                  « ACCORD DE STAGE »");
            $section->addText("                                                                   ");
            $section->addText("                                                                   ");
            $section->addText("Nom de l’entreprise : COMMUNE DE LARACHE");
            $section->addText("Nom du responsable du stage : ". $trainingRequest->responsble);
            $section->addText("Activité de l’entreprise : ". $trainingRequest->company_activity);
            $section->addText("Adresse de l’entreprise : ". $trainingRequest->company_address);
            $section->addText("Adresse de l’entreprise : ". $trainingRequest->company_address);
            $section->addText("N° de téléphone : ". $trainingRequest->company_phone);
            $section->addText("Nom du responsable du stage :  ". $trainingRequest->responsble);
            $section->addText("Après accord, Monsieur le Directeur, nous vous demandons de bien vouloir nous faire retourner ce document en précisant le nombre de stagiaires que vous désirez accepter dans votre entreprise.");
            $section->addText("NIVEAU : Technicien Spécialisé");
            $section->addText("                                                                   ");
            $section->addText("                                                                   ");
            $section->addText("Spécialités dispensées	  Période	   Noms des stagiaires à admettre");
            $section->addText("______________________________________________________________________");
            $section->addText("TS ".$trainingRequest->specialty."	Du ".$trainingRequest->start_date." au ". $trainingRequest->end_date."	" . $trainingRequest->name. " (".$trainingRequest->national_id.")");
            $section->addText("Cachet et visa du Responsable");
            $section->addText("                                                                   ");
            $section->addText("                                                                   ");
            $section->addText("          Institut Spécialisé  de Technologie                               BP 61    Route de Rabat  Larache ");
            $section->addText("                Appliquée  LARACHE                                              Tél & Fax  :  0539 91 26 46 ");
            $responsePath = "{$basePath}/response_de_stage.docx";
            
            $phpWord->save(storage_path("app/{$responsePath}"));

            Document::updateOrCreate(
                ['training_request_id' => $trainingRequest->id, 'type' => 'response'],
                ['file_path' => $responsePath],
                ['signature' => $signature]
            );


            // $documents = $trainingRequest->documents;
            // foreach ($documents as $document) {
            //     $document->updateOrCreate();
            // }

            

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'createion des fichier de stage faild',
                'error' => $e->getMessage()
            ]);
        }
    }



    public function rejectRequest(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:accepted,rejected,completed',
                
            ]);
            
            $trainingRequest = TrainingRequest::findOrFail($id);
            $trainingRequest->update([
                'status' => $request->status,
            ]);

            
                
            return response()->json(['message' => 'Request processed', 'sin' => $request->signature]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'accepte demande faild',
                'error' => $e->getMessage()
            ]);
        }
    }

    
}