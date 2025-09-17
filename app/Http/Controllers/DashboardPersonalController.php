<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\Action;
use App\Models\SousAction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardPersonalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer tous les éléments dont l'utilisateur est owner avec les relations pour les couleurs
        $myPiliers = Pilier::where('owner_id', $user->id)->get();
        $myObjectifsStrategiques = ObjectifStrategique::where('owner_id', $user->id)
            ->with('pilier')
            ->get();
        $myObjectifsSpecifiques = ObjectifSpecifique::where('owner_id', $user->id)
            ->with('objectifStrategique.pilier')
            ->get();
        $myActions = Action::where('owner_id', $user->id)
            ->with('objectifSpecifique.objectifStrategique.pilier')
            ->get();
        $mySousActions = SousAction::where('owner_id', $user->id)
            ->with('action.objectifSpecifique.objectifStrategique.pilier')
            ->get();
        
        // Statistiques personnelles
        $personalStats = $this->calculatePersonalStats($user);
        
        // Éléments en retard
        $overdueItems = $this->getOverdueItems($user);
        
        // Prochaines échéances
        $upcomingDeadlines = $this->getUpcomingDeadlines($user);
        
        // Performance par catégorie
        $performanceByCategory = $this->getPerformanceByCategory($user);
        
        return view('dashboard.personal', compact(
            'user',
            'myPiliers',
            'myObjectifsStrategiques', 
            'myObjectifsSpecifiques',
            'myActions',
            'mySousActions',
            'personalStats',
            'overdueItems',
            'upcomingDeadlines',
            'performanceByCategory'
        ));
    }
    
    private function calculatePersonalStats($user)
    {
        $totalItems = 0;
        $completedItems = 0;
        $overdueItems = 0;
        $totalProgress = 0;
        
        // Compter les piliers
        $piliers = Pilier::where('owner_id', $user->id)->get();
        foreach ($piliers as $pilier) {
            $totalItems++;
            $totalProgress += $pilier->taux_avancement ?? 0;
            if (($pilier->taux_avancement ?? 0) >= 100) $completedItems++;
        }
        
        // Compter les objectifs stratégiques
        
        $objectifsStrategiques = ObjectifStrategique::where('owner_id', $user->id)->get();
        foreach ($objectifsStrategiques as $obj) {
            $totalItems++;
            $totalProgress += $obj->taux_avancement ?? 0;
            if (($obj->taux_avancement ?? 0) >= 100) $completedItems++;
        }
        
        // Compter les objectifs spécifiques
        $objectifsSpecifiques = ObjectifSpecifique::where('owner_id', $user->id)->get();
        foreach ($objectifsSpecifiques as $obj) {
            $totalItems++;
            $totalProgress += $obj->taux_avancement ?? 0;
            if (($obj->taux_avancement ?? 0) >= 100) $completedItems++;
        }
        
        // Compter les actions
        $actions = Action::where('owner_id', $user->id)->get();
        foreach ($actions as $action) {
            $totalItems++;
            $totalProgress += $action->taux_avancement ?? 0;
            if (($action->taux_avancement ?? 0) >= 100) $completedItems++;
        }
        
        // Compter les sous-actions
        $sousActions = SousAction::where('owner_id', $user->id)->get();
        foreach ($sousActions as $sousAction) {
            $totalItems++;
            $totalProgress += $sousAction->taux_avancement ?? 0;
            if (($sousAction->taux_avancement ?? 0) >= 100) $completedItems++;
            
            // Vérifier les retards
            if ($sousAction->date_echeance && 
                Carbon::parse($sousAction->date_echeance)->isPast() && 
                ($sousAction->taux_avancement ?? 0) < 100) {
                $overdueItems++;
            }
        }
        
        $averageProgress = $totalItems > 0 ? round($totalProgress / $totalItems, 1) : 0;
        $completionRate = $totalItems > 0 ? round(($completedItems / $totalItems) * 100, 1) : 0;
        
        return [
            'total_items' => $totalItems,
            'completed_items' => $completedItems,
            'overdue_items' => $overdueItems,
            'average_progress' => $averageProgress,
            'completion_rate' => $completionRate,
            'total_piliers' => $piliers->count(),
            'total_objectifs_strategiques' => $objectifsStrategiques->count(),
            'total_objectifs_specifiques' => $objectifsSpecifiques->count(),
            'total_actions' => $actions->count(),
            'total_sous_actions' => $sousActions->count(),
        ];
    }
    
    private function getOverdueItems($user)
    {
        $overdueItems = collect();
        
        // Sous-actions en retard
        $overdueSousActions = SousAction::where('owner_id', $user->id)
            ->where('date_echeance', '<', Carbon::now())
            ->where('taux_avancement', '<', 100)
            ->with('action.objectifSpecifique.objectifStrategique.pilier')
            ->get();
            
        foreach ($overdueSousActions as $sousAction) {
            $overdueItems->push([
                'type' => 'Sous-Action',
                'item' => $sousAction,
                'days_overdue' => Carbon::now()->diffInDays($sousAction->date_echeance),
                'code' => $sousAction->code_complet,
                'libelle' => $sousAction->libelle,
                'echeance' => $sousAction->date_echeance,
                'progress' => $sousAction->taux_avancement ?? 0
            ]);
        }
        
        return $overdueItems->sortByDesc('days_overdue');
    }
    
    private function getUpcomingDeadlines($user)
    {
        $upcomingItems = collect();
        
        // Sous-actions avec échéances proches (7 prochains jours)
        $upcomingSousActions = SousAction::where('owner_id', $user->id)
            ->where('date_echeance', '>=', Carbon::now())
            ->where('date_echeance', '<=', Carbon::now()->addDays(7))
            ->where('taux_avancement', '<', 100)
            ->with('action.objectifSpecifique.objectifStrategique.pilier')
            ->orderBy('date_echeance')
            ->get();
            
        foreach ($upcomingSousActions as $sousAction) {
            $upcomingItems->push([
                'type' => 'Sous-Action',
                'item' => $sousAction,
                'days_until' => Carbon::now()->diffInDays($sousAction->date_echeance, false),
                'code' => $sousAction->code_complet,
                'libelle' => $sousAction->libelle,
                'echeance' => $sousAction->date_echeance,
                'progress' => $sousAction->taux_avancement ?? 0
            ]);
        }
        
        return $upcomingItems->sortBy('days_until');
    }
    
    private function getPerformanceByCategory($user)
    {
        $performance = [];
        
        // Performance des piliers
        $piliers = Pilier::where('owner_id', $user->id)->get();
        $pilierProgress = $piliers->avg('taux_avancement') ?? 0;
        $performance['piliers'] = [
            'count' => $piliers->count(),
            'avg_progress' => round($pilierProgress, 1),
            'completed' => $piliers->where('taux_avancement', '>=', 100)->count()
        ];
        
        // Performance des objectifs stratégiques
        $objectifsStrategiques = ObjectifStrategique::where('owner_id', $user->id)->get();
        $objStratProgress = $objectifsStrategiques->avg('taux_avancement') ?? 0;
        $performance['objectifs_strategiques'] = [
            'count' => $objectifsStrategiques->count(),
            'avg_progress' => round($objStratProgress, 1),
            'completed' => $objectifsStrategiques->where('taux_avancement', '>=', 100)->count()
        ];
        
        // Performance des objectifs spécifiques
        $objectifsSpecifiques = ObjectifSpecifique::where('owner_id', $user->id)->get();
        $objSpecProgress = $objectifsSpecifiques->avg('taux_avancement') ?? 0;
        $performance['objectifs_specifiques'] = [
            'count' => $objectifsSpecifiques->count(),
            'avg_progress' => round($objSpecProgress, 1),
            'completed' => $objectifsSpecifiques->where('taux_avancement', '>=', 100)->count()
        ];
        
        // Performance des actions
        $actions = Action::where('owner_id', $user->id)->get();
        $actionProgress = $actions->avg('taux_avancement') ?? 0;
        $performance['actions'] = [
            'count' => $actions->count(),
            'avg_progress' => round($actionProgress, 1),
            'completed' => $actions->where('taux_avancement', '>=', 100)->count()
        ];
        
        // Performance des sous-actions
        $sousActions = SousAction::where('owner_id', $user->id)->get();
        $sousActionProgress = $sousActions->avg('taux_avancement') ?? 0;
        $performance['sous_actions'] = [
            'count' => $sousActions->count(),
            'avg_progress' => round($sousActionProgress, 1),
            'completed' => $sousActions->where('taux_avancement', '>=', 100)->count()
        ];
        
        return $performance;
    }
}
