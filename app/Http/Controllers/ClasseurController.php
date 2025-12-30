<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Classeur;

class ClasseurController extends Controller
{
       public function index()
    {
       return response()->json(['Message' => 'Liste des classeurs', 'data' => Classeur::all(), 'statut' => 200]);
    }


    public function store(Request $request)
    {
       
      $validation = Validator::make($request->all(), [

            'libelle_classeur' => 'required|string|max:255',
            'note_classeur' => 'nullable|string',
            'couleur_classeur' => 'nullable|string|max:50',
            'id_projet' => 'nullable|integer',
            'date_insertion' => 'nullable|date'

    ]);
    

        if ($validation->fails()) {
            return response()->json(['Message :' => 'Erreur de validation', 'data' => $validation->errors(), 'statut :' => 422], 422);
        }

     $classeur = Classeur::create($request->all());

        return response()->json(['Message :' => 'Créé avec succès', 'data' => $classeur, 'statut :' => 201], 201);
    }

    public function show($id)
    {
     $classeur = Classeur::find($id);

        if (!$classeur) {
            return response()->json(['Message :' => 'Classeur non trouvé', 'statut :' => 404], 404);
        }

        return response()->json(['Message' => 'Liste des classeurs', 'data' => Classeur::all(), 'statut' => 200]);
    }
      

    public function update(Request $request, $code_classeur)
    {

     $classeur = Classeur::find($code_classeur);
        if (!$classeur) {
            return response()->json(['Message :' => 'Classeur non trouvé', 'statut :' => 404], 404);
        }

        // Validate the request data
       $validation = Validator::make($request->all(), [

            'libelle_classeur' => 'required|string|max:255',
            'note_classeur' => 'nullable|string',
            'couleur_classeur' => 'nullable|string|max:50',
            'id_projet' => 'nullable|integer',
            'date_insertion' => 'nullable|date'


    ]);
        if ($validation->fails()) {
            return response()->json(['Message :' => 'Erreur de validation', 'data' => $validation->errors(), 'statut :' => 422], 422);
        }
     $classeur->update($request->all());
        return response()->json(['Message :' => 'Mis à jour avec succès', 'data' =>$classeur, 'statut :' => 200], 200);
    }

    public function destroy($id)
    {
     $classeur = Classeur::find($id);
        if (!$classeur) {
            return response()->json(['Message :' => 'Classeur non trouvé', 'statut :' => 404], 404);
        }
     $classeur->delete();
        return response()->json(['Message :' => 'Supprimé avec succès', 'statut :' => 200], 200);
    }
}
