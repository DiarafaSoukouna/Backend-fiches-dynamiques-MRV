<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feuille;
use Illuminate\Support\Facades\Validator;
use App\Models\Feuille_Ligne;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FeuilleContentController extends Controller
{
    public function store(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'code_feuille' => 'required',
            'Lignes' => 'required'
            
        ]);

        if ($validator->fails()) {
            return response()->json(['Erreur de validation' => $validator->errors()], 422);
        }

        $lignes = $request->input('Lignes', []);
        if(!isset($lignes)){
            return response()->json(['message' => 'Aucune ligne à ajouter'], 400);
        }
        $code_feuille = $request->input('code_feuille');
        $feuille = Feuille::where('code_feuille', $code_feuille)->first();
        $tableName = $feuille->table_feuille;
        $ligne_decoded = [];

        $all_lignes = Feuille_Ligne::where('code_feuille', $code_feuille)->get();
        $selectCols = [ "date_insertion", "login", "lg", "lt"];
        $lignes_internes = collect($lignes)->only($selectCols);
        $mapping = [];
        
 

        foreach ($all_lignes as $ligne) {
            $mapping[$ligne->nom_ligne] = $ligne->nom_colonne;
        }

        foreach ($lignes as $cle => $valeur) {
            if (array_key_exists($cle, $mapping)) {
                $nouvelle_cle = $mapping[$cle];
                $ligne_decoded[$nouvelle_cle] = $valeur;
            } 
        }
        $ligne_decoded = array_merge($ligne_decoded, ['stat'=>0], $lignes_internes->toArray());

       \DB::table($tableName)->insert($ligne_decoded);


        return response()->json(['message' => 'Lignes ajoutées avec succès', 'statut'  => 201, 'data' => $ligne_decoded], 201);
    }

    public function show($id)

        {
            $feuille = Feuille::where('code_feuille', $id)->first();
            $all_lignes = Feuille_Ligne::where('code_feuille', $id)->get();
            $mapping = [];
            $total_data = [];
            $tableName = $feuille->table_feuille;
    

            foreach ($all_lignes as $ligne) {
                $mapping[$ligne->nom_colonne] = $ligne->nom_ligne;
            }
            $lignes_decoded = [];
            $data_test = [];
            $feuille_data = DB::table($tableName)->get();
            foreach ($feuille_data as $data){

                foreach($data as $cle => $valeur){
                    if(array_key_exists($cle, $mapping)){
                    $nouvelle_cle = $mapping[$cle];
                    $data_test[$nouvelle_cle] = $valeur;
            
                    }else {
                        $data_test[$cle] = $valeur;
                    }
                }
            $total_data[] = $data_test;

            }
            

            return response()->json(['Message'=> 'Liste des données', 'data' =>$total_data, 'statut' => 200]);
        }

    public function update(Request $request, $id)
        {
            $feuille = Feuille::where('code_feuille', $id)->first();
            $all_lignes = Feuille_Ligne::where('code_feuille', $id)->get();
            
            $mapping = [];
            $data = [];
            $tableName = $feuille->table_feuille;
            
            $selectCols = ["date_insertion", "login", "lg", "lt"];
            $lignes_internes = $request->only($selectCols);

            foreach ($all_lignes as $ligne) {
                $mapping[$ligne->nom_ligne] = $ligne->nom_colonne;
            }

            foreach ($request->all() as $cle => $input) {
                if (array_key_exists($cle, $mapping)) {
                    $nouvelle_cle = $mapping[$cle];
                    $data[$nouvelle_cle] = $input;
                }
            }

            $total_data = array_merge($data, $lignes_internes);

            \DB::table($tableName)
                ->where('id', $id) 
                ->update($total_data);

            return response()->json([
                'Message' => 'Liste des données',
                'data' => $total_data,
                'statut' => 200
            ]);
        }
public function validations(Request $request)
{
    $code_feuille = $request->input('code_feuille');
    $ids = $request->input('ids', []);
    
    $feuille = Feuille::where('code_feuille', $code_feuille)->first();

    if (!$feuille) {
        return response()->json([
            'Message' => 'Feuille non trouvée',
            'statut' => 404
        ], 404);
    }

    $tableName = $feuille->table_feuille;

    if (!empty($ids)) {
        \DB::table($tableName)
            ->whereIn('id', $ids)
            ->update(['stat' => 1]);
    }

    return response()->json([
        'Message'=> 'Données validées avec succès',
        'statut'=>200
    ], 200);
}

    public function delete_data(Request $request) 
        {
            $code_feuille = $request->input('code_feuille');
            $ids = $request->input('ids', []);
            
            $feuille = Feuille::where('code_feuille', $code_feuille)->first();

            if (!$feuille) {
                return response()->json([
                    'Message' => 'Feuille non trouvée',
                    'statut' => 404
                ], 404);
            }

            $tableName = $feuille->table_feuille;
            $id_non = [];
            $id_oui = [];

            foreach ($ids as $id) {
                $data = \DB::table($tableName)->where('id', $id)->first();

                if (isset($data)) {
                    $id_oui[] = $id;
                } else {
                    $id_non[] = $id;
                }
            }

         
            if (!empty($id_oui)) {
                \DB::table($tableName)->whereIn('id', $id_oui)->delete();
            }else{
                return response()->json(['Message' => 'Pas de ligne trouvées pour la suppression', 'statut' => 404], 404);
            }

            $data = [];
            if (!empty($id_non)) {
                $data['id_non_trouves'] = $id_non;
            }

            return response()->json([
                'Message' => 'Suppression terminée',
                'statut' => 'success',
                'data' => $data
            ], 200);
        }
}
