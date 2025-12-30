<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feuille_Ligne;
use Illuminate\Support\Facades\Validator;

class FeuilleLigneController extends Controller
{
    public function index()
    {
        return response()->json([
            'Message' => 'Liste des lignes de la feuille',
            'data' => Feuille_Ligne::all(),
            'status' => 200
        ]);
    }

    public function updateColumns(Request $request)
    {
          $validation = Validator::make($request->all(), [
                'colonnes' => 'array',
                'colonnes.*.code_feuille_ligne' => 'required|integer',
                'colonnes.*.nom_ligne'     => 'required|string|max:255',
                'colonnes.*.libelle_ligne' => 'required|string|max:255',
                'colonnes.*.type_ligne'   => 'required|string|max:255',
                'colonnes.*.afficher' => 'required|in:Oui,Non',
                'colonnes.*.requis' => 'required|in:Oui,Non',
                'colonnes.*.mobile' => 'required|in:Oui,Non',
                'colonnes.*.formulaire' => 'nullable|integer',
                'colonnes.*.nom_colonne' => 'required|string|max:255',
                'colonnes.*.rang'        => 'nullable|integer',
                'colonnes.*.options_ligne'        => 'nullable|string',
                'colonnes.*.date_insertion' => 'nullable|date'
            ]);
            if ($validation->fails()) {
                return response()->json(['Message' => 'Erreur de validation', 'errors' => $validation->errors()], 422);
            }

        $colonnes = $request->input('colonnes', []);
        $code_feuille = $request->input('code_feuille', null);
        $all_lignes =[];
        foreach($colonnes as $colonne) {
          $ligne = Feuille_Ligne::find($colonne['code_feuille_ligne']);
            if (!$ligne) {
                return response()->json(['Message' => 'Ligne non trouvée'], 404);
            }
            $ligne->update($colonne);
            $all_lignes[] = $ligne;
        }

        return response()->json([
            'Message' => 'Ligne mise à jour avec succès',
            'data' => $all_lignes,
            'status' => 200
        ]);
       
    }

    public function update(Request $request)
    {
       
    }
    public function updateRange(Request $request)
    {
           $validation = Validator::make($request->all(), [
            'colonnes' => 'required|array',
            'colonnes.*.code_feuille_ligne' => 'required|integer|exists:t_feuille_lignes,code_feuille_ligne',
            'colonnes.*.rang' => 'required|integer'
        ]);

        if ($validation->fails()) {
            return response()->json(['Message' => 'Erreur de validation', 'errors' => $validation->errors()], 422);
        }
        $colonnes = $request->input('colonnes', []);

        foreach($colonnes as $colonne) {

            Feuille_Ligne::where('code_feuille_ligne', $colonne['code_feuille_ligne'])
                ->update(['rang' => $colonne['rang']]);
        }

        return response()->json([
            'Message' => 'Rangs mis à jour avec succès',
            'status' => 200
        ]);
    }
    public function show($id)
    {
        $ligne = Feuille_Ligne::find($id);
        if (!$ligne) {
            return response()->json(['Message' => 'Ligne non trouvée'], 404);
        }

        return response()->json([
            'Message' => 'Détails de la ligne',
            'data' => $ligne,
            'status' => 200
        ]);
    }
    
    public function colonnesbyfeuille($id)
    {
        $lignes = Feuille_Ligne::where('code_feuille', $id)->get();
        if ($lignes->isEmpty()) {
            return response()->json(['Message' => 'Aucune ligne trouvée pour cette feuille'], 404);
        }

        return response()->json([
            'Message' => 'Lignes de la feuille',
            'data' => $lignes,
            'status' => 200
        ]);
    }
    public function destroy($id)
    {
        // Logique pour supprimer une ligne de feuille
        return response()->json([
            'Message' => 'Ligne supprimée avec succès',
            'status' => 204
        ]);
    }
}
