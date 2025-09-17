<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SousAction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SousActionController extends Controller
{
    /**
     * Récupère les informations hiérarchiques d'une sous-action
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getHierarchy(Request $request): JsonResponse
    {
        try {
            // Récupérer le code ou l'ID de la sous-action
            $code = $request->query('code');
            $id = $request->query('id');
            
            if (!$code && !$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez fournir soit le code soit l\'ID de la sous-action'
                ], 400);
            }
            
            // Construire la requête
            $query = SousAction::with([
                'action.objectifSpecifique.objectifStrategique.pilier',
                'action.objectifSpecifique.objectifStrategique',
                'action.objectifSpecifique',
                'action',
                'owner'
            ]);
            
            if ($code) {
                $sousAction = $query->where('code', $code)->first();
            } else {
                $sousAction = $query->find($id);
            }
            
            if (!$sousAction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sous-action non trouvée'
                ], 404);
            }
            
            // Construire la réponse hiérarchique
            $response = [
                'success' => true,
                'data' => [
                    'sous_action' => [
                        'id' => $sousAction->id,
                        'code' => $sousAction->code,
                        'libelle' => $sousAction->libelle,
                        'description' => $sousAction->description,
                        'type' => $sousAction->type,
                        'taux_avancement' => $sousAction->taux_avancement,
                        'date_echeance' => $sousAction->date_echeance,
                        'date_realisation' => $sousAction->date_realisation,
                        'owner_id' => $sousAction->owner_id,
                        'owner_name' => $sousAction->owner ? $sousAction->owner->name : null,
                        'created_at' => $sousAction->created_at,
                        'updated_at' => $sousAction->updated_at
                    ],
                    'action_parente' => null,
                    'objectif_specifique_parent' => null,
                    'objectif_strategique_parent' => null,
                    'pilier_parent' => null
                ]
            ];
            
            // Récupérer l'action parente
            if ($sousAction->action) {
                $response['data']['action_parente'] = [
                    'id' => $sousAction->action->id,
                    'code' => $sousAction->action->code,
                    'libelle' => $sousAction->action->libelle,
                    'description' => $sousAction->action->description,
                    'owner_id' => $sousAction->action->owner_id,
                    'owner_name' => $sousAction->action->owner ? $sousAction->action->owner->name : null,
                    'taux_avancement' => $sousAction->action->taux_avancement
                ];
                
                // Récupérer l'objectif spécifique parent
                if ($sousAction->action->objectifSpecifique) {
                    $response['data']['objectif_specifique_parent'] = [
                        'id' => $sousAction->action->objectifSpecifique->id,
                        'code' => $sousAction->action->objectifSpecifique->code,
                        'libelle' => $sousAction->action->objectifSpecifique->libelle,
                        'description' => $sousAction->action->objectifSpecifique->description,
                        'owner_id' => $sousAction->action->objectifSpecifique->owner_id,
                        'owner_name' => $sousAction->action->objectifSpecifique->owner ? $sousAction->action->objectifSpecifique->owner->name : null,
                        'taux_avancement' => $sousAction->action->objectifSpecifique->taux_avancement
                    ];
                    
                    // Récupérer l'objectif stratégique parent
                    if ($sousAction->action->objectifSpecifique->objectifStrategique) {
                        $response['data']['objectif_strategique_parent'] = [
                            'id' => $sousAction->action->objectifSpecifique->objectifStrategique->id,
                            'code' => $sousAction->action->objectifSpecifique->objectifStrategique->code,
                            'libelle' => $sousAction->action->objectifSpecifique->objectifStrategique->libelle,
                            'description' => $sousAction->action->objectifSpecifique->objectifStrategique->description,
                            'owner_id' => $sousAction->action->objectifSpecifique->objectifStrategique->owner_id,
                            'owner_name' => $sousAction->action->objectifSpecifique->objectifStrategique->owner ? $sousAction->action->objectifSpecifique->objectifStrategique->owner->name : null,
                            'taux_avancement' => $sousAction->action->objectifSpecifique->objectifStrategique->taux_avancement
                        ];
                        
                        // Récupérer le pilier parent
                        if ($sousAction->action->objectifSpecifique->objectifStrategique->pilier) {
                            $response['data']['pilier_parent'] = [
                                'id' => $sousAction->action->objectifSpecifique->objectifStrategique->pilier->id,
                                'code' => $sousAction->action->objectifSpecifique->objectifStrategique->pilier->code,
                                'libelle' => $sousAction->action->objectifSpecifique->objectifStrategique->pilier->libelle,
                                'description' => $sousAction->action->objectifSpecifique->objectifStrategique->pilier->description,
                                'owner_id' => $sousAction->action->objectifSpecifique->objectifStrategique->pilier->owner_id,
                                'owner_name' => $sousAction->action->objectifSpecifique->objectifStrategique->pilier->owner ? $sousAction->action->objectifSpecifique->objectifStrategique->pilier->owner->name : null,
                                'color' => $sousAction->action->objectifSpecifique->objectifStrategique->pilier->color,
                                'taux_avancement' => $sousAction->action->objectifSpecifique->objectifStrategique->pilier->taux_avancement
                            ];
                        }
                    }
                }
            }
            
            return response()->json($response);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des données',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Liste toutes les sous-actions avec leurs informations de base
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->query('per_page', 15);
            $page = $request->query('page', 1);
            
            $sousActions = SousAction::with(['action', 'owner'])
                ->paginate($perPage, ['*'], 'page', $page);
            
            return response()->json([
                'success' => true,
                'data' => $sousActions->items(),
                'pagination' => [
                    'current_page' => $sousActions->currentPage(),
                    'last_page' => $sousActions->lastPage(),
                    'per_page' => $sousActions->perPage(),
                    'total' => $sousActions->total()
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des sous-actions',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
