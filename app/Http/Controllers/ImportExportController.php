<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feuille;
use App\Models\Feuille_Ligne;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TotalDataExport;

class ImportExportController extends Controller
{
   public function export_data($id)
   {
        $feuille = Feuille::where('code_feuille', $id)->first();
        if (!$feuille) {
            return response()->json(['message' => 'Feuille not found'], 404);
        }

         $all_lignes = Feuille_Ligne::where('code_feuille', $id)->get();
         $mapping = [];
         $total_data = [];
         $tableName = $feuille->table_feuille;
         $feuille_data = DB::table($tableName)->get();


         foreach ($all_lignes as $ligne) {
                $mapping[$ligne->nom_colonne] = $ligne->nom_ligne;
            }
  
            $data_test = [];

            foreach ($feuille_data as $data){

                foreach($data as $cle => $valeur){
                    if($cle != 'id'){
                    if(array_key_exists($cle, $mapping)){
                    $nouvelle_cle = $mapping[$cle];
                    $data_test[$nouvelle_cle] = $valeur;
            
                    }else {
                        $data_test[$cle] = $valeur;
                    }
                }
                }
            $total_data[] = $data_test;

            }
            return Excel::download(new TotalDataExport($total_data), 'feuille_'.$id.'.xlsx');

   }

   public function export_canva($id)
   {
     $feuille = Feuille::where('code_feuille', $id)->first();
        if (!$feuille) {
            return response()->json(['message' => 'Feuille not found'], 404);
        }

         $all_lignes = Feuille_Ligne::where('code_feuille', $id)->get();
         $mapping = [];
         $total_data = [];
         $tableName = $feuille->table_feuille;
         $feuille_data = DB::table($tableName)->get();


         foreach ($all_lignes as $ligne) {
                $mapping[$ligne->nom_colonne] = $ligne->nom_ligne;
            }
  
            $data_test = [];

            foreach ($feuille_data as $data){
           
               foreach($data as $cle => $valeur){
                if($cle != 'id'){
                    if(array_key_exists($cle, $mapping)){
                    $nouvelle_cle = $mapping[$cle];
                    $data_test[$nouvelle_cle] = '';
            
                    }else {
                        $data_test[$cle] = '';
                    }
                }
                }
            $total_data[] = $data_test;
            }
               

            
            return Excel::download(new TotalDataExport($total_data), 'feuille_'.$id.'.xlsx');

   } 
   public function import_data(Request $request)
   {
        $code_feuille = $request->input('code_feuille');
        $feuille = Feuille::where('code_feuille', $code_feuille)->first();
        if (!$feuille) {
            return response()->json(['message' => 'Feuille not found'], 404);
        }

        $file = $request->file('file');
        if (!$file) {
            return response()->json(['message' => 'File not provided'], 400);
        }

        
    $all_lignes = Feuille_Ligne::where('code_feuille', $code_feuille)->get();
    $mapping = [];

    foreach ($all_lignes as $ligne) {
        $mapping[$ligne->nom_ligne] = $ligne->nom_colonne;  // nom visible → nom réel DB
    }

    $tableName = $feuille->table_feuille;

    try {
        $rows = Excel::toArray([], $file)[0]; // on prend la 1ère feuille

        $header = array_shift($rows); // la 1ère ligne = entêtes

        // Transformer les entêtes visibles en noms DB
        $newHeader = [];
        foreach ($header as $entete) {
            $newHeader[] = $mapping[$entete] ?? $entete; // si pas trouvé, on garde
        }

        $dataToInsert = [];

        foreach ($rows as $row) {
            $rowAssoc = [];

            foreach ($row as $index => $value) {
                $colName = $newHeader[$index] ?? null;
                if ($colName) {
                    $rowAssoc[$colName] = $value;
                }
            }

            if (!empty($rowAssoc)) {
                $dataToInsert[] = $rowAssoc;
            }
        }

        // Insérer en base de données
        DB::table($tableName)->insert($dataToInsert);

        return response()->json(['message' => 'Import successful'], 200);

    } catch (\Exception $e) {
        return response()->json(['message' => 'Import failed: ' . $e->getMessage()], 500);
    }

   }

}





