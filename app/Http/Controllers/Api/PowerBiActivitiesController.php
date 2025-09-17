<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * @OA\Tag(
 *     name="Activités",
 *     description="Endpoints pour les activités"
 * )
 */
class PowerBiActivitiesController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/powerbi/activities",
     *     summary="Liste des activités",
     *     description="Retourne la liste de toutes les activités",
     *     tags={"Activités"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="sous_action_id",
     *         in="query",
     *         description="Filtrer par sous-action",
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
     *         @OA\Schema(type="string", enum={"en_attente", "en_cours", "termine", "bloque"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des activités",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(ref="#/components/schemas/Activity")
     *             ),
     *             @OA\Property(property="metadata", type="object",
     *                 @OA\Property(property="total", type="integer", example=150),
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
            $cacheKey = 'powerbi_activities_' . md5(serialize($request->all()));
            
            $data = Cache::remember($cacheKey, 300, function () use ($request) {
                $query = Activity::with([
                    'sousAction.action.objectifSpecifique.objectifStrategique.pilier', 
                    'owner'
                ])->select([
                    'id', 'sous_action_id', 'titre', 'description', 'date_debut', 'date_fin',
                    'statut', 'taux_avancement', 'owner_id', 'tags', 'created_at', 'updated_at'
                ]);

                if ($request->has('sous_action_id')) {
                    $query->where('sous_action_id', $request->sous_action_id);
                }

                if ($request->has('owner_id')) {
                    $query->where('owner_id', $request->owner_id);
                }

                if ($request->has('statut')) {
                    $query->where('statut', $request->statut);
                }

                $activities = $query->get()->map(function ($activity) {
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
                        'sous_action_code' => $activity->sousAction?->code,
                        'sous_action_libelle' => $activity->sousAction?->libelle,
                        'action_id' => $activity->sousAction?->action_id,
                        'action_code' => $activity->sousAction?->action?->code,
                        'action_libelle' => $activity->sousAction?->action?->libelle,
                        'objectif_specifique_id' => $activity->sousAction?->action?->objectif_specifique_id,
                        'objectif_specifique_code' => $activity->sousAction?->action?->objectifSpecifique?->code,
                        'objectif_specifique_libelle' => $activity->sousAction?->action?->objectifSpecifique?->libelle,
                        'objectif_strategique_id' => $activity->sousAction?->action?->objectifSpecifique?->objectif_strategique_id,
                        'objectif_strategique_code' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->code,
                        'objectif_strategique_libelle' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->libelle,
                        'pilier_id' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->pilier_id,
                        'pilier_code' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->pilier?->code,
                        'pilier_libelle' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->pilier?->libelle,
                        'tags' => $activity->tags,
                        'created_at' => $activity->created_at?->toISOString(),
                        'updated_at' => $activity->updated_at?->toISOString()
                    ];
                });

                return $activities;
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
                'error' => 'Erreur lors de la récupération des activités',
                'message' => $e->getMessage(),
                'code' => 'ACTIVITIES_FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/powerbi/activities/{id}",
     *     summary="Détails d'une activité",
     *     description="Retourne les détails complets d'une activité",
     *     tags={"Activités"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de l'activité",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails de l'activité",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/Activity")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Activité non trouvée",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="error", type="string", example="Activité non trouvée"),
     *             @OA\Property(property="code", type="string", example="ACTIVITY_NOT_FOUND")
     *         )
     *     )
     * )
     */
    public function show(int $id): JsonResponse
    {
        try {
            $activity = Activity::with([
                'sousAction.action.objectifSpecifique.objectifStrategique.pilier', 
                'owner'
            ])->find($id);

            if (!$activity) {
                return response()->json([
                    'success' => false,
                    'error' => 'Activité non trouvée',
                    'code' => 'ACTIVITY_NOT_FOUND'
                ], 404);
            }

            $data = [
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
                'sous_action_code' => $activity->sousAction?->code,
                'sous_action_libelle' => $activity->sousAction?->libelle,
                'action_id' => $activity->sousAction?->action_id,
                'action_code' => $activity->sousAction?->action?->code,
                'action_libelle' => $activity->sousAction?->action?->libelle,
                'objectif_specifique_id' => $activity->sousAction?->action?->objectif_specifique_id,
                'objectif_specifique_code' => $activity->sousAction?->action?->objectifSpecifique?->code,
                'objectif_specifique_libelle' => $activity->sousAction?->action?->objectifSpecifique?->libelle,
                'objectif_strategique_id' => $activity->sousAction?->action?->objectifSpecifique?->objectif_strategique_id,
                'objectif_strategique_code' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->code,
                'objectif_strategique_libelle' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->libelle,
                'pilier_id' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->pilier_id,
                'pilier_code' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->pilier?->code,
                'pilier_libelle' => $activity->sousAction?->action?->objectifSpecifique?->objectifStrategique?->pilier?->libelle,
                'tags' => $activity->tags,
                'created_at' => $activity->created_at?->toISOString(),
                'updated_at' => $activity->updated_at?->toISOString()
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération de l\'activité',
                'message' => $e->getMessage(),
                'code' => 'ACTIVITY_FETCH_ERROR'
            ], 500);
        }
    }
}

