<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vue Générale Hiérarchique - PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.2;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #4472C4;
            padding-bottom: 10px;
        }
        
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #4472C4;
            margin-bottom: 5px;
        }
        
        .subtitle {
            font-size: 12px;
            color: #666;
            font-style: italic;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 8px;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 4px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
            max-width: 120px;
        }
        
        th {
            background-color: #4472C4;
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 9px;
        }
        
        .sub-header {
            background-color: #D9E1F2;
            font-weight: bold;
            text-align: center;
            font-size: 8px;
        }
        
        .pilier-cell {
            background-color: #E7E6E6;
            font-weight: bold;
        }
        
        .os-cell {
            background-color: #D5E8D4;
        }
        
        .osp-cell {
            background-color: #FFF2CC;
        }
        
        .action-cell {
            background-color: #F8CECC;
        }
        
        .sous-action-cell {
            background-color: #E1D5E7;
        }
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background-color: #28a745;
            transition: width 0.3s ease;
        }
        
        .stats {
            margin-top: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }
        
        .stats h3 {
            margin: 0 0 10px 0;
            color: #4472C4;
            font-size: 12px;
        }
        
        .stats-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 9px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .code {
            font-weight: bold;
            color: #4472C4;
        }
        
        .libelle {
            margin: 2px 0;
        }
        
        .percentage {
            font-weight: bold;
            color: #28a745;
        }
        
        .owner {
            font-style: italic;
            color: #666;
            font-size: 7px;
        }
        
        .date {
            font-size: 7px;
            color: #666;
        }
        
        .ecart {
            font-size: 7px;
            font-weight: bold;
        }
        
        .ecart.retard {
            color: #dc3545;
        }
        
        .ecart.avance {
            color: #28a745;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">VUE GÉNÉRALE HIÉRARCHIQUE - PILOTAGE STRATÉGIQUE</div>
        <div class="subtitle">Export généré le {{ $dateExport }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th colspan="2">PILIER</th>
                <th colspan="2">COMITÉ STRATÉGIQUE</th>
                <th colspan="2">COMITÉ DE PILOTAGE</th>
                <th colspan="2">ACTIONS</th>
                <th colspan="2">SOUS-ACTIONS</th>
                <th>ÉCHÉANCE</th>
                <th>RÉALISATION</th>
                <th>ÉCART</th>
                <th>PROGRESSION</th>
            </tr>
            <tr class="sub-header">
                <th>Code</th>
                <th>Libellé</th>
                <th>Code</th>
                <th>Libellé</th>
                <th>Code</th>
                <th>Libellé</th>
                <th>Code</th>
                <th>Libellé</th>
                <th>Code</th>
                <th>Libellé</th>
                <th>Date limite</th>
                <th>Date réalisée</th>
                <th>Délai</th>
                <th>%</th>
            </tr>
        </thead>
        <tbody>
            @foreach($piliers as $pilier)
                @if($pilier->objectifsStrategiques->count() > 0)
                    @foreach($pilier->objectifsStrategiques as $objectifStrategique)
                        @if($objectifStrategique->objectifsSpecifiques->count() > 0)
                            @foreach($objectifStrategique->objectifsSpecifiques as $objectifSpecifique)
                                @if($objectifSpecifique->actions->count() > 0)
                                    @foreach($objectifSpecifique->actions as $action)
                                        @if($action->sousActions->count() > 0)
                                            @foreach($action->sousActions as $sousAction)
                                                <tr>
                                                    <!-- PILIER -->
                                                    <td class="pilier-cell">
                                                        <div class="code">{{ $pilier->code }}</div>
                                                        <div class="percentage">{{ number_format($pilier->taux_avancement ?? 0, 0) }}%</div>
                                                    </td>
                                                    <td class="pilier-cell">
                                                        <div class="libelle">{{ $pilier->libelle }}</div>
                                                    </td>
                                                    
                                                    <!-- OBJECTIF STRATÉGIQUE -->
                                                    <td class="os-cell">
                                                        <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}</div>
                                                        <div class="percentage">{{ number_format($objectifStrategique->taux_avancement ?? 0, 0) }}%</div>
                                                        <div class="owner">{{ $objectifStrategique->owner->name ?? 'Non assigné' }}</div>
                                                    </td>
                                                    <td class="os-cell">
                                                        <div class="libelle">{{ $objectifStrategique->libelle }}</div>
                                                    </td>
                                                    
                                                    <!-- OBJECTIF SPÉCIFIQUE -->
                                                    <td class="osp-cell">
                                                        <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}.{{ $objectifSpecifique->code }}</div>
                                                        <div class="percentage">{{ number_format($objectifSpecifique->taux_avancement ?? 0, 0) }}%</div>
                                                        <div class="owner">{{ $objectifSpecifique->owner->name ?? 'Non assigné' }}</div>
                                                    </td>
                                                    <td class="osp-cell">
                                                        <div class="libelle">{{ $objectifSpecifique->libelle }}</div>
                                                    </td>
                                                    
                                                    <!-- ACTION -->
                                                    <td class="action-cell">
                                                        <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}.{{ $objectifSpecifique->code }}.{{ $action->code }}</div>
                                                        <div class="percentage">{{ number_format($action->taux_avancement ?? 0, 0) }}%</div>
                                                        <div class="owner">{{ $action->owner->name ?? 'Non assigné' }}</div>
                                                    </td>
                                                    <td class="action-cell">
                                                        <div class="libelle">{{ $action->libelle }}</div>
                                                    </td>
                                                    
                                                    <!-- SOUS-ACTION -->
                                                    <td class="sous-action-cell">
                                                        <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}.{{ $objectifSpecifique->code }}.{{ $action->code }}.{{ $sousAction->code }}</div>
                                                        <div class="percentage">{{ number_format($sousAction->taux_avancement ?? 0, 0) }}%</div>
                                                        <div class="owner">{{ $sousAction->owner->name ?? 'Non assigné' }}</div>
                                                    </td>
                                                    <td class="sous-action-cell">
                                                        <div class="libelle">{{ $sousAction->libelle }}</div>
                                                    </td>
                                                    
                                                    <!-- DATES ET PROGRESSION -->
                                                    <td class="date">
                                                        {{ $sousAction->date_echeance ? \Carbon\Carbon::parse($sousAction->date_echeance)->format('d/m/Y') : 'Non définie' }}
                                                    </td>
                                                    <td class="date">
                                                        {{ $sousAction->date_realisation ? \Carbon\Carbon::parse($sousAction->date_realisation)->format('d/m/Y') : '-' }}
                                                    </td>
                                                    <td class="ecart {{ $calculateEcart($sousAction->date_echeance, $sousAction->date_realisation) && str_contains($calculateEcart($sousAction->date_echeance, $sousAction->date_realisation), 'retard') ? 'retard' : 'avance' }}">
                                                        {{ $calculateEcart($sousAction->date_echeance, $sousAction->date_realisation) ?: '-' }}
                                                    </td>
                                                    <td>
                                                        <div class="progress-bar">
                                                            <div class="progress-fill" style="width: {{ $sousAction->taux_avancement ?? 0 }}%"></div>
                                                        </div>
                                                        <div class="percentage">{{ number_format($sousAction->taux_avancement ?? 0, 0) }}%</div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <!-- PILIER -->
                                                <td class="pilier-cell">
                                                    <div class="code">{{ $pilier->code }}</div>
                                                    <div class="percentage">{{ number_format($pilier->taux_avancement ?? 0, 0) }}%</div>
                                                </td>
                                                <td class="pilier-cell">
                                                    <div class="libelle">{{ $pilier->libelle }}</div>
                                                </td>
                                                
                                                <!-- OBJECTIF STRATÉGIQUE -->
                                                <td class="os-cell">
                                                    <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}</div>
                                                    <div class="percentage">{{ number_format($objectifStrategique->taux_avancement ?? 0, 0) }}%</div>
                                                    <div class="owner">{{ $objectifStrategique->owner->name ?? 'Non assigné' }}</div>
                                                </td>
                                                <td class="os-cell">
                                                    <div class="libelle">{{ $objectifStrategique->libelle }}</div>
                                                </td>
                                                
                                                <!-- OBJECTIF SPÉCIFIQUE -->
                                                <td class="osp-cell">
                                                    <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}.{{ $objectifSpecifique->code }}</div>
                                                    <div class="percentage">{{ number_format($objectifSpecifique->taux_avancement ?? 0, 0) }}%</div>
                                                    <div class="owner">{{ $objectifSpecifique->owner->name ?? 'Non assigné' }}</div>
                                                </td>
                                                <td class="osp-cell">
                                                    <div class="libelle">{{ $objectifSpecifique->libelle }}</div>
                                                </td>
                                                
                                                <!-- ACTION -->
                                                <td class="action-cell">
                                                    <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}.{{ $objectifSpecifique->code }}.{{ $action->code }}</div>
                                                    <div class="percentage">{{ number_format($action->taux_avancement ?? 0, 0) }}%</div>
                                                    <div class="owner">{{ $action->owner->name ?? 'Non assigné' }}</div>
                                                </td>
                                                <td class="action-cell">
                                                    <div class="libelle">{{ $action->libelle }}</div>
                                                </td>
                                                
                                                <!-- SOUS-ACTION -->
                                                <td colspan="2" class="sous-action-cell">
                                                    <div class="libelle">Aucune sous-action</div>
                                                </td>
                                                
                                                <!-- DATES ET PROGRESSION -->
                                                <td class="date">Non définie</td>
                                                <td class="date">En attente</td>
                                                <td>N/A</td>
                                                <td>
                                                    <div class="progress-bar">
                                                        <div class="progress-fill" style="width: {{ $action->taux_avancement ?? 0 }}%"></div>
                                                    </div>
                                                    <div class="percentage">{{ number_format($action->taux_avancement ?? 0, 0) }}%</div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <!-- PILIER -->
                                        <td class="pilier-cell">
                                            <div class="code">{{ $pilier->code }}</div>
                                            <div class="percentage">{{ number_format($pilier->taux_avancement ?? 0, 0) }}%</div>
                                        </td>
                                        <td class="pilier-cell">
                                            <div class="libelle">{{ $pilier->libelle }}</div>
                                        </td>
                                        
                                        <!-- OBJECTIF STRATÉGIQUE -->
                                        <td class="os-cell">
                                            <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}</div>
                                            <div class="percentage">{{ number_format($objectifStrategique->taux_avancement ?? 0, 0) }}%</div>
                                            <div class="owner">{{ $objectifStrategique->owner->name ?? 'Non assigné' }}</div>
                                        </td>
                                        <td class="os-cell">
                                            <div class="libelle">{{ $objectifStrategique->libelle }}</div>
                                        </td>
                                        
                                        <!-- OBJECTIF SPÉCIFIQUE -->
                                        <td class="osp-cell">
                                            <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}.{{ $objectifSpecifique->code }}</div>
                                            <div class="percentage">{{ number_format($objectifSpecifique->taux_avancement ?? 0, 0) }}%</div>
                                            <div class="owner">{{ $objectifSpecifique->owner->name ?? 'Non assigné' }}</div>
                                        </td>
                                        <td class="osp-cell">
                                            <div class="libelle">{{ $objectifSpecifique->libelle }}</div>
                                        </td>
                                        
                                        <!-- ACTIONS ET SOUS-ACTIONS -->
                                        <td colspan="6" class="action-cell">
                                            <div class="libelle">Aucune action</div>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @else
                            <tr>
                                <!-- PILIER -->
                                <td class="pilier-cell">
                                    <div class="code">{{ $pilier->code }}</div>
                                    <div class="percentage">{{ number_format($pilier->taux_avancement ?? 0, 0) }}%</div>
                                </td>
                                <td class="pilier-cell">
                                    <div class="libelle">{{ $pilier->libelle }}</div>
                                </td>
                                
                                <!-- OBJECTIF STRATÉGIQUE -->
                                <td class="os-cell">
                                    <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}</div>
                                    <div class="percentage">{{ number_format($objectifStrategique->taux_avancement ?? 0, 0) }}%</div>
                                    <div class="owner">{{ $objectifStrategique->owner->name ?? 'Non assigné' }}</div>
                                </td>
                                <td class="os-cell">
                                    <div class="libelle">{{ $objectifStrategique->libelle }}</div>
                                </td>
                                
                                <!-- OBJECTIF SPÉCIFIQUE ET ACTIONS -->
                                <td colspan="8" class="osp-cell">
                                    <div class="libelle">Aucun objectif spécifique</div>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @else
                    <tr>
                        <!-- PILIER -->
                        <td class="pilier-cell">
                            <div class="code">{{ $pilier->code }}</div>
                            <div class="percentage">{{ number_format($pilier->taux_avancement ?? 0, 0) }}%</div>
                        </td>
                        <td class="pilier-cell">
                            <div class="libelle">{{ $pilier->libelle }}</div>
                        </td>
                        
                        <!-- OBJECTIFS ET ACTIONS -->
                        <td colspan="12" class="pilier-cell">
                            <div class="libelle">Aucun objectif stratégique</div>
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="stats">
        <h3>STATISTIQUES D'EXPORT</h3>
        <div class="stats-row">
            <span><strong>Total Piliers:</strong> {{ $piliers->count() }}</span>
            <span><strong>Total Objectifs Stratégiques:</strong> {{ $piliers->sum(function($p) { return $p->objectifsStrategiques->count(); }) }}</span>
        </div>
        <div class="stats-row">
            <span><strong>Total Objectifs Spécifiques:</strong> {{ $piliers->sum(function($p) { return $p->objectifsStrategiques->sum(function($os) { return $os->objectifsSpecifiques->count(); }); }) }}</span>
            <span><strong>Total Actions:</strong> {{ $piliers->sum(function($p) { return $p->objectifsStrategiques->sum(function($os) { return $os->objectifsSpecifiques->sum(function($ospec) { return $ospec->actions->count(); }); }); }) }}</span>
        </div>
        <div class="stats-row">
            <span><strong>Total Sous-actions:</strong> {{ $piliers->sum(function($p) { return $p->objectifsStrategiques->sum(function($os) { return $os->objectifsSpecifiques->sum(function($ospec) { return $ospec->actions->sum(function($a) { return $a->sousActions->count(); }); }); }); }) }}</span>
            <span><strong>Progression Globale:</strong> {{ number_format($piliers->avg('taux_avancement'), 0) }}%</span>
        </div>
    </div>
</body>
</html>
