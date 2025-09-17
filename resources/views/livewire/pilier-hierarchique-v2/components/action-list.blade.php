<!-- Vue détail d'une Action - Version Responsive Complète -->
<style>
    /* Variables CSS pour la cohérence */
    :root {
        --action-primary: {{ $pilier->getHierarchicalColor(4) ?? '#17a2b8' }};
        --action-text: {{ $pilier->getTextColor($pilier->getHierarchicalColor(4)) ?? '#ffffff' }};
        --action-secondary: {{ $pilier->getHierarchicalColor(5) ?? '#6f42c1' }};
        --action-accent: {{ $pilier->getHierarchicalColor(6) ?? '#e83e8c' }};
        --objectif-specifique-primary: {{ $pilier->getHierarchicalColor(3) ?? '#28a745' }};
        --objectif-strategique-primary: {{ $pilier->getHierarchicalColor(2) ?? '#6c757d' }};
        --pilier-primary: {{ $pilier->getHierarchicalColor(1) ?? '#007bff' }};
        --shadow-light: 0 2px 4px rgba(0,0,0,0.1);
        --shadow-medium: 0 4px 8px rgba(0,0,0,0.15);
        --shadow-heavy: 0 8px 16px rgba(0,0,0,0.2);
        --border-radius: 8px;
        --border-radius-lg: 12px;
        --transition: all 0.3s ease;
    }

    /* Container principal */
    .action-detail-responsive {
        background: #f8f9fa;
        min-height: 100vh;
    }

    /* Header de l'action - Responsive */
    .action-header {
        background: white;
        color: #2c3e50;
        padding: 1.5rem;
        border: 3px solid var(--action-primary);
        border-radius: var(--border-radius-lg);
        margin: 1rem;
        box-shadow: var(--shadow-light);
        position: relative;
    }

    .action-header-content {
        position: relative;
        z-index: 2;
    }

    .action-icon-container {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .action-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: var(--action-primary);
        color: white;
        border: 2px solid var(--action-primary);
        box-shadow: var(--shadow-light);
        transition: var(--transition);
    }

    .action-icon:hover {
        transform: scale(1.05);
        box-shadow: var(--shadow-heavy);
    }

    .action-info {
        flex: 1;
        margin-left: 1.5rem;
    }

    .action-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--action-primary);
    }

    .action-subtitle {
        font-size: 1rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
    }

    .action-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 1rem;
    }

    .meta-badge {
        background: #f8f9fa;
        border: 2px solid var(--action-primary);
        border-radius: 20px;
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--action-primary);
    }

    /* Progression circulaire responsive */
    .progress-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 2rem;
    }

    .progress-circle-responsive {
        position: relative;
        width: 120px;
        height: 120px;
    }

    .progress-svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .progress-circle-bg {
        fill: none;
        stroke: #e9ecef;
        stroke-width: 6;
    }

    .progress-circle-fill {
        fill: none;
        stroke: var(--action-primary);
        stroke-width: 6;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.5s ease;
    }

    .progress-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: var(--action-primary);
        font-weight: 700;
        font-size: 1.2rem;
    }

    .progress-label {
        margin-top: 0.5rem;
        font-size: 0.8rem;
        color: #6c757d;
        text-align: center;
    }

     /* Cartes des parents */
     .parents-cards-container {
         margin: 2rem 1rem;
         display: grid;
         grid-template-columns: repeat(3, 1fr);
         gap: 1rem;
         align-items: stretch;
     }

     .parent-card {
         background: white;
         border: 2px solid;
         border-radius: var(--border-radius-lg);
         box-shadow: var(--shadow-light);
         overflow: hidden;
         display: flex;
         flex-direction: column;
         min-height: 280px;
     }

    .parent-card.pilier-card {
        border-color: var(--pilier-primary);
    }

    .parent-card.objectif-strategique-card {
        border-color: var(--objectif-strategique-primary);
    }

    .parent-card.objectif-specifique-card {
        border-color: var(--objectif-specifique-primary);
    }

    .parent-card-header {
        padding: 1rem 1.5rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .parent-card-header.pilier-header {
        background: var(--pilier-primary);
    }

    .parent-card-header.objectif-strategique-header {
        background: var(--objectif-strategique-primary);
    }

    .parent-card-header.objectif-specifique-header {
        background: var(--objectif-specifique-primary);
    }

     .parent-card-body {
         padding: 1.5rem;
         flex: 1;
         display: flex;
         flex-direction: column;
         justify-content: space-between;
     }

    .parent-card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .parent-card-title.pilier-title {
        color: var(--pilier-primary);
    }

    .parent-card-title.objectif-strategique-title {
        color: var(--objectif-strategique-primary);
    }

    .parent-card-title.objectif-specifique-title {
        color: var(--objectif-specifique-primary);
    }

    .parent-card-description {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        line-height: 1.4;
    }

    .parent-card-meta {
        display: flex;
        gap: 1rem;
        align-items: center;
        margin-bottom: 1rem;
    }

     .parent-card-progress {
         display: flex;
         align-items: center;
         gap: 0.8rem;
         justify-content: center;
         margin-top: auto;
     }

    .parent-progress-circle {
        position: relative;
        width: 60px;
        height: 60px;
    }

    .parent-progress-svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .parent-progress-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .parent-progress-text.pilier-progress {
        color: var(--pilier-primary);
    }

    .parent-progress-text.objectif-strategique-progress {
        color: var(--objectif-strategique-primary);
    }

    .parent-progress-text.objectif-specifique-progress {
        color: var(--objectif-specifique-primary);
    }

    /* Section des sous-actions */
    .sous-actions-section {
        background: white;
        margin: 2rem 1rem;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-light);
        overflow: hidden;
    }

    .section-header {
        background: linear-gradient(135deg, var(--action-secondary) 0%, var(--action-secondary) 100%);
        color: white;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .btn-responsive {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-responsive:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium);
    }

    .btn-primary-responsive {
        background: var(--action-secondary);
        color: white;
    }

    .btn-primary-responsive:hover {
        background: var(--action-secondary);
        color: white;
        filter: brightness(1.1);
    }

    /* Tableau responsive */
    .table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table-responsive-custom {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .table-responsive-custom thead {
        background: var(--action-secondary);
        color: white;
    }

    .table-responsive-custom th {
        padding: 1rem 0.75rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .table-responsive-custom td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f4;
    }

    .table-responsive-custom tbody tr:hover {
        background: #f8f9fa;
        transition: var(--transition);
    }

    /* Badges et éléments */
    .badge-responsive {
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .badge-code {
        background: var(--action-secondary);
        color: white;
    }

    .badge-progress {
        background: var(--action-accent);
        color: white;
    }

    .badge-warning {
        background: #ffc107;
        color: #212529;
    }

    .badge-light {
        background: #f8f9fa;
        color: #6c757d;
    }

     /* Barre de progression */
     .progress-bar-responsive {
         height: 8px;
         border-radius: 4px;
         background: #e9ecef;
         overflow: hidden;
         position: relative;
     }

     .progress-fill {
         height: 100%;
         background: linear-gradient(90deg, var(--action-accent), var(--action-secondary));
         border-radius: 4px;
         transition: width 0.5s ease;
         position: relative;
     }

     .progress-fill::after {
         content: '';
         position: absolute;
         top: 0;
         left: 0;
         right: 0;
         bottom: 0;
         background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
         animation: shimmer 2s infinite;
     }

     @keyframes shimmer {
         0% { transform: translateX(-100%); }
         100% { transform: translateX(100%); }
     }

     /* Système de progression avancé */
     .progress-slider-container {
         position: relative;
     }

     .progress-slider {
         width: 100%;
         height: 8px;
         border-radius: 4px;
         background: #e9ecef;
         outline: none;
         -webkit-appearance: none;
         appearance: none;
         cursor: pointer;
     }

     .progress-slider::-webkit-slider-thumb {
         -webkit-appearance: none;
         appearance: none;
         width: 20px;
         height: 20px;
         border-radius: 50%;
         background: var(--progress-color, var(--action-accent));
         cursor: pointer;
         border: 2px solid white;
         box-shadow: 0 2px 4px rgba(0,0,0,0.2);
         transition: all 0.2s ease;
     }

     .progress-slider::-webkit-slider-thumb:hover {
         transform: scale(1.1);
         box-shadow: 0 4px 8px rgba(0,0,0,0.3);
     }

     .progress-slider::-moz-range-thumb {
         width: 20px;
         height: 20px;
         border-radius: 50%;
         background: var(--progress-color, var(--action-accent));
         cursor: pointer;
         border: 2px solid white;
         box-shadow: 0 2px 4px rgba(0,0,0,0.2);
         transition: all 0.2s ease;
     }

     .progress-slider::-moz-range-thumb:hover {
         transform: scale(1.1);
         box-shadow: 0 4px 8px rgba(0,0,0,0.3);
     }

     .progress-labels {
         font-size: 0.75rem;
     }

     .progress-compact {
         height: 6px;
     }

     /* Indicateurs de progression */
     .progress-indicator {
         display: flex;
         align-items: center;
         gap: 0.5rem;
         margin-top: 0.5rem;
     }

     .progress-indicator i {
         font-size: 0.8rem;
     }

     .progress-indicator .text-success {
         color: #28a745 !important;
     }

     .progress-indicator .text-warning {
         color: #ffc107 !important;
     }

     .progress-indicator .text-info {
         color: #17a2b8 !important;
     }

     .progress-indicator .text-muted {
         color: #6c757d !important;
     }

    /* Boutons d'action */
    .action-buttons {
        display: flex;
        gap: 0.25rem;
        flex-wrap: wrap;
    }

    .btn-action-responsive {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        transition: var(--transition);
        border: 1px solid transparent;
        cursor: pointer;
    }

    .btn-action-responsive:hover {
        transform: scale(1.1);
        box-shadow: var(--shadow-medium);
    }

    .btn-view {
        background: #e3f2fd;
        color: #1976d2;
        border-color: #bbdefb;
    }

    .btn-edit {
        background: #fff3e0;
        color: #f57c00;
        border-color: #ffcc02;
    }

    .btn-delete {
        background: #ffebee;
        color: #d32f2f;
        border-color: #ffcdd2;
    }

    .btn-info {
        background: #e8f5e8;
        color: #2e7d32;
        border-color: #c8e6c9;
    }

    /* États vides */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #6c757d;
    }

    .empty-state-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .empty-state-description {
        margin-bottom: 2rem;
    }

    /* Responsive Breakpoints */
    @media (max-width: 1200px) {
        .action-title {
            font-size: 1.4rem;
        }
        
        .table-responsive-custom th,
        .table-responsive-custom td {
            padding: 0.75rem 0.5rem;
            font-size: 0.85rem;
        }
        
        .table-responsive-custom th:nth-child(3),
        .table-responsive-custom td:nth-child(3) {
            display: none;
        }
    }

     @media (max-width: 992px) {
         .action-header {
             padding: 1.2rem;
         }
         
         .action-icon-container {
             flex-direction: column;
             text-align: center;
         }
         
         .action-info {
             margin-left: 0;
             margin-top: 1rem;
         }
         
         .action-meta {
             justify-content: center;
         }
         
         /* Optimisation tablette - 3 cartes côte à côte mais plus compactes */
         .parents-cards-container {
             grid-template-columns: repeat(3, 1fr);
             gap: 0.6rem;
             margin: 1.5rem 0.8rem;
         }
         
         .parent-card {
             min-height: 240px;
         }
         
         /* Ajuster le contenu des cartes pour tablette */
         .parent-card-body {
             padding: 1rem;
         }
         
         .parent-card-title {
             font-size: 0.95rem;
             line-height: 1.3;
         }
         
         .parent-card-description {
             font-size: 0.75rem;
             line-height: 1.3;
             margin-bottom: 0.8rem;
         }
         
         .parent-card-meta {
             margin-bottom: 0.8rem;
         }
         
         .parent-progress-circle {
             width: 45px;
             height: 45px;
         }
         
         .parent-progress-text {
             font-size: 0.75rem;
         }
         
         .parent-card-progress {
             gap: 0.6rem;
         }
         
         .parent-card-progress .small {
             font-size: 0.7rem;
         }
         
         .parent-card-header {
             padding: 0.8rem 1rem;
             font-size: 0.9rem;
         }
         
         .section-header {
             flex-direction: column;
             align-items: stretch;
         }
         
         .section-actions {
             justify-content: center;
         }
         
         .table-responsive-custom th:nth-child(5),
         .table-responsive-custom td:nth-child(5) {
             display: none;
         }
     }

     @media (max-width: 768px) {
         .table-responsive-custom th,
         .table-responsive-custom td {
             padding: 0.5rem 0.3rem;
             font-size: 0.8rem;
         }
         
         .table-responsive-custom th {
             font-size: 0.75rem;
         }
         
         .table-responsive-custom th:nth-child(3),
         .table-responsive-custom td:nth-child(3),
         .table-responsive-custom th:nth-child(5),
         .table-responsive-custom td:nth-child(5) {
             display: none;
         }
         
         .action-title {
             font-size: 1.25rem;
         }
         
         .progress-circle-responsive {
             width: 80px;
             height: 80px;
         }
         
         .progress-text {
             font-size: 1rem;
         }
         
         .action-header {
             padding: 1rem;
             margin: 0.5rem;
         }
         
         .action-icon-container {
             flex-direction: column;
             text-align: center;
         }
         
         .action-info {
             margin-left: 0;
             margin-top: 1rem;
         }
         
         /* Optimisation mobile - 3 cartes côte à côte ultra-compactes */
         .parents-cards-container {
             grid-template-columns: repeat(3, 1fr);
             gap: 0.4rem;
             margin: 1rem 0.4rem;
         }
         
         .parent-card {
             min-height: 200px;
         }
         
         /* Ajuster le contenu des cartes pour mobile */
         .parent-card-body {
             padding: 0.7rem;
         }
         
         .parent-card-title {
             font-size: 0.8rem;
             line-height: 1.2;
             margin-bottom: 0.4rem;
         }
         
         .parent-card-description {
             font-size: 0.65rem;
             line-height: 1.2;
             margin-bottom: 0.6rem;
         }
         
         .parent-card-meta {
             margin-bottom: 0.6rem;
         }
         
         .parent-card-meta .text-muted {
             font-size: 0.6rem;
         }
         
         .parent-card-meta .badge-responsive {
             padding: 0.2rem 0.4rem;
             font-size: 0.6rem;
         }
         
         .parent-progress-circle {
             width: 35px;
             height: 35px;
         }
         
         .parent-progress-text {
             font-size: 0.65rem;
         }
         
         .parent-card-progress {
             gap: 0.4rem;
         }
         
         .parent-card-progress .small {
             font-size: 0.6rem;
         }
         
         .parent-card-header {
             padding: 0.6rem 0.8rem;
             font-size: 0.8rem;
         }
     }

     @media (max-width: 576px) {
         .action-header {
             padding: 0.8rem;
             margin: 0.3rem;
         }
         
         .action-icon {
             width: 50px;
             height: 50px;
             font-size: 1.2rem;
         }
         
         .action-title {
             font-size: 1.1rem;
         }
         
         .table-responsive-custom th,
         .table-responsive-custom td {
             padding: 0.3rem 0.2rem;
             font-size: 0.75rem;
         }
         
         .table-responsive-custom th {
             font-size: 0.7rem;
         }
         
         .badge-responsive {
             padding: 0.2rem 0.4rem;
             font-size: 0.7rem;
         }
         
         .btn-action-responsive {
             width: 28px;
             height: 28px;
             font-size: 0.7rem;
         }
         
         /* Optimisation très petit mobile - 3 cartes côte à côte ultra-compactes */
         .parents-cards-container {
             grid-template-columns: repeat(3, 1fr);
             gap: 0.25rem;
             margin: 0.8rem 0.25rem;
         }
         
         .parent-card {
             min-height: 180px;
         }
         
         /* Ajuster encore plus le contenu pour très petit mobile */
         .parent-card-body {
             padding: 0.5rem;
         }
         
         .parent-card-title {
             font-size: 0.75rem;
             line-height: 1.1;
             margin-bottom: 0.3rem;
         }
         
         .parent-card-description {
             font-size: 0.6rem;
             line-height: 1.1;
             margin-bottom: 0.5rem;
         }
         
         .parent-card-meta {
             margin-bottom: 0.5rem;
         }
         
         .parent-card-meta .text-muted {
             font-size: 0.55rem;
         }
         
         .parent-card-meta .badge-responsive {
             padding: 0.15rem 0.3rem;
             font-size: 0.55rem;
         }
         
         .parent-progress-circle {
             width: 30px;
             height: 30px;
         }
         
         .parent-progress-text {
             font-size: 0.6rem;
         }
         
         .parent-card-progress {
             gap: 0.3rem;
         }
         
         .parent-card-progress .small {
             font-size: 0.55rem;
         }
         
         .parent-card-header {
             padding: 0.5rem 0.7rem;
             font-size: 0.75rem;
         }
     }
</style>

@if(!$selectedAction)
    <div class="alert alert-warning m-4">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Aucune action sélectionnée</strong><br>
        Veuillez sélectionner une action pour afficher ses détails.
    </div>
@else
<div class="action-detail-responsive">
    <!-- Header de l'action responsive -->
    <div class="action-header">
        <div class="action-header-content">
            <div class="action-icon-container">
                <div class="action-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="action-info">
                    <h1 class="action-title">{{ $selectedAction->libelle }}</h1>
                    <div class="action-subtitle">
                        <strong>Code:</strong> {{ $pilier->code }}.{{ $selectedObjectifStrategique->code }}.{{ $selectedObjectifSpecifique->code }}.{{ $selectedAction->code }}
                    </div>
                    @if($selectedAction->description)
                        <p class="mb-0 text-muted">{{ $selectedAction->description }}</p>
                    @endif
                </div>
            </div>
            
            <div class="action-meta">
                <div class="meta-badge">
                    <i class="fas fa-user"></i>
                    <span>Responsable: {{ $selectedAction->owner ? $selectedAction->owner->name : 'Non assigné' }}</span>
                </div>
                
                <div class="meta-badge">
                    <i class="fas fa-tag"></i>
                    <span>Type: {{ ucfirst($selectedAction->type) }}</span>
                </div>
                
                @php
                    $maxEcheanceAction = $selectedAction->getMaxEcheanceDate();
                @endphp
                <div class="meta-badge">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Échéance: {{ $maxEcheanceAction ? \Carbon\Carbon::parse($maxEcheanceAction)->format('d/m/Y') : 'Aucune' }}</span>
                </div>
            </div>
            
            <!-- Progression circulaire responsive -->
            <div class="progress-container">
                <div class="progress-circle-responsive">
                    <svg class="progress-svg" viewBox="0 0 120 120">
                        <circle class="progress-circle-bg" cx="60" cy="60" r="50"/>
                        <circle class="progress-circle-fill" 
                                cx="60" cy="60" r="50"
                                stroke-dasharray="{{ 2 * pi() * 50 }}"
                                stroke-dashoffset="{{ 2 * pi() * 50 * (1 - $selectedAction->taux_avancement / 100) }}"/>
                    </svg>
                    <div class="progress-text">
                        {{ number_format($selectedAction->taux_avancement, 1) }}%
                    </div>
                </div>
                <div class="progress-label">Progression globale</div>
            </div>
        </div>
    </div>

    <!-- Cartes des parents -->
    <div class="parents-cards-container">
        <!-- Carte du pilier parent -->
        <div class="parent-card pilier-card">
            <div class="parent-card-header pilier-header">
                <i class="fas fa-layer-group"></i>
                <span>Pilier Parent</span>
            </div>
            <div class="parent-card-body">
                <div class="parent-card-title pilier-title">{{ $pilier->libelle }}</div>
                <div class="parent-card-description">
                    {{ $pilier->description ? Str::limit($pilier->description, 60) : 'Aucune description disponible' }}
                </div>
                <div class="parent-card-meta">
                    <span class="text-muted me-2">Code :</span>
                    <span class="badge-responsive badge-code">{{ $pilier->code }}</span>
                </div>
                <div class="parent-card-progress">
                    <div class="parent-progress-circle">
                        <svg class="parent-progress-svg" viewBox="0 0 60 60">
                            <circle cx="30" cy="30" r="25" stroke="#e9ecef" stroke-width="4" fill="none"/>
                            <circle cx="30" cy="30" r="25" stroke="{{ $pilier->getHierarchicalColor(1) }}" stroke-width="4" fill="none" 
                                    stroke-dasharray="{{ 2 * pi() * 25 }}"
                                    stroke-dashoffset="{{ 2 * pi() * 25 * (1 - $pilier->taux_avancement / 100) }}"/>
                        </svg>
                        <div class="parent-progress-text pilier-progress">
                            {{ number_format($pilier->taux_avancement, 1) }}%
                        </div>
                    </div>
                    <div>
                        <div class="small text-muted">Progression Pilier</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte de l'objectif stratégique parent -->
        <div class="parent-card objectif-strategique-card">
            <div class="parent-card-header objectif-strategique-header">
                <i class="fas fa-bullseye"></i>
                <span>Objectif Stratégique Parent</span>
            </div>
            <div class="parent-card-body">
                <div class="parent-card-title objectif-strategique-title">{{ $selectedObjectifStrategique->libelle }}</div>
                <div class="parent-card-description">
                    {{ $selectedObjectifStrategique->description ? Str::limit($selectedObjectifStrategique->description, 60) : 'Aucune description disponible' }}
                </div>
                <div class="parent-card-meta">
                    <span class="text-muted me-2">Code :</span>
                    <span class="badge-responsive badge-code">{{ $pilier->code }}.{{ $selectedObjectifStrategique->code }}</span>
                </div>
                <div class="parent-card-progress">
                    <div class="parent-progress-circle">
                        <svg class="parent-progress-svg" viewBox="0 0 60 60">
                            <circle cx="30" cy="30" r="25" stroke="#e9ecef" stroke-width="4" fill="none"/>
                            <circle cx="30" cy="30" r="25" stroke="{{ $pilier->getHierarchicalColor(2) }}" stroke-width="4" fill="none" 
                                    stroke-dasharray="{{ 2 * pi() * 25 }}"
                                    stroke-dashoffset="{{ 2 * pi() * 25 * (1 - $selectedObjectifStrategique->taux_avancement / 100) }}"/>
                        </svg>
                        <div class="parent-progress-text objectif-strategique-progress">
                            {{ number_format($selectedObjectifStrategique->taux_avancement, 1) }}%
                        </div>
                    </div>
                    <div>
                        <div class="small text-muted">Progression OS</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte de l'objectif spécifique parent -->
        <div class="parent-card objectif-specifique-card">
            <div class="parent-card-header objectif-specifique-header">
                <i class="fas fa-list"></i>
                <span>Objectif Spécifique Parent</span>
            </div>
            <div class="parent-card-body">
                <div class="parent-card-title objectif-specifique-title">{{ $selectedObjectifSpecifique->libelle }}</div>
                <div class="parent-card-description">
                    {{ $selectedObjectifSpecifique->description ? Str::limit($selectedObjectifSpecifique->description, 60) : 'Aucune description disponible' }}
                </div>
                <div class="parent-card-meta">
                    <span class="text-muted me-2">Code :</span>
                    <span class="badge-responsive badge-code">{{ $pilier->code }}.{{ $selectedObjectifStrategique->code }}.{{ $selectedObjectifSpecifique->code }}</span>
                </div>
                <div class="parent-card-progress">
                    <div class="parent-progress-circle">
                        <svg class="parent-progress-svg" viewBox="0 0 60 60">
                            <circle cx="30" cy="30" r="25" stroke="#e9ecef" stroke-width="4" fill="none"/>
                            <circle cx="30" cy="30" r="25" stroke="{{ $pilier->getHierarchicalColor(3) }}" stroke-width="4" fill="none" 
                                    stroke-dasharray="{{ 2 * pi() * 25 }}"
                                    stroke-dashoffset="{{ 2 * pi() * 25 * (1 - $selectedObjectifSpecifique->taux_avancement / 100) }}"/>
                        </svg>
                        <div class="parent-progress-text objectif-specifique-progress">
                            {{ number_format($selectedObjectifSpecifique->taux_avancement, 1) }}%
                        </div>
                    </div>
                    <div>
                        <div class="small text-muted">Progression OSP</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section des sous-actions -->
    <div class="sous-actions-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-list-ul"></i>
                Sous-Actions
            </h2>
            
            @if($canCreateSousAction)
                <div class="section-actions">
                    <button type="button" 
                            class="btn-responsive btn-primary-responsive" 
                            wire:click="openCreateSousActionModal">
                        <i class="fas fa-plus"></i>
                        <span class="d-none d-md-inline">Créer une Sous-Action</span>
                        <span class="d-md-none">Nouvelle</span>
                    </button>
                </div>
            @endif
        </div>

        @if($selectedAction->sousActions->count() > 0)
            <!-- Zone de recherche -->
            @include('livewire.pilier-hierarchique-v2.components.search-box', [
                'searchId' => 'searchSousActions',
                'placeholder' => 'Rechercher dans les sous-actions...',
                'totalCount' => $selectedAction->sousActions->count(),
                'showFilters' => true
            ])
            
            <!-- Version Desktop/Tablet - Tableau -->
            <div class="table-container">
                <table class="table-responsive-custom">
                    <thead>
                        <tr>
                            <th class="col-code">
                                <i class="fas fa-code me-1"></i>Code
                            </th>
                            <th class="col-libelle">
                                <i class="fas fa-tasks me-1"></i>Libellé
                            </th>
                            <th class="col-type d-none d-lg-table-cell">
                                <i class="fas fa-tag me-1"></i>Type
                            </th>
                            <th class="col-progression">
                                <i class="fas fa-percentage me-1"></i>Progression
                            </th>
                            <th class="col-responsable d-none d-md-table-cell">
                                <i class="fas fa-user me-1"></i>Responsable
                            </th>
                            <th class="col-echeance">
                                <i class="fas fa-calendar me-1"></i>Échéance
                            </th>
                            <th class="col-actions">
                                <i class="fas fa-cogs me-1"></i>Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($selectedAction->sousActions as $sousAction)
                            <tr>
                                <td>
                                    <span class="badge-responsive badge-code">
                                        {{ $pilier->code }}.{{ $selectedObjectifStrategique->code }}.{{ $selectedObjectifSpecifique->code }}.{{ $selectedAction->code }}.{{ $sousAction->code }}
                                    </span>
                                </td>
                                <td>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $sousAction->libelle }}</div>
                                        @if($sousAction->description)
                                            <small class="text-muted">{{ Str::limit($sousAction->description, 60) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <span class="badge-responsive badge-progress">
                                        <i class="fas fa-tag"></i>
                                        {{ ucfirst($sousAction->type ?? 'normal') }}
                                    </span>
                                </td>
                                 <td>
                                     <div class="d-flex flex-column align-items-start">
                                         <div class="d-flex justify-content-between align-items-center w-100 mb-1">
                                             <small class="text-muted">Progression</small>
                                             <span class="badge-responsive badge-progress">
                                                 {{ number_format($sousAction->taux_avancement, 2) }}%
                                             </span>
                                         </div>
                                         
                                         @if(($sousAction->type ?? 'normal') === 'projet')
                                             <!-- Mode lecture seule pour les projets -->
                                             <div class="progress mb-2" style="height: 8px; width: 100%;">
                                                 <div class="progress-bar" 
                                                      role="progressbar" 
                                                      style="width: {{ $sousAction->taux_avancement }}%; background-color: var(--action-accent);"
                                                      aria-valuenow="{{ $sousAction->taux_avancement }}" 
                                                      aria-valuemin="0" 
                                                      aria-valuemax="100">
                                                 </div>
                                             </div>
                                             <small class="text-muted">
                                                 <i class="fas fa-lock me-1"></i>Progression automatique (Projet)
                                             </small>
                                         @else
                                             @if($canEditSousAction($sousAction))
                                                 <!-- Mode modifiable pour les sous-actions normales - Utilisateurs avec permissions -->
                                                 @php
                                                     $user = auth()->user();
                                                     $progressionService = app(\App\Services\ProgressionValidationService::class);
                                                     
                                                     // Vérifier les permissions de progression
                                                     $permissionCheck = $progressionService->canModifyProgression($user, $sousAction, $sousAction->taux_avancement);
                                                     $canDecreaseWithoutValidation = $permissionCheck['can_modify'] && !$permissionCheck['requires_validation'];
                                                     
                                                     $isActionOwner = $sousAction->action && $sousAction->action->owner_id && $user->id === $sousAction->action->owner_id;
                                                     
                                                     // Vérifier s'il y a des validations en cours
                                                     $pendingValidations = \App\Models\Validation::where('element_type', 'sous_action')
                                                         ->where('element_id', $sousAction->id)
                                                         ->where('status', 'pending')
                                                         ->get();
                                                     
                                                     $hasPendingValidation = $pendingValidations->count() > 0;
                                                     $isProgressLocked = $hasPendingValidation || $sousAction->taux_avancement == 99;
                                                 @endphp
                                                 
                                                 <div class="progress-slider-container mb-2" style="width: 100%;">
                                                     @if($isProgressLocked)
                                                         <!-- Progression bloquée - Affichage en lecture seule -->
                                                         <div class="progress mb-2 progress-compact" style="width: 100%; background: #e9ecef;">
                                                             <div class="progress-bar" 
                                                                  style="width: {{ $sousAction->taux_avancement }}%; background: #6c757d; opacity: 0.6;"
                                                                  role="progressbar" 
                                                                  aria-valuenow="{{ $sousAction->taux_avancement }}" 
                                                                  aria-valuemin="0" 
                                                                  aria-valuemax="100">
                                                             </div>
                                                         </div>
                                                         <div class="d-flex justify-content-between mt-1">
                                                             <small class="text-muted">0%</small>
                                                             <small class="text-muted">100%</small>
                                                         </div>
                                                         
                                                         <!-- Indicateur de progression bloquée -->
                                                         <div class="mt-2">
                                                             @if($hasPendingValidation)
                                                                 <small class="text-warning">
                                                                     <i class="fas fa-clock me-1"></i>Progression bloquée - Validation en cours
                                                                 </small>
                                                             @elseif($sousAction->taux_avancement == 99)
                                                                 <small class="text-info">
                                                                     <i class="fas fa-lock me-1"></i>Progression à 99% - Validation requise pour 100%
                                                                 </small>
                                                             @endif
                                                         </div>
                                                     @else
                                                         <!-- Progression modifiable -->
                                                         <input type="range" 
                                                                class="form-range progress-slider" 
                                                                style="--progress-color: var(--action-accent);"
                                                                min="0" 
                                                                max="100" 
                                                                step="1"
                                                                value="{{ $sousAction->taux_avancement }}"
                                                                wire:change="updateSousActionProgress({{ $sousAction->id }}, $event.target.value)"
                                                                title="Glissez pour modifier la progression ({{ $sousAction->taux_avancement }}%)">
                                                         <div class="progress-labels d-flex justify-content-between mt-1">
                                                             <small class="text-muted">0%</small>
                                                             <small class="text-muted">100%</small>
                                                         </div>
                                                     @endif
                                                 </div>
                                                 
                                                 <!-- Indicateurs de permissions -->
                                                 <div class="d-flex flex-column gap-1">
                                                     @if($canDecreaseWithoutValidation)
                                                         <small class="text-success">
                                                             <i class="fas fa-edit me-1"></i>Modifiable (progression complète)
                                                         </small>
                                                         @if($isActionOwner)
                                                             <small class="text-info">
                                                                 <i class="fas fa-crown me-1"></i>Propriétaire de l'action - Peut diminuer sans validation
                                                             </small>
                                                         @elseif($user->isAdminGeneral())
                                                             <small class="text-warning">
                                                                 <i class="fas fa-shield-alt me-1"></i>Admin - Peut diminuer sans validation
                                                             </small>
                                                         @endif
                                                     @else
                                                         <small class="text-warning">
                                                             <i class="fas fa-edit me-1"></i>Modifiable (augmentation uniquement)
                                                         </small>
                                                         <small class="text-muted">
                                                             <i class="fas fa-info-circle me-1"></i>Diminution nécessite validation du propriétaire
                                                         </small>
                                                     @endif
                                                 </div>
                                             @else
                                                 <!-- Mode lecture seule pour les utilisateurs sans permissions - Barre de progression statique -->
                                                 <div class="d-flex align-items-center mb-2">
                                                     <span class="badge-responsive badge-progress me-2">
                                                         {{ number_format($sousAction->taux_avancement, 2) }}%
                                                     </span>
                                                 </div>
                                                 <div class="progress mb-2 progress-compact" style="width: 100%; background: #e9ecef;">
                                                     <div class="progress-bar" 
                                                          style="width: {{ $sousAction->taux_avancement }}%; background: var(--action-accent);"
                                                          role="progressbar" 
                                                          aria-valuenow="{{ $sousAction->taux_avancement }}" 
                                                          aria-valuemin="0" 
                                                          aria-valuemax="100">
                                                     </div>
                                                 </div>
                                             @endif
                                         @endif
                                     </div>
                                 </td>
                                <td class="d-none d-md-table-cell">
                                    @if($sousAction->owner)
                                        <span class="badge-responsive badge-code">
                                            <i class="fas fa-user"></i>
                                            {{ Str::limit($sousAction->owner->name, 15) }}
                                        </span>
                                    @else
                                        <span class="badge-responsive badge-light">Non assigné</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sousAction->date_echeance)
                                        <span class="badge-responsive badge-warning">
                                            <i class="fas fa-calendar"></i>
                                            {{ \Carbon\Carbon::parse($sousAction->date_echeance)->format('d/m/Y') }}
                                        </span>
                                        @if($sousAction->date_realisation)
                                            <br><small class="text-success">
                                                <i class="fas fa-check-circle"></i>
                                                Réalisé le {{ \Carbon\Carbon::parse($sousAction->date_realisation)->format('d/m/Y') }}
                                            </small>
                                        @endif
                                    @else
                                        <span class="badge-responsive badge-light">
                                            <i class="fas fa-calendar-times"></i>
                                            Aucune
                                        </span>
                                        @if($sousAction->date_realisation)
                                            <br><small class="text-success">
                                                <i class="fas fa-check-circle"></i>
                                                Réalisé le {{ \Carbon\Carbon::parse($sousAction->date_realisation)->format('d/m/Y') }}
                                            </small>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        @if(($sousAction->type ?? 'normal') === 'projet')
                                            <button type="button" 
                                                    class="btn-action-responsive btn-info" 
                                                    title="Gérer les activités du projet"
                                                    wire:click="openActivitiesModal({{ $sousAction->id }})">
                                                <i class="fas fa-tasks"></i>
                                            </button>
                                        @endif
                                        
                                        @if($canEditSousAction($sousAction))
                                            <button type="button" 
                                                    class="btn-action-responsive btn-edit" 
                                                    title="Modifier"
                                                    wire:click="openEditSousActionModal({{ $sousAction->id }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            @if($canDeleteSousAction($sousAction))
                                                <button type="button" 
                                                        class="btn-action-responsive btn-delete" 
                                                        title="Supprimer"
                                                        wire:click="deleteSousAction({{ $sousAction->id }})"
                                                        onclick="if(!confirm('Êtes-vous sûr de vouloir supprimer cette sous-action ?')) return false;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <!-- État vide -->
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-list-ul"></i>
                </div>
                <div class="empty-state-title">Aucune sous-action</div>
                <div class="empty-state-description">
                    Commencez par créer votre première sous-action pour cette action.
                </div>
                
                @if($canCreateSousAction)
                    <button type="button" 
                            class="btn-responsive btn-primary-responsive" 
                            wire:click="openCreateSousActionModal">
                        <i class="fas fa-plus"></i>
                        Créer la première sous-action
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>

<!-- Inclure les modals -->
@include('livewire.pilier-hierarchique-v2.components.modals')
@endif
ILE PAS MIS DANS LA NOUVELLE PAGE
