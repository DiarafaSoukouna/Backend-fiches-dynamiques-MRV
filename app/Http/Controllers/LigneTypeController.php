<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ligne_Type;
use Illuminate\Support\Facades\Validator;


class LigneTypeController extends Controller
{
     public function index()
    {
       return response()->json(['Message' => 'Liste des types', 'data' => Ligne_Type::all(), 'statut' => 200]);
    }


    public function store(Request $request)
    {
       
      $validation = Validator::make($request->all(), [

            'valeur_feuille_ligne_type' => 'required|string|max:255',
            'structure_feuille_ligne_type' => 'nullable|string|max:255',
            'date_insertion' => 'nullable|date'

    ]);
    

        if ($validation->fails()) {
            return response()->json(['Message :' => 'Erreur de validation', 'data' => $validation->errors(), 'statut :' => 422], 422);
        }

     $ligne_type = Ligne_Type::create($request->all());

        return response()->json(['Message :' => 'Créé avec succès', 'data' => $ligne_type, 'statut :' => 201], 201);
    }

    public function show($code_feuille_ligne_type)
    {
     $ligne_type = Ligne_Type::find($code_feuille_ligne_type);

        if (!$ligne_type) {
            return response()->json(['Message :' => 'Ligne type non trouvé', 'statut :' => 404], 404);
        }

        return response()->json(['Message' => 'Liste des types', 'data' => Ligne_Type::all(), 'statut' => 200]);
    }

    public function edit($code_feuille_ligne_type)
    {
        $ligne_type = Ligne_Type::find($code_feuille_ligne_type);

        if (!$ligne_type) {
            return response()->json(['Message :' => 'Ligne type non trouvé', 'statut :' => 404], 404);
        }

        return response()->json($ligne_type);
    }
      

    public function update(Request $request, $code_feuille_ligne_type)
    {

     $ligne_type = Ligne_Type::find($code_feuille_ligne_type);
        if (!$ligne_type) {
            return response()->json(['Message :' => 'Ligne type non trouvé', 'statut :' => 404], 404);
        }

        // Validate the request data
       $validation = Validator::make($request->all(), [

            'valeur_feuille_ligne_type' => 'required|string|max:255',
            'structure_feuille_ligne_type' => 'nullable|string|max:255',
            'date_insertion' => 'nullable|date'


    ]);
        if ($validation->fails()) {
            return response()->json(['Message :' => 'Erreur de validation', 'data' => $validation->errors(), 'statut :' => 422], 422);
        }
     $ligne_type->update($request->all());
        return response()->json(['Message :' => 'Mis à jour avec succès', 'data' =>$ligne_type, 'statut :' => 200], 200);
    }

    public function destroy($code_feuille_ligne_type)
    {
     $ligne_type = Ligne_Type::find($code_feuille_ligne_type);
        if (!$ligne_type) {
            return response()->json(['Message :' => 'Ligne type non trouvé', 'statut :' => 404], 404);
        }
     $ligne_type->delete();
        return response()->json(['Message :' => 'Supprimé avec succès', 'statut :' => 200], 200);
    }
}
