<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Action;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * @OA\Tag(
 *     name="Actions",
 *     description="Endpoints pour les actions"
 * )
 */
class PowerBiActionsController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/powerbi/actions",
     *     summary="Liste des actions",
     *     description="Retourne la liste de toutes les actions",
     *     tags={"Actions"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="objectif_specifique_id",
     *         in="query",
     *         description="Filtrer par objectif spécifique",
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
     *     @OA\Response(
     *         response=200,
     *         description="Liste des actions",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(ref="#/components/schemas/Action")
     *             ),
     *             @OA\Property(property="metadata", type="object",
     *                 @OA\Property(property="total", type="integer", example=120),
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
            $cacheKey = 'powerbi_actions_' . md5(serialize($request->all()));
            
            $data = Cache::remember($cacheKey, 300, function () use ($request) {
                $query = Action::with([
                    'objectifSpecifique.objectifStrategique.pilier', 
                    'owner', 
                    'sousActions'
                ])->select([
                    'id', 'code', 'libelle', 'description', 'objectif_specifique_id', 'owner_id',
                    'created_at', 'updated_at'
                ]);

                if ($request->has('objectif_specifique_id')) {
                    $query->where('objectif_specifique_id', $request->objectif_specifique_id);
                }

                if ($request->has('owner_id')) {
                    $query->where('owner_id', $request->owner_id);
                }

                $actions = $query->get()->map(function ($action) {
                    return [
                        'id' => $action->id,
                        'code' => $action->code,
                        'libelle' => $action->libelle,
                        'description' => $action->description,
                        'taux_avancement' => $action->taux_avancement,
                        'objectif_specifique_id' => $action->objectif_specifique_id,
                        'objectif_specifique_code' => $action->objectifSpecifique?->code,
                        'objectif_specifique_libelle' => $action->objectifSpecifique?->libelle,
                        'objectif_strategique_id' => $action->objectifSpecifique?->objectif_strategique_id,
                        'objectif_strategique_code' => $action->objectifSpecifique?->objectifStrategique?->code,
                        'objectif_strategique_libelle' => $action->objectifSpecifique?->objectifStrategique?->libelle,
                        'pilier_id' => $action->objectifSpecifique?->objectifStrategique?->pilier_id,
                        'pilier_code' => $action->objectifSpecifique?->objectifStrategique?->pilier?->code,
                        'pilier_libelle' => $action->objectifSpecifique?->objectifStrategique?->pilier?->libelle,
                        'owner_id' => $action->owner_id,
                        'owner_name' => $action->owner?->name ?? 'Non assigné',
                        'sous_actions_count' => $action->sousActions->count(),
                        'created_at' => $action->created_at?->toISOString(),
                        'updated_at' => $action->updated_at?->toISOString()
                    ];
                });

                return $actions;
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
                'error' => 'Erreur lors de la récupération des actions',
                'message' => $e->getMessage(),
                'code' => 'ACTIONS_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/actions/{code}",
     *     summary="Détails d'une action",
     *     description="Retourne les détails complets d'une action",
     *     tags={"Actions"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         description="Code de l'action",
     *         required=true,
     *         @OA\Schema(type="string", example="P1.A1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails de l'action",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/Action")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Action non trouvée",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="error", type="string", example="Action non trouvée"),
     *             @OA\Property(property="code", type="string", example="ACTION_NOT_FOUND")
     *         )
     *     )
     * )
     */
    public function show(string $code): JsonResponse
    {
        try {
            $action = Action::with([
                'objectifSpecifique.objectifStrategique.pilier', 
                'owner', 
                'sousActions'
            ])->where('code', $code)->first();

            if (!$action) {
                return response()->json([
                    'success' => false,
                    'error' => 'Action non trouvée',
                    'code' => 'ACTION_NOT_FOUND'
                ], 404);
            }

            $data = [
                'id' => $action->id,
                'code' => $action->code,
                'libelle' => $action->libelle,
                'description' => $action->description,
                'taux_avancement' => $action->taux_avancement,
                'objectif_specifique_id' => $action->objectif_specifique_id,
                'objectif_specifique_code' => $action->objectifSpecifique?->code,
                'objectif_specifique_libelle' => $action->objectifSpecifique?->libelle,
                'objectif_strategique_id' => $action->objectifSpecifique?->objectif_strategique_id,
                'objectif_strategique_code' => $action->objectifSpecifique?->objectifStrategique?->code,
                'objectif_strategique_libelle' => $action->objectifSpecifique?->objectifStrategique?->libelle,
                'pilier_id' => $action->objectifSpecifique?->objectifStrategique?->pilier_id,
                'pilier_code' => $action->objectifSpecifique?->objectifStrategique?->pilier?->code,
                'pilier_libelle' => $action->objectifSpecifique?->objectifStrategique?->pilier?->libelle,
                'owner_id' => $action->owner_id,
                'owner_name' => $action->owner?->name ?? 'Non assigné',
                'sous_actions_count' => $action->sousActions->count(),
                'created_at' => $action->created_at?->toISOString(),
                'updated_at' => $action->updated_at?->toISOString()
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération de l\'action',
                'message' => $e->getMessage(),
                'code' => 'ACTION_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/actions/{code}/hierarchy",
     *     summary="Hiérarchie d'une action",
     *     description="Retourne la hiérarchie complète d'une action",
     *     tags={"Actions"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="code",
     *         in="path",
     *         description="Code de l'action",
     *         required=true,
     *         @OA\Schema(type="string", example="P1.A1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Hiérarchie de l'action",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="action", ref="#/components/schemas/Action"),
     *                 @OA\Property(property="sous_actions", type="array",
     *                     @OA\Items(ref="#/components/schemas/SousAction")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function hierarchy(string $code): JsonResponse
    {
        try {
            $action = Action::with([
                'objectifSpecifique.objectifStrategique.pilier',
                'owner',
                'sousActions'
            ])->where('code', $code)->first();

            if (!$action) {
                return response()->json([
                    'success' => false,
                    'error' => 'Action non trouvée',
                    'code' => 'ACTION_NOT_FOUND'
                ], 404);
            }

            $hierarchy = [
                'action' => [
                    'id' => $action->id,
                    'code' => $action->code,
                    'libelle' => $action->libelle,
                    'taux_avancement' => $action->taux_avancement,
                    'objectif_specifique_code' => $action->objectifSpecifique?->code,
                    'objectif_specifique_libelle' => $action->objectifSpecifique?->libelle,
                    'objectif_strategique_code' => $action->objectifSpecifique?->objectifStrategique?->code,
                    'objectif_strategique_libelle' => $action->objectifSpecifique?->objectifStrategique?->libelle,
                    'pilier_code' => $action->objectifSpecifique?->objectifStrategique?->pilier?->code,
                    'pilier_libelle' => $action->objectifSpecifique?->objectifStrategique?->pilier?->libelle,
                    'owner_name' => $action->owner?->name ?? 'Non assigné'
                ],
                'sous_actions' => $action->sousActions->map(function ($sa) {
                    return [
                        'id' => $sa->id,
                        'code' => $sa->code,
                        'libelle' => $sa->libelle,
                        'type' => $sa->type,
                        'taux_avancement' => $sa->taux_avancement,
                        'statut' => $sa->statut ?? 'en_cours',
                        'date_echeance' => $sa->date_echeance?->format('Y-m-d'),
                        'owner_name' => $sa->owner?->name ?? 'Non assigné'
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
}

