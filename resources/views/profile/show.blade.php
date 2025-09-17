@extends('layouts.app')

@section('title', 'Mon Profil - ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête du profil -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-user-circle text-primary me-2"></i>
                        Mon Profil
                    </h1>
                    <p class="text-muted mb-0">Gérez vos informations personnelles et votre compte</p>
                </div>
                <div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>
                        Modifier le Profil
                    </a>
                </div>
            </div>

            <!-- Messages de succès/erreur -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <!-- Informations principales -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle text-info me-2"></i>
                                Informations Personnelles
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Nom complet</label>
                                    <p class="form-control-plaintext">{{ $user->name }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Adresse email</label>
                                    <p class="form-control-plaintext">{{ $user->email }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Rôle</label>
                                    <p class="form-control-plaintext">
                                        <span class="badge bg-primary">{{ $user->role->nom ?? 'Non défini' }}</span>
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-muted">Membre depuis</label>
                                    <p class="form-control-plaintext">{{ $user->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques de l'utilisateur -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar text-success me-2"></i>
                                Mes Statistiques
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="border rounded p-3">
                                        <i class="fas fa-cubes fa-2x text-primary mb-2"></i>
                                        <h4 class="mb-1">{{ $user->piliers->count() }}</h4>
                                        <small class="text-muted">Piliers</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="border rounded p-3">
                                        <i class="fas fa-bullseye fa-2x text-success mb-2"></i>
                                        <h4 class="mb-1">{{ $user->objectifsStrategiques->count() }}</h4>
                                        <small class="text-muted">Obj. Stratégiques</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="border rounded p-3">
                                        <i class="fas fa-crosshairs fa-2x text-info mb-2"></i>
                                        <h4 class="mb-1">{{ $user->objectifsSpecifiques->count() }}</h4>
                                        <small class="text-muted">Obj. Spécifiques</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="border rounded p-3">
                                        <i class="fas fa-tasks fa-2x text-warning mb-2"></i>
                                        <h4 class="mb-1">{{ $user->actions->count() }}</h4>
                                        <small class="text-muted">Actions</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions rapides et informations -->
                <div class="col-lg-4">
                    <!-- Actions rapides -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt text-warning me-2"></i>
                                Actions Rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('dashboard.personal') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-home me-2"></i>
                                    Accueil
                                </a>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-info">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Dashboard Général
                                </a>
                                @if($user->isAdminGeneral())
                                    <a href="{{ route('admin.users') }}" class="btn btn-outline-danger">
                                        <i class="fas fa-users-cog me-2"></i>
                                        Gestion Utilisateurs
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Informations de sécurité -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-shield-alt text-success me-2"></i>
                                Sécurité
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Dernière connexion</label>
                                <p class="form-control-plaintext">
                                    {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->diffForHumans() : 'Jamais' }}
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Statut du compte</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-success">Actif</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
