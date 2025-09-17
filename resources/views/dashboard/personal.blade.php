@extends('layouts.app')

@section('title', 'Accueil - ' . $user->name)

@php
    // Fonction helper pour calculer le statut et la couleur
    function calculateStatus($progression) {
        $progression = $progression ?? 0;
        
        if ($progression >= 100) {
            return ['statut' => 'Terminé', 'color' => 'success'];
        } elseif ($progression >= 75) {
            return ['statut' => 'Bien avancé', 'color' => 'primary'];
        } elseif ($progression >= 50) {
            return ['statut' => 'En cours', 'color' => 'info'];
        } elseif ($progression >= 25) {
            return ['statut' => 'Débuté', 'color' => 'warning'];
        } else {
            return ['statut' => 'Non commencé', 'color' => 'secondary'];
        }
    }
@endphp

@section('content')
<!-- Conteneur pour les toasts -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-home me-2 text-primary"></i>
                Accueil - {{ $user->name }}
            </h1>
            <p class="text-muted mb-0">Bienvenue sur votre tableau de bord personnel</p>
        </div>
        <div>
            <button class="btn btn-primary btn-sm" onclick="refreshPersonalDashboard()">
                <i class="fas fa-sync-alt me-2"></i><span class="d-none d-sm-inline">Actualiser</span>
            </button>
        </div>
    </div>

    <!-- Message de bienvenue personnalisé -->
    <div class="alert alert-info border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #17a2b8 0%, #20c997 100%); color: white;">
        <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-user-tie fa-2x me-3 d-none d-sm-inline"></i>
                <i class="fas fa-user-tie fa-lg me-2 d-sm-none"></i>
            </div>
            <div class="flex-grow-1">
                <h5 class="alert-heading mb-1">
                    <span class="d-none d-sm-inline">Bonjour {{ $user->name }} ! 👋</span>
                    <span class="d-sm-none">Bonjour {{ $user->name }} ! 👋</span>
                </h5>
                <p class="mb-0">
                    <span class="d-none d-md-inline">
                        Nous sommes le {{ \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}. 
                        Voici un aperçu de vos responsabilités et performances.
                    </span>
                    <span class="d-md-none d-sm-inline">
                        {{ \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMM') }} - 
                        Vos performances
                    </span>
                    <span class="d-sm-none">
                        {{ \Carbon\Carbon::now()->locale('fr')->format('DD/MM') }} - Performance
                    </span>
                </p>
            </div>
        </div>
    </div>

    <!-- Actions Rapides -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <!-- Vue Générale -->
                        <button type="button" class="btn btn-info btn-sm" onclick="openVueGeneraleModal()">
                            <i class="fas fa-chart-line me-2"></i>
                            Vue Générale
                        </button>

                        <!-- Reporting -->
                        <a href="{{ route('reporting') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-chart-bar me-2"></i>
                            Reporting
                        </a>

                        <!-- Accès aux Piliers -->
                        <a href="{{ route('piliers.index') }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-layer-group me-2"></i>
                            Gérer les Piliers
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques Personnelles -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
            <div class="stats-card stats-card-personal bg-primary text-white">
                <div class="icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="number">{{ $personalStats['total_items'] }}</div>
                <div class="label">Total Responsabilités</div>
                <div class="sub-info">
                    <small>Piliers: {{ $personalStats['total_piliers'] }} | 
                           OS: {{ $personalStats['total_objectifs_strategiques'] }} | 
                           OSP: {{ $personalStats['total_objectifs_specifiques'] }} | 
                           Actions: {{ $personalStats['total_actions'] }} | 
                           Sous-Actions: {{ $personalStats['total_sous_actions'] }}</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
            <div class="stats-card stats-card-personal bg-success text-white">
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="number">{{ $personalStats['completion_rate'] }}%</div>
                <div class="label">Taux de Réussite</div>
                <div class="sub-info">
                    <small>{{ $personalStats['completed_items'] }} terminés sur {{ $personalStats['total_items'] }}</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
            <div class="stats-card stats-card-personal bg-info text-white">
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="number">{{ $personalStats['average_progress'] }}%</div>
                <div class="label">Progression Moyenne</div>
                <div class="sub-info">
                    <small>Moyenne de tous vos éléments</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
            <div class="stats-card stats-card-personal bg-warning text-white">
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="number">{{ $personalStats['overdue_items'] }}</div>
                <div class="label">Éléments en Retard</div>
                <div class="sub-info">
                    <small>Nécessitent votre attention</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance par Catégorie -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        Performance par Catégorie
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="row g-0 justify-content-center">
                        <div class="col-lg-2 col-md-6 col-sm-6">
                            <div class="performance-card">
                                <div class="performance-header">
                                    <i class="fas fa-layer-group text-primary"></i>
                                    <span class="performance-title">Piliers</span>
                                </div>
                                <div class="performance-stats">
                                    <div class="performance-number">{{ $performanceByCategory['piliers']['avg_progress'] }}%</div>
                                    <div class="performance-details">
                                        <small>{{ $performanceByCategory['piliers']['completed'] }}/{{ $performanceByCategory['piliers']['count'] }} terminés</small>
                                    </div>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-primary" style="width: {{ $performanceByCategory['piliers']['avg_progress'] }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-6 col-sm-6">
                            <div class="performance-card">
                                <div class="performance-header">
                                    <i class="fas fa-bullseye text-success"></i>
                                    <span class="performance-title">Obj. Stratégiques</span>
                                </div>
                                <div class="performance-stats">
                                    <div class="performance-number">{{ $performanceByCategory['objectifs_strategiques']['avg_progress'] }}%</div>
                                    <div class="performance-details">
                                        <small>{{ $performanceByCategory['objectifs_strategiques']['completed'] }}/{{ $performanceByCategory['objectifs_strategiques']['count'] }} terminés</small>
                                    </div>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: {{ $performanceByCategory['objectifs_strategiques']['avg_progress'] }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-6 col-sm-6">
                            <div class="performance-card">
                                <div class="performance-header">
                                    <i class="fas fa-crosshairs text-info"></i>
                                    <span class="performance-title">Obj. Spécifiques</span>
                                </div>
                                <div class="performance-stats">
                                    <div class="performance-number">{{ $performanceByCategory['objectifs_specifiques']['avg_progress'] }}%</div>
                                    <div class="performance-details">
                                        <small>{{ $performanceByCategory['objectifs_specifiques']['completed'] }}/{{ $performanceByCategory['objectifs_specifiques']['count'] }} terminés</small>
                                    </div>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-info" style="width: {{ $performanceByCategory['objectifs_specifiques']['avg_progress'] }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-6 col-sm-6">
                            <div class="performance-card">
                                <div class="performance-header">
                                    <i class="fas fa-tasks text-warning"></i>
                                    <span class="performance-title">Actions</span>
                                </div>
                                <div class="performance-stats">
                                    <div class="performance-number">{{ $performanceByCategory['actions']['avg_progress'] }}%</div>
                                    <div class="performance-details">
                                        <small>{{ $performanceByCategory['actions']['completed'] }}/{{ $performanceByCategory['actions']['count'] }} terminés</small>
                                    </div>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-warning" style="width: {{ $performanceByCategory['actions']['avg_progress'] }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-6 col-sm-6">
                            <div class="performance-card">
                                <div class="performance-header">
                                    <i class="fas fa-list-check text-secondary"></i>
                                    <span class="performance-title">Sous-Actions</span>
                                </div>
                                <div class="performance-stats">
                                    <div class="performance-number">{{ $performanceByCategory['sous_actions']['avg_progress'] }}%</div>
                                    <div class="performance-details">
                                        <small>{{ $performanceByCategory['sous_actions']['completed'] }}/{{ $performanceByCategory['sous_actions']['count'] }} terminés</small>
                                    </div>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-secondary" style="width: {{ $performanceByCategory['sous_actions']['avg_progress'] }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertes et Échéances -->
    <div class="row mb-4">
        <!-- Éléments en Retard -->
        @if($overdueItems->count() > 0)
        <div class="col-lg-6 mb-3">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Éléments en Retard ({{ $overdueItems->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Libellé</th>
                                    <th>Retard</th>
                                    <th>Progression</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($overdueItems->take(5) as $item)
                                <tr>
                                    <td>
                                        <span class="badge bg-danger">{{ $item['code'] }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ Str::limit($item['libelle'], 30) }}</strong>
                                        <br><small class="text-muted">{{ $item['type'] }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">
                                            {{ $item['days_overdue'] }} jour(s)
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                                <div class="progress-bar bg-danger" style="width: {{ $item['progress'] }}%"></div>
                                            </div>
                                            <span class="fw-bold">{{ $item['progress'] }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($overdueItems->count() > 5)
                    <div class="text-center mt-2">
                        <small class="text-muted">Et {{ $overdueItems->count() - 5 }} autres éléments...</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Prochaines Échéances -->
        @if($upcomingDeadlines->count() > 0)
        <div class="col-lg-6 mb-3">
            <div class="card border-warning">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>
                        Prochaines Échéances ({{ $upcomingDeadlines->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Libellé</th>
                                    <th>Dans</th>
                                    <th>Progression</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingDeadlines->take(5) as $item)
                                <tr>
                                    <td>
                                        <span class="badge bg-warning">{{ $item['code'] }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ Str::limit($item['libelle'], 30) }}</strong>
                                        <br><small class="text-muted">{{ $item['type'] }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">
                                            {{ $item['days_until'] }} jour(s)
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                                <div class="progress-bar bg-warning" style="width: {{ $item['progress'] }}%"></div>
                                            </div>
                                            <span class="fw-bold">{{ $item['progress'] }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($upcomingDeadlines->count() > 5)
                    <div class="text-center mt-2">
                        <small class="text-muted">Et {{ $upcomingDeadlines->count() - 5 }} autres éléments...</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Mes Responsabilités -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user-tie me-2"></i>
                        Mes Responsabilités
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="responsabilitesTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="piliers-tab" data-bs-toggle="tab" data-bs-target="#piliers" type="button" role="tab">
                                <i class="fas fa-layer-group me-1"></i>Piliers ({{ $myPiliers->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="objectifs-strategiques-tab" data-bs-toggle="tab" data-bs-target="#objectifs-strategiques" type="button" role="tab">
                                <i class="fas fa-bullseye me-1"></i>Obj. Stratégiques ({{ $myObjectifsStrategiques->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="objectifs-specifiques-tab" data-bs-toggle="tab" data-bs-target="#objectifs-specifiques" type="button" role="tab">
                                <i class="fas fa-crosshairs me-1"></i>Obj. Spécifiques ({{ $myObjectifsSpecifiques->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="actions-tab" data-bs-toggle="tab" data-bs-target="#actions" type="button" role="tab">
                                <i class="fas fa-tasks me-1"></i>Actions ({{ $myActions->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="sous-actions-tab" data-bs-toggle="tab" data-bs-target="#sous-actions" type="button" role="tab">
                                <i class="fas fa-list-check me-1"></i>Sous-Actions ({{ $mySousActions->count() }})
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content mt-3" id="responsabilitesTabsContent">
                        <!-- Piliers -->
                        <div class="tab-pane fade show active" id="piliers" role="tabpanel">
                            @if($myPiliers->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th style="width: 10%;">Code</th>
                                                <th style="width: 35%;">Libellé</th>
                                                <th style="width: 20%;">Description</th>
                                                <th style="width: 20%;">Progression</th>
                                                <th style="width: 10%;">Statut</th>
                                                <th style="width: 5%;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($myPiliers as $pilier)
                                            <tr>
                                                <td><span class="badge bg-primary">{{ $pilier->code }}</span></td>
                                                <td><strong>{{ $pilier->libelle }}</strong></td>
                                                <td>{{ Str::limit($pilier->description, 50) }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="progress me-2 flex-grow-1" style="height: 6px; min-width: 60px;">
                                                            @if(($pilier->taux_avancement ?? 0) > 0)
                                                                <div class="progress-bar" 
                                                                     style="width: {{ $pilier->taux_avancement ?? 0 }}%; background: {{ $pilier->getHierarchicalColor(0) }};"
                                                                     role="progressbar" 
                                                                     aria-valuenow="{{ $pilier->taux_avancement ?? 0 }}" 
                                                                     aria-valuemin="0" 
                                                                     aria-valuemax="100">
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <small class="badge fw-bold" style="background: {{ $pilier->getHierarchicalColor(0) }}; color: {{ $pilier->getTextColor($pilier->getHierarchicalColor(0)) }}; min-width: 45px; font-size: 0.75rem;">
                                                            {{ number_format($pilier->taux_avancement ?? 0, 1) }}%
                                                        </small>
                                                    </div>
                                                </td>
                                                <td>
                                                    @php
                                                        $statusInfo = calculateStatus($pilier->taux_avancement);
                                                    @endphp
                                                    <span class="badge bg-{{ $statusInfo['color'] }}">
                                                        {{ $statusInfo['statut'] }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="openPilierHierarchiqueV2({{ $pilier->id }})" title="Voir dans la Vue Hiérarchique V2">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <a href="{{ route('piliers.edit', $pilier) }}" class="btn btn-sm btn-outline-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Vous n'avez pas encore de piliers assignés.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Objectifs Stratégiques -->
                        <div class="tab-pane fade" id="objectifs-strategiques" role="tabpanel">
                            @if($myObjectifsStrategiques->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th style="width: 15%;">Code</th>
                                                <th style="width: 35%;">Libellé</th>
                                                <th style="width: 25%;">Progression</th>
                                                <th style="width: 10%;">Statut</th>
                                                <th style="width: 5%;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($myObjectifsStrategiques as $obj)
                                            <tr>
                                                <td><span class="badge" style="background: {{ $obj->pilier->getHierarchicalColor(1) }}; color: {{ $obj->pilier->getTextColor($obj->pilier->getHierarchicalColor(1)) }};">{{ $obj->pilier->code ?? 'N/A' }}.{{ $obj->code }}</span></td>
                                                <td><strong>{{ $obj->libelle }}</strong></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="progress me-2 flex-grow-1" style="height: 6px; min-width: 60px;">
                                                            @if(($obj->taux_avancement ?? 0) > 0)
                                                                <div class="progress-bar" 
                                                                     style="width: {{ $obj->taux_avancement ?? 0 }}%; background: {{ $obj->pilier->getHierarchicalColor(1) }};"
                                                                     role="progressbar" 
                                                                     aria-valuenow="{{ $obj->taux_avancement ?? 0 }}" 
                                                                     aria-valuemin="0" 
                                                                     aria-valuemax="100">
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <small class="badge fw-bold" style="background: {{ $obj->pilier->getHierarchicalColor(1) }}; color: {{ $obj->pilier->getTextColor($obj->pilier->getHierarchicalColor(1)) }}; min-width: 45px; font-size: 0.75rem;">
                                                            {{ number_format($obj->taux_avancement ?? 0, 1) }}%
                                                        </small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $obj->statut_color ?? 'secondary' }}">
                                                        {{ $obj->statut ?? 'Non défini' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-success" onclick="openPilierHierarchiqueV2({{ $obj->pilier->id }}, '{{ $obj->code }}')" title="Voir dans la Vue Hiérarchique V2">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <a href="{{ route('objectifs-strategiques.edit', $obj) }}" class="btn btn-sm btn-outline-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Vous n'avez pas encore d'objectifs stratégiques assignés.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Objectifs Spécifiques -->
                        <div class="tab-pane fade" id="objectifs-specifiques" role="tabpanel">
                            @if($myObjectifsSpecifiques->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th style="width: 20%;">Code</th>
                                                <th style="width: 35%;">Libellé</th>
                                                <th style="width: 20%;">Progression</th>
                                                <th style="width: 10%;">Statut</th>
                                                <th style="width: 5%;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($myObjectifsSpecifiques as $obj)
                                            <tr>
                                                <td><span class="badge" style="background: {{ $obj->objectifStrategique->pilier ? $obj->objectifStrategique->pilier->getHierarchicalColor(2) : '#6c757d' }}; color: {{ $obj->objectifStrategique->pilier ? $obj->objectifStrategique->pilier->getTextColor($obj->objectifStrategique->pilier->getHierarchicalColor(2)) : 'white' }};">{{ $obj->objectifStrategique->pilier->code ?? 'N/A' }}.{{ $obj->objectifStrategique->code ?? 'N/A' }}.{{ $obj->code }}</span></td>
                                                <td><strong>{{ $obj->libelle }}</strong></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="progress me-2 flex-grow-1" style="height: 6px; min-width: 60px;">
                                                            @if(($obj->taux_avancement ?? 0) > 0)
                                                                <div class="progress-bar" 
                                                                     style="width: {{ $obj->taux_avancement ?? 0 }}%; background: {{ $obj->objectifStrategique->pilier ? $obj->objectifStrategique->pilier->getHierarchicalColor(2) : '#6c757d' }};"
                                                                     role="progressbar" 
                                                                     aria-valuenow="{{ $obj->taux_avancement ?? 0 }}" 
                                                                     aria-valuemin="0" 
                                                                     aria-valuemax="100">
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <small class="badge fw-bold" style="background: {{ $obj->objectifStrategique->pilier ? $obj->objectifStrategique->pilier->getHierarchicalColor(2) : '#6c757d' }}; color: {{ $obj->objectifStrategique->pilier ? $obj->objectifStrategique->pilier->getTextColor($obj->objectifStrategique->pilier->getHierarchicalColor(2)) : 'white' }}; min-width: 45px; font-size: 0.75rem;">
                                                            {{ number_format($obj->taux_avancement ?? 0, 1) }}%
                                                        </small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $obj->statut_color ?? 'secondary' }}">
                                                        {{ $obj->statut ?? 'Non défini' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-info" onclick="openPilierHierarchiqueV2({{ $obj->objectifStrategique->pilier->id }}, '{{ $obj->objectifStrategique->code }}', '{{ $obj->code }}')" title="Voir dans la Vue Hiérarchique V2">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <a href="{{ route('objectifs-specifiques.edit', $obj) }}" class="btn btn-sm btn-outline-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Vous n'avez pas encore d'objectifs spécifiques assignés.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="tab-pane fade" id="actions" role="tabpanel">
                            @if($myActions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th style="width: 25%;">Code</th>
                                                <th style="width: 30%;">Libellé</th>
                                                <th style="width: 20%;">Progression</th>
                                                <th style="width: 10%;">Statut</th>
                                                <th style="width: 5%;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($myActions as $action)
                                            <tr>
                                                <td><span class="badge" style="background: {{ $action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(3) ?? '#6c757d' }}; color: {{ $action->objectifSpecifique->objectifStrategique->pilier->getTextColor($action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(3)) ?? 'white' }};">{{ $action->objectifSpecifique->objectifStrategique->pilier->code ?? 'N/A' }}.{{ $action->objectifSpecifique->objectifStrategique->code ?? 'N/A' }}.{{ $action->objectifSpecifique->code ?? 'N/A' }}.{{ $action->code }}</span></td>
                                                <td><strong>{{ $action->libelle }}</strong></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="progress me-2 flex-grow-1" style="height: 6px; min-width: 60px;">
                                                            @if(($action->taux_avancement ?? 0) > 0)
                                                                <div class="progress-bar" 
                                                                     style="width: {{ $action->taux_avancement ?? 0 }}%; background: {{ $action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(3) ?? '#6c757d' }};"
                                                                     role="progressbar" 
                                                                     aria-valuenow="{{ $action->taux_avancement ?? 0 }}" 
                                                                     aria-valuemin="0" 
                                                                     aria-valuemax="100">
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <small class="badge fw-bold" style="background: {{ $action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(3) ?? '#6c757d' }}; color: {{ $action->objectifSpecifique->objectifStrategique->pilier->getTextColor($action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(3)) ?? 'white' }}; min-width: 45px; font-size: 0.75rem;">
                                                            {{ number_format($action->taux_avancement ?? 0, 1) }}%
                                                        </small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $action->statut_color ?? 'secondary' }}">
                                                        {{ $action->statut ?? 'Non défini' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="openPilierHierarchiqueV2({{ $action->objectifSpecifique->objectifStrategique->pilier->id }}, '{{ $action->objectifSpecifique->objectifStrategique->code }}', '{{ $action->objectifSpecifique->code }}', '{{ $action->code }}')" title="Voir dans la Vue Hiérarchique V2">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <a href="{{ route('actions.edit', $action) }}" class="btn btn-sm btn-outline-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Vous n'avez pas encore d'actions assignées.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Sous-Actions -->
                        <div class="tab-pane fade" id="sous-actions" role="tabpanel">
                            @if($mySousActions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th style="width: 20%;">Code</th>
                                                <th style="width: 25%;">Libellé</th>
                                                <th style="width: 20%;">Progression</th>
                                                <th style="width: 10%;">Échéance</th>
                                                <th style="width: 10%;">Statut</th>
                                                <th style="width: 5%;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($mySousActions as $sousAction)
                                            <tr>
                                                <td><span class="badge" style="background: {{ $sousAction->action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(4) ?? '#6c757d' }}; color: {{ $sousAction->action->objectifSpecifique->objectifStrategique->pilier->getTextColor($sousAction->action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(4)) ?? 'white' }};">{{ $sousAction->code_complet }}</span></td>
                                                <td><strong>{{ $sousAction->libelle }}</strong></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="progress me-2 flex-grow-1" style="height: 6px; min-width: 60px;">
                                                            @if(($sousAction->taux_avancement ?? 0) > 0)
                                                                <div class="progress-bar" 
                                                                     style="width: {{ $sousAction->taux_avancement ?? 0 }}%; background: {{ $sousAction->action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(4) ?? '#6c757d' }};"
                                                                     role="progressbar" 
                                                                     aria-valuenow="{{ $sousAction->taux_avancement ?? 0 }}" 
                                                                     aria-valuemax="100">
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <small class="badge fw-bold" style="background: {{ $sousAction->action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(4) ?? '#6c757d' }}; color: {{ $sousAction->action->objectifSpecifique->objectifStrategique->pilier->getTextColor($sousAction->action->objectifSpecifique->objectifStrategique->pilier->getHierarchicalColor(4)) ?? 'white' }}; min-width: 45px; font-size: 0.75rem;">
                                                            {{ number_format($sousAction->taux_avancement ?? 0, 1) }}%
                                                        </small>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($sousAction->date_echeance)
                                                        <span class="badge bg-light text-dark">
                                                            {{ \Carbon\Carbon::parse($sousAction->date_echeance)->format('d/m/Y') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non définie</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $sousAction->statut_color ?? 'secondary' }}">
                                                        {{ $sousAction->statut_libelle ?? 'Non défini' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="openPilierHierarchiqueV2({{ $sousAction->action->objectifSpecifique->objectifStrategique->pilier->id }}, '{{ $sousAction->action->objectifSpecifique->objectifStrategique->code }}', '{{ $sousAction->action->objectifSpecifique->code }}', '{{ $sousAction->action->code }}', '{{ $sousAction->code }}')" title="Voir dans la Vue Hiérarchique V2">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <a href="{{ route('sous-actions.edit', $sousAction) }}" class="btn btn-sm btn-outline-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Vous n'avez pas encore de sous-actions assignées.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
/* Styles pour le dashboard personnel */
.stats-card-personal {
    padding: 1.5rem 1rem;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease-in-out;
    min-height: 140px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.stats-card-personal:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.stats-card-personal .icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    opacity: 0.9;
}

.stats-card-personal .number {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 0.25rem;
}

.stats-card-personal .label {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.stats-card-personal .sub-info {
    font-size: 0.8rem;
    color: #000 !important;
}

.performance-card {
    background: #f8f9fa;
    border-radius: 0;
    padding: 1rem;
    text-align: center;
    border: 1px solid #e9ecef;
    transition: all 0.2s ease-in-out;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* Optimisation pour écrans moyens et petits */
@media (max-width: 991px) {
    .performance-card {
        padding: 0.75rem;
    }
    
    .performance-header i {
        font-size: 1.25rem;
    }
    
    .performance-title {
        font-size: 0.85rem;
    }
    
    .performance-number {
        font-size: 1.25rem;
    }
}

@media (max-width: 768px) {
    .performance-card {
        padding: 0.5rem;
    }
    
    .performance-header i {
        font-size: 1.1rem;
    }
    
    .performance-title {
        font-size: 0.8rem;
    }
    
    .performance-number {
        font-size: 1.1rem;
    }
}

.performance-card:hover {
    background: #e9ecef;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Styles pour que les cartes occupent tout l'espace */
.card-body .row {
    margin: 0;
    justify-content: center;
}

.card-body .row .col-lg-2 {
    flex: 0 0 auto;
    max-width: 20%;
}

.card-body .col-lg-2,
.card-body .col-md-4,
.card-body .col-sm-6,
.card-body .col-6 {
    padding: 0;
    border-right: 1px solid #e9ecef;
}

.card-body .col-lg-2:last-child,
.card-body .col-md-4:last-child,
.card-body .col-sm-6:last-child,
.card-body .col-6:last-child {
    border-right: none;
}

/* Responsive pour les cartes de performance */
@media (max-width: 991px) {
    .card-body .col-md-6 {
        border-bottom: 1px solid #e9ecef;
        border-right: 1px solid #e9ecef;
    }
    
    .card-body .col-md-6:nth-child(even) {
        border-right: none;
    }
    
    .card-body .col-md-6:nth-child(3),
    .card-body .col-md-6:nth-child(4) {
        border-bottom: none;
    }
}

@media (max-width: 768px) {
    .card-body .col-sm-6 {
        border-bottom: 1px solid #e9ecef;
        border-right: 1px solid #e9ecef;
    }
    
    .card-body .col-sm-6:nth-child(even) {
        border-right: none;
    }
    
    .card-body .col-sm-6:nth-child(3),
    .card-body .col-sm-6:nth-child(4) {
        border-bottom: none;
    }
}

@media (max-width: 576px) {
    .card-body .col-6 {
        border-bottom: 1px solid #e9ecef;
        border-right: 1px solid #e9ecef;
    }
    
    .card-body .col-6:nth-child(even) {
        border-right: none;
    }
    
    .card-body .col-6:nth-child(3),
    .card-body .col-6:nth-child(4) {
        border-bottom: none;
    }
}

.performance-header {
    margin-bottom: 0.75rem;
}

.performance-header i {
    font-size: 1.5rem;
    margin-right: 0.5rem;
}

.performance-title {
    font-weight: 600;
    font-size: 0.9rem;
    color: #495057;
}

.performance-stats {
    margin-bottom: 0.75rem;
}

.performance-number {
    font-size: 1.5rem;
    font-weight: bold;
    color: #495057;
    margin-bottom: 0.25rem;
}

.performance-details {
    font-size: 0.8rem;
    color: #6c757d;
}

/* Styles pour les onglets des responsabilités */
.nav-tabs .nav-link {
    color: #6c757d;
    border: none;
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
}

.nav-tabs .nav-link:hover {
    color: #20B2AA;
    border-bottom-color: #20B2AA;
    background-color: rgba(32, 178, 170, 0.1);
}

.nav-tabs .nav-link.active {
    color: #20B2AA !important;
    background-color: rgba(32, 178, 170, 0.1) !important;
    border-bottom-color: #20B2AA !important;
    font-weight: 600;
}

.nav-tabs .nav-link.active i {
    color: #20B2AA !important;
}

/* Styles pour les barres de progression hiérarchiques */
.progress-compact {
    height: 8px !important;
    border-radius: 4px !important;
    background-color: #e9ecef !important;
    border: none !important;
    overflow: hidden !important;
    box-shadow: inset 0 1px 2px rgba(0,0,0,.1) !important;
}

.progress-compact .progress-bar {
    transition: all 0.3s ease !important;
    min-width: 0 !important;
}

/* Optimisations responsives pour petits écrans */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .table th,
    .table td {
        padding: 0.5rem 0.25rem;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .progress {
        height: 4px !important;
        min-width: 40px !important;
    }
    
    .progress-bar {
        min-width: 0 !important;
    }
}

/* Optimisations pour très petits écrans */
@media (max-width: 576px) {
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .table th,
    .table td {
        padding: 0.25rem 0.125rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.2rem 0.4rem;
    }
    
    .btn-sm {
        padding: 0.2rem 0.4rem;
        font-size: 0.7rem;
    }
}



/* Styles pour les boutons d'actions rapides */
.btn-sm {
    font-size: 0.875rem;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.btn-sm:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

/* Masquer complètement les barres de progression à 0% */
.progress-bar[style*="width: 0%"],
.progress-bar[style*="width: 0.0%"] {
    display: none !important;
}

/* Alternative : masquer complètement les barres vides */
.progress:has(.progress-bar[style*="width: 0%"]) .progress-bar,
.progress:has(.progress-bar[style*="width: 0.0%"]) .progress-bar {
    display: none !important;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-card-personal {
        padding: 1rem 0.75rem;
        min-height: 120px;
    }
    
    .stats-card-personal .icon {
        font-size: 1.5rem;
    }
    
    .stats-card-personal .number {
        font-size: 2rem;
    }
    
    .stats-card-personal .label {
        font-size: 0.9rem;
    }
    
    .performance-card {
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .performance-title {
        font-size: 0.8rem;
    }
    
    .performance-number {
        font-size: 1.25rem;
    }
}

@media (max-width: 576px) {
    .stats-card-personal {
        padding: 0.75rem 0.5rem;
        min-height: 100px;
    }
    
    .stats-card-personal .icon {
        font-size: 1.25rem;
    }
    
    .stats-card-personal .number {
        font-size: 1.75rem;
    }
    
    .stats-card-personal .label {
        font-size: 0.8rem;
    }
    
    .performance-card {
        padding: 0.5rem;
    }
    
    .performance-title {
        font-size: 0.75rem;
    }
    
    .performance-number {
        font-size: 1.1rem;
    }
}

/* Optimisations pour très petits écrans (0-465px) */
@media (max-width: 465px) {
    .stats-card-personal {
        padding: 0.5rem 0.25rem;
        min-height: 90px;
        margin-bottom: 0.5rem;
    }
    
    .stats-card-personal .icon {
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }
    
    .stats-card-personal .number {
        font-size: 1.5rem;
        margin-bottom: 0.25rem;
    }
    
    .stats-card-personal .label {
        font-size: 0.75rem;
        margin-bottom: 0.25rem;
    }
    
    .stats-card-personal .sub-info {
        font-size: 0.65rem;
        line-height: 1.2;
    }
    
    /* Réduire l'espacement entre les cartes */
    .row.mb-4 {
        margin-bottom: 1rem !important;
    }
    
    .mb-3 {
        margin-bottom: 0.5rem !important;
    }
    
    /* Optimisations pour les cartes de performance */
    .performance-card {
        padding: 0.5rem 0.25rem;
        margin-bottom: 0.5rem;
    }
    
    .performance-header {
        margin-bottom: 0.5rem;
    }
    
    .performance-header i {
        font-size: 0.875rem;
        margin-right: 0.25rem;
    }
    
    .performance-title {
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .performance-number {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    
    .performance-details small {
        font-size: 0.6rem;
        line-height: 1.2;
    }
    
    .progress {
        height: 4px !important;
        margin-top: 0.25rem;
    }
}
</style>

@push('scripts')
<script>
function refreshPersonalDashboard() {
    const refreshBtn = document.querySelector('[onclick="refreshPersonalDashboard()"]');
    const originalText = refreshBtn.innerHTML;
    
    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Actualisation...';
    refreshBtn.disabled = true;
    
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Fonction pour ouvrir la Vue Générale
function openVueGeneraleModal() {
    console.log('🔍 [DEBUG] Ouverture de la Vue Générale depuis le dashboard personnel');
    if (typeof Livewire !== 'undefined') {
        Livewire.dispatch('openVueGeneraleModal');
    } else {
        console.error('❌ [ERROR] Livewire not initialized');
        alert('Erreur: Livewire n\'est pas initialisé. Veuillez recharger la page.');
    }
}

// Fonction pour ouvrir la Vue Hiérarchique V2 avec navigation directe
function openPilierHierarchiqueV2(pilierId, objectifStrategiqueCode = null, objectifSpecifiqueCode = null, actionCode = null, sousActionCode = null) {
    console.log('🔄 [DASHBOARD] Ouverture Vue Hiérarchique V2 pour pilier:', pilierId);
    console.log('📋 [DASHBOARD] Navigation vers:', {
        pilier: pilierId,
        os: objectifStrategiqueCode,
        osp: objectifSpecifiqueCode,
        action: actionCode,
        sa: sousActionCode
    });
    
    // Vérifier que Livewire est disponible
    if (typeof Livewire === 'undefined') {
        console.error('❌ [DASHBOARD] Livewire non disponible');
        alert('Erreur: Livewire n\'est pas initialisé. Veuillez recharger la page.');
        return;
    }
    
    // Dispatcher l'événement Livewire avec les paramètres de navigation
    try {
        Livewire.dispatch('openPilierHierarchique', { 
            pilierId: pilierId,
            navigateTo: {
                objectifStrategique: objectifStrategiqueCode,
                objectifSpecifique: objectifSpecifiqueCode,
                action: actionCode,
                sousAction: sousActionCode
            }
        });
        console.log('✅ [DASHBOARD] Événement Livewire envoyé avec succès');
        
        // Afficher un toast de confirmation
        showToast('success', 'Ouverture de la Vue Hiérarchique V2...', 'Redirection en cours...');
        
    } catch (error) {
        console.error('❌ [DASHBOARD] Erreur lors de l\'envoi de l\'événement:', error);
        alert('Erreur lors de l\'ouverture de la Vue Hiérarchique V2: ' + error.message);
    }
}

// Fonction utilitaire pour afficher des toasts
function showToast(type, title, message) {
    // Créer un toast Bootstrap
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${title}</strong><br>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    // Ajouter le toast au conteneur
    const toastContainer = document.querySelector('.toast-container') || document.body;
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    // Afficher le toast
    const toastElement = toastContainer.lastElementChild;
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
    
    // Supprimer le toast après 3 secondes
    setTimeout(() => {
        toastElement.remove();
    }, 3000);
}



// Auto-refresh toutes les 10 minutes
setInterval(function() {
    location.reload();
}, 600000);
</script>
@endpush

<!-- Composants Livewire nécessaires -->
<livewire:vue-generale-modal />
<livewire:pilier-hierarchique-v2 wire:key="pilier-hierarchique-v2" />
