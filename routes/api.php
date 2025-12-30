<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClasseurController;
use App\Http\Controllers\LigneTypeController;
use App\Http\Controllers\FeuilleController;
use App\Http\Controllers\FeuilleLigneController;
use App\Http\Controllers\FeuilleContentController;
use App\Http\Controllers\ImportExportController;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
}); 
Route::apiResource('classeurs', ClasseurController::class);
Route::apiResource('types', LigneTypeController::class);
Route::apiResource('feuilles', FeuilleController::class);
Route::apiResource('lignes', FeuilleLigneController::class);
Route::post('lignes/add_columns', [FeuilleController::class, 'addColumns']);
Route::post('lignes/update_columns', [FeuilleLigneController::class, 'updateColumns']);
Route::get('feuille_columns/{id}', [FeuilleLigneController::class, 'colonnesbyfeuille']);
Route::post('lignes/drop_columns', [FeuilleController::class, 'dropColumns']);
Route::post('lignes/update_rang', [FeuilleLigneController::class, 'updateRange']);
Route::apiResource('feuille_data', FeuilleContentController::class);
Route::post('feuille_data/deletes', [FeuilleContentController::class, 'delete_data']);
Route::post('feuille_data/validations', [FeuilleContentController::class, 'validations']);
Route::get('feuille/export_data/{id}', [ImportExportController::class, 'export_data']);
Route::get('feuille/export_canva/{id}', [ImportExportController::class, 'export_canva']);
Route::post('feuille/import_data', [ImportExportController::class, 'import_data']);



