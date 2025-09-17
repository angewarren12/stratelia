<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SousAction;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * @OA\Tag(
 *     name="Sous-actions",
 *     description="Endpoints pour les sous-actions"
 * )
 */
class PowerBiSousActionsController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/powerbi/sous-actions",
     *     summary="Liste des sous-actions",
     *     description="Retourne la liste de toutes les sous-actions",
     *     tags={"Sous-actions"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="action_id",
     *         in="query",
     *         description="Filtrer par action",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="owner_id",
     *         in="query",
     *         description="Filtrer par propriétaire",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="statut",
     *         in="query",
     *         description="Filtrer par statut",
     *         required=false,
     *         @OA\Schema(type="string", enum={"en_cours", "termine", "en_retard"})
     *     ),
     *     @OA\Parameter(
     *         name="en_retard",
     *         in="query",
     *         description="Éléments en retard uniquement",
     *         required=false,
     *         @OA\Schema(type="boolean")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des sous-actions",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(ref="#/components/schemas/SousAction")
     *             ),
     *             @OA\Property(property="metadata", type="object",
     *                 @OA\Property(property="total", type="integer", example=300),
     *                 @OA\Property(property="generated_at", type="string", format="date-time"),
     *                 @OA\Property(property="cache_ttl", type="integer", example=300)
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $cacheKey = 'powerbi_sous_actions_' . md5(serialize($request->all()));
            
            $data = Cache::remember($cacheKey, 300, function () use ($request) {
                $query = SousAction::with([
                    'action.objectifSpecifique.objectifStrategique.pilier', 
                    'owner', 
                    'activities'
                ])->select([
                    'id', 'code', 'libelle', 'description', 'type', 'action_id', 'owner_id',
                    'taux_avancement', 'statut', 'date_echeance', 'date_realisation',
                    'created_at', 'updated_at'
                ]);

                if ($request->has('action_id')) {
                    $query->where('action_id', $request->action_id);
                }

                if ($request->has('owner_id')) {
                    $query->where('owner_id', $request->owner_id);
                }

                if ($request->has('statut')) {
                    $query->where('statut', $request->statut);
                }

                if ($request->boolean('en_retard')) {
                    $query->where('statut', 'en_retard');
                }

                $sousActions = $query->get()->map(function ($sousAction) {
                    return [
                        'id' => $sousAction->id,
                        'code' => $sousAction->code,
                        'libelle' => $sousAction->libelle,
                        'description' => $sousAction->description,
                        'type' => $sousAction->type,
                        'taux_avancement' => $sousAction->taux_avancement,
                        'statut' => $sousAction->statut ?? 'en_cours',
                        'date_debut' => $sousAction->created_at?->format('Y-m-d'),
                        'date_fin' => $sousAction->date_echeance?->format('Y-m-d'),
                        'action_id' => $sousAction->action_id,
                        'action_code' => $sousAction->action?->code,
                        'action_libelle' => $sousAction->action?->libelle,
                        'objectif_specifique_id' => $sousAction->action?->objectif_specifique_id,
                        'objectif_specifique_code' => $sousAction->action?->objectifSpecifique?->code,
                        'objectif_specifique_libelle' => $sousAction->action?->objectifSpecifique?->libelle,
                        'objectif_strategique_id' => $sousAction->action?->objectifSpecifique?->objectif_strategique_id,
                        'objectif_strategique_code' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->code,
                        'objectif_strategique_libelle' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->libelle,
                        'pilier_id' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->pilier_id,
                        'pilier_code' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->pilier?->code,
                        'pilier_libelle' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->pilier?->libelle,
                        'owner_id' => $sousAction->owner_id,
                        'owner_name' => $sousAction->owner?->name ?? 'Non assigné',
                        'activities_count' => $sousAction->activities->count(),
                        'created_at' => $sousAction->created_at?->toISOString(),
                        'updated_at' => $sousAction->updated_at?->toISOString()
                    ];
                });

                return $sousActions;
            });

            return response()->json([
                'success' => true,
                'data' => $data,
                'metadata' => [
                    'total' => $data->count(),
                    'generated_at' => now()->toISOString(),
                    'cache_ttl' => 300
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération des sous-actions',
                'message' => $e->getMessage(),
                'code' => 'SOUS_ACTIONS_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/sous-actions/{code}",
     *     summary="Détails d'une sous-action",
     *     description="Retourne les détails complets d'une sous-action",
     *     tags={"Sous-actions"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         description="Code de la sous-action",
     *         required=true,
     *         @OA\Schema(type="string", example="P1.SA1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails de la sous-action",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/SousAction")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Sous-action non trouvée",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="error", type="string", example="Sous-action non trouvée"),
     *             @OA\Property(property="code", type="string", example="SOUS_ACTION_NOT_FOUND")
     *         )
     *     )
     * )
     */
    public function show(string $code): JsonResponse
    {
        try {
            $sousAction = SousAction::with([
                'action.objectifSpecifique.objectifStrategique.pilier', 
                'owner', 
                'activities'
            ])->where('code', $code)->first();

            if (!$sousAction) {
                return response()->json([
                    'success' => false,
                    'error' => 'Sous-action non trouvée',
                    'code' => 'SOUS_ACTION_NOT_FOUND'
                ], 404);
            }

            $data = [
                'id' => $sousAction->id,
                'code' => $sousAction->code,
                'libelle' => $sousAction->libelle,
                'description' => $sousAction->description,
                'type' => $sousAction->type,
                'taux_avancement' => $sousAction->taux_avancement,
                'statut' => $sousAction->statut ?? 'en_cours',
                'date_debut' => $sousAction->created_at?->format('Y-m-d'),
                'date_fin' => $sousAction->date_echeance?->format('Y-m-d'),
                'action_id' => $sousAction->action_id,
                'action_code' => $sousAction->action?->code,
                'action_libelle' => $sousAction->action?->libelle,
                'objectif_specifique_id' => $sousAction->action?->objectif_specifique_id,
                'objectif_specifique_code' => $sousAction->action?->objectifSpecifique?->code,
                'objectif_specifique_libelle' => $sousAction->action?->objectifSpecifique?->libelle,
                'objectif_strategique_id' => $sousAction->action?->objectifSpecifique?->objectif_strategique_id,
                'objectif_strategique_code' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->code,
                'objectif_strategique_libelle' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->libelle,
                'pilier_id' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->pilier_id,
                'pilier_code' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->pilier?->code,
                'pilier_libelle' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->pilier?->libelle,
                'owner_id' => $sousAction->owner_id,
                'owner_name' => $sousAction->owner?->name ?? 'Non assigné',
                'activities_count' => $sousAction->activities->count(),
                'created_at' => $sousAction->created_at?->toISOString(),
                'updated_at' => $sousAction->updated_at?->toISOString()
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération de la sous-action',
                'message' => $e->getMessage(),
                'code' => 'SOUS_ACTION_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/sous-actions/{code}/hierarchy",
     *     summary="Hiérarchie d'une sous-action",
     *     description="Retourne la hiérarchie complète d'une sous-action",
     *     tags={"Sous-actions"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         description="Code de la sous-action",
     *         required=true,
     *         @OA\Schema(type="string", example="P1.SA1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Hiérarchie de la sous-action",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="sous_action", ref="#/components/schemas/SousAction"),
     *                 @OA\Property(property="activities", type="array",
     *                     @OA\Items(ref="#/components/schemas/Activity")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function hierarchy(string $code): JsonResponse
    {
        try {
            $sousAction = SousAction::with([
                'action.objectifSpecifique.objectifStrategique.pilier',
                'owner',
                'activities'
            ])->where('code', $code)->first();

            if (!$sousAction) {
                return response()->json([
                    'success' => false,
                    'error' => 'Sous-action non trouvée',
                    'code' => 'SOUS_ACTION_NOT_FOUND'
                ], 404);
            }

            $hierarchy = [
                'sous_action' => [
                    'id' => $sousAction->id,
                    'code' => $sousAction->code,
                    'libelle' => $sousAction->libelle,
                    'type' => $sousAction->type,
                    'taux_avancement' => $sousAction->taux_avancement,
                    'statut' => $sousAction->statut ?? 'en_cours',
                    'action_code' => $sousAction->action?->code,
                    'action_libelle' => $sousAction->action?->libelle,
                    'objectif_specifique_code' => $sousAction->action?->objectifSpecifique?->code,
                    'objectif_specifique_libelle' => $sousAction->action?->objectifSpecifique?->libelle,
                    'objectif_strategique_code' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->code,
                    'objectif_strategique_libelle' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->libelle,
                    'pilier_code' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->pilier?->code,
                    'pilier_libelle' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->pilier?->libelle,
                    'owner_name' => $sousAction->owner?->name ?? 'Non assigné'
                ],
                'activities' => $sousAction->activities->map(function ($activity) {
                    return [
                        'id' => $activity->id,
                        'titre' => $activity->titre,
                        'description' => $activity->description,
                        'taux_avancement' => $activity->taux_avancement,
                        'statut' => $activity->statut,
                        'date_debut' => $activity->date_debut?->format('Y-m-d'),
                        'date_fin' => $activity->date_fin?->format('Y-m-d'),
                        'owner_name' => $activity->owner?->name ?? 'Non assigné'
                    ];
                })
            ];

            return response()->json([
                'success' => true,
                'data' => $hierarchy
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération de la hiérarchie',
                'message' => $e->getMessage(),
                'code' => 'HIERARCHY_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/sous-actions/{code}/activities",
     *     summary="Activités d'une sous-action",
     *     description="Retourne les activités d'une sous-action de type 'projet'",
     *     tags={"Sous-actions"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         description="Code de la sous-action",
     *         required=true,
     *         @OA\Schema(type="string", example="P1.SA1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Activités de la sous-action",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(ref="#/components/schemas/Activity")
     *             )
     *         )
     *     )
     * )
     */
    public function activities(string $code): JsonResponse
    {
        try {
            $sousAction = SousAction::with(['activities.owner'])
                ->where('code', $code)
                ->first();

            if (!$sousAction) {
                return response()->json([
                    'success' => false,
                    'error' => 'Sous-action non trouvée',
                    'code' => 'SOUS_ACTION_NOT_FOUND'
                ], 404);
            }

            $activities = $sousAction->activities->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'titre' => $activity->titre,
                    'description' => $activity->description,
                    'taux_avancement' => $activity->taux_avancement,
                    'statut' => $activity->statut,
                    'date_debut' => $activity->date_debut?->format('Y-m-d'),
                    'date_fin' => $activity->date_fin?->format('Y-m-d'),
                    'owner_id' => $activity->owner_id,
                    'owner_name' => $activity->owner?->name ?? 'Non assigné',
                    'sous_action_id' => $activity->sous_action_id,
                    'sous_action_code' => $sousAction->code,
                    'action_code' => $sousAction->action?->code,
                    'objectif_specifique_code' => $sousAction->action?->objectifSpecifique?->code,
                    'objectif_strategique_code' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->code,
                    'pilier_code' => $sousAction->action?->objectifSpecifique?->objectifStrategique?->pilier?->code,
                    'created_at' => $activity->created_at?->toISOString(),
                    'updated_at' => $activity->updated_at?->toISOString()
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $activities
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération des activités',
                'message' => $e->getMessage(),
                'code' => 'ACTIVITIES_FETCH_ERROR'
            ], 500);
        }
    }
}

