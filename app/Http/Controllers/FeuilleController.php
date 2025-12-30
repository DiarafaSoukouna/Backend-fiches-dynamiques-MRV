<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feuille;
use Illuminate\Support\Facades\Validator;
use App\Models\Feuille_Ligne;

class FeuilleController extends Controller
{
     public function index()
     {
     
         $feuilles = Feuille::all();
         return response()->json([
             'Message' => 'Liste des feuilles',
             'data' => $feuilles,
             'status' => 200
         ]);
     }



     public function store(Request $request)
        {
            // 1. Validation
            $validation = Validator::make($request->all(), [
                'code_classeur'   => 'required|integer',
                'nom_feuille'     => 'required|string|max:255',
                'libelle_feuille' => 'nullable|string|max:255',
                'nb_ligne_impr'   => 'nullable|integer',
                'icone'           => 'nullable|string|max:50',
                'note'            => 'nullable|string|max:500',
                'source_donnees'  => 'nullable|string|max:255',
                'statut'          => 'nullable|boolean',
                'date_insertion'  => 'nullable|date',
                'colonnes' => 'array',
                'colonnes.*.type_ligne' => 'required|string',
                'colonnes.*.libelle_ligne' => 'required|string',
            ]);
            if ($validation->fails()) {
                return response()->json(['Message' => 'Erreur de validation', 'errors' => $validation->errors()], 422);
            }

            // 2. Récupérer les champs primaires et les colonnes
            $champsPrimaires = $request->only([
                'code_classeur', 'nom_feuille', 'libelle_feuille',
                'nb_ligne_impr', 'icone', 'note',
                'source_donnees', 'statut', 'date_insertion'
            ]);
            $colonnes = $request->input('colonnes', []); // array de définitions de colonnes

            // 3. Créer dynamiquement la table avec SQL brut
            $timestamp = time();
            $tableName = 't_' . $timestamp . '_' . uniqid();
            $sql = "CREATE TABLE $tableName (
                id SERIAL PRIMARY KEY,
                stat VARCHAR(255),
                date_insertion DATE,
                login VARCHAR(255),
                lg VARCHAR(255),
                lt VARCHAR(255)";
                foreach ($colonnes as $i => $col) {
                    
                    if (!isset($col['type_ligne']) || !is_string($col['type_ligne'])) {

                         throw new \Exception("Invalid or missing 'type_ligne' for column {$i}");
                    }
                   $validTypes = ['TEXT', 'INTEGER', 'DOUBLE PRECISION', 'DATE', 'TIMESTAMP'];
                    if (in_array(strtoupper($col['type_ligne']), $validTypes)) {
                       $type = strtoupper($col['type_ligne']);
                    } else {
                        $type = 'TEXT'; 
                    }
                    $sql .= ", col{$i} $type";
                }
            $sql .= ");";
            \DB::statement($sql); 
            // 4. Créer la vue associée
            $viewName = str_replace('t_', 'v_', $tableName);
            $selectCols = "id AS id, stat AS stat, date_insertion AS date_insertion, login AS login, lg AS lg, lt AS lt";
            foreach ($colonnes as $i => $col) {
                $selectCols .= ", col{$i} AS col{$i}";
            }
            $viewSql = "CREATE VIEW $viewName AS SELECT $selectCols FROM $tableName;";
            \DB::statement($viewSql);

            // 5. Enregistrer la feuille avec le nom de table et le SQL de structure
            $champsPrimaires['table_feuille']   = $tableName;
            $champsPrimaires['structure_table'] = $sql;
            $champsPrimaires['structure_view']  = $viewSql;
            $feuille = Feuille::create($champsPrimaires);

            // 6. Insérer les colonnes dans Feuille_Ligne (une entrée par élément du tableau)
            $code_feuille = $feuille->code_feuille;
            foreach ($colonnes as $i => $colData) {
                $colData['nom_colonne'] = 'col' . $i; // Add the column name to the data
                Feuille_Ligne::create(array_merge($colData, ['code_feuille' => $code_feuille]));
            }

            // 7. Réponse réussie
            return response()->json([
                'Message' => 'Feuille créée avec succès',
                'data'    => $feuille,
                'status'  => 201
            ], 201);
        }
     

        public function show($id)
        {
            $feuille = Feuille::find($id);
            if (!$feuille) {
                return response()->json(['Message' => 'Feuille non trouvée'], 404);
            }

            return response()->json([
                'Message' => 'Détails de la feuille',
                'data' => $feuille,
                'status' => 200
            ]);
        }

    public function update(Request $request, $id)
    {
         $validation = Validator::make($request->all(), [
                'code_classeur'   => 'required|integer',
                'nom_feuille'     => 'required|string|max:255',
                'libelle_feuille' => 'nullable|string|max:255',
                'nb_ligne_impr'   => 'nullable|integer',
                'icone'           => 'nullable|string|max:50',
                'note'            => 'nullable|string|max:500',
                'source_donnees'  => 'nullable|string|max:255',
                'statut'          => 'nullable|boolean',
                'date_insertion'  => 'nullable|date'
            ]);
            if ($validation->fails()) {
                return response()->json(['Message' => 'Erreur de validation', 'errors' => $validation->errors()], 422);
            }

        $feuille = Feuille::find($id);
        if (!$feuille) {
            return response()->json(['Message' => 'Feuille non trouvée'], 404); 
        }

        $feuille->update($request->all());

        return response()->json([
            'Message' => 'Feuille mise à jour avec succès',
            'data'    => $feuille,
            'status'  => 200
        ], 200);
    }

   public function addColumns(Request $request)
{
    // 1. Validation
    $validation = Validator::make($request->all(), [
        'code_feuille' => 'required|integer',
        'colonnes' => 'required|array',
        'colonnes.*.nom_ligne' => 'required|string|max:255',
        'colonnes.*.libelle_ligne' => 'required|string|max:255',
        'colonnes.*.type_ligne' => 'required|string|max:255',
        'colonnes.*.afficher' => 'required|in:Oui,Non',
        'colonnes.*.requis' => 'required|in:Oui,Non',
        'colonnes.*.mobile' => 'required|in:Oui,Non',
        'colonnes.*.formulaire' => 'required|integer',
        'colonnes.*.rang' => 'nullable|integer',
        'colonnes.*.options_ligne'  => 'nullable|string',

    ]);

    if ($validation->fails()) {
        return response()->json(['Message' => 'Erreur de validation', 'errors' => $validation->errors()], 422);
    }

    // 2. Vérifier que la feuille existe
    $feuille = Feuille::find($request->input('code_feuille'));
    if (!$feuille) {
        return response()->json(['Message' => 'Feuille non trouvée'], 404);
    }
    // $feuille_lignes = Feuille_Ligne::where('code_feuille', $feuille->code_feuille)->get();
    // if ($request-> input('colonnes*.rang') exists in $feuille_lignes) {
    //     return response()->json(['Message' => 'Rang de colonne déjà utilisé'], 422);
       
    // }
    $tableName = $feuille->table_feuille;
    $colonnes = $request->input('colonnes', []);

    // 3. Déterminer le dernier index de colonne existant (ex: col0, col1, col2 → 2)
    $columnsInfo = \DB::select("SELECT column_name FROM information_schema.columns WHERE table_name = ?", [$tableName]);
    $lastIndex = -1;

    foreach ($columnsInfo as $column) {
        if (preg_match('/^col(\d+)$/', $column->column_name, $matches)) {
            $index = (int)$matches[1];
            if ($index > $lastIndex) {
                $lastIndex = $index;
            }
        }
    }

    // 4. Générer les noms et la requête SQL ALTER TABLE
    $sql = "ALTER TABLE $tableName ";
    $addClauses = [];

    foreach ($colonnes as $i => &$col) {
        $colIndex = $lastIndex + $i + 1; 
        $col['nom_colonne'] = 'col' . $colIndex;

        if (!isset($col['type_ligne']) || !is_string($col['type_ligne'])) {
            throw new \Exception("Invalid or missing 'type_ligne' for column index $i");
        }

        $validTypes = ['TEXT', 'INTEGER', 'DOUBLE PRECISION', 'DATE', 'TIMESTAMP'];
        $type = in_array(strtoupper($col['type_ligne']), $validTypes)
            ? strtoupper($col['type_ligne'])
            : 'TEXT';

        $addClauses[] = "ADD COLUMN {$col['nom_colonne']} $type";
    }

    $sql .= implode(', ', $addClauses) . ";";
    \DB::statement($sql);

 // 6. Insérer les nouvelles lignes dans Feuille_Ligne
    foreach ($colonnes as $i => $colData) {
    $colIndex = $lastIndex + $i + 1;
    $colData['nom_colonne'] = 'col' . $colIndex;

    Feuille_Ligne::create(array_merge($colData, [
        'code_feuille' => $feuille->code_feuille
    ]));


    // 5. Mettre à jour la vue
    $viewName = str_replace('t_', 'v_', $tableName);
    $selectCols = "id AS id, stat AS stat, date_insertion AS date_insertion, login AS login, lg AS lg, lt AS lt";

    $allCols = Feuille_Ligne::where('code_feuille', $feuille->code_feuille)
        ->pluck('nom_colonne')
        ->toArray();

    foreach ($allCols as $colName) {
        $selectCols .= ", $colName AS $colName";
    }
    \DB::statement("DROP VIEW IF EXISTS $viewName");
    $viewSql = "CREATE VIEW $viewName AS SELECT $selectCols FROM $tableName;";
    \DB::statement($viewSql);

}

    // 7. Réponse
    return response()->json([
        'Message' => 'Colonnes ajoutées avec succès',
        'status' => 201
    ], 201);
}

    public function destroy($id)
    {
        $feuille = Feuille::find($id);
        if (!$feuille) {
            return response()->json(['Message' => 'Feuille non trouvée'], 404);
        }

        Feuille_Ligne::where('code_feuille', $id)->delete();

        $feuille->delete();

        return response()->json([
            'Message' => 'Feuille supprimée avec succès',
            'status'  => 200
        ], 200);
    }
    public function dropColumns(Request $request)
{
    $ids = $request->input('ids', []);
    $code_feuille = $request->input('code_feuille');
    $ids_find = [];
    $ids_not_find = [];
    $feuille = Feuille::find($code_feuille);
    $tableName = $feuille->table_feuille;
    $viewName = str_replace('t_', 'v_', $tableName);
    \DB::statement("DROP VIEW IF EXISTS $viewName");

    foreach ($ids as $id) {
        try{
            $col = Feuille_Ligne::find($id);
            
            if (!$col) {
               $ids_not_find[] = $id;
            }else {
                $ids_find[] = $id;
                $sql = "ALTER TABLE " . $tableName . " DROP COLUMN " . $col->nom_colonne . ";";

                \DB::statement($sql);
                $col->delete();
            }

        } catch (\Exception $e) {
            return response()->json(['Message' => 'Erreur lors de la recherche de la ligne', 'error'=>$e->getMessage()], 500);
        }
    }
    $data_not_find = [];
    if (isset($ids_not_find)) {
        $data_not_find = ['les id non trouves' =>  $ids_not_find];
    }

    $selectCols = "id AS id, stat AS stat, date_insertion AS date_insertion, login AS login, lg AS lg, lt AS lt";
   
     $allCols = Feuille_Ligne::where('code_feuille', $feuille->code_feuille)
        ->pluck('nom_colonne')
        ->toArray();

    foreach ($allCols as $colName) {
        $selectCols .= ", $colName AS $colName";
    }
    $viewSql = "CREATE VIEW $viewName AS SELECT $selectCols FROM $tableName;";
    \DB::statement($viewSql);

    return response()->json([
        'Message' => 'Suppression avec succès',
        'status' => 200,
        'data' => $data_not_find,
        
    ]);
}


}
   








