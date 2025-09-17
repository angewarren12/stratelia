<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\Action;
use App\Models\SousAction;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Barryvdh\DomPDF\Facade\Pdf;

class VueGeneraleModal extends Component
{
    public $showModal = false;
    public $piliers;
    public $isLoading = true;
    public $searchTerm = '';
    public $selectedPilier = null;
    public $selectedObjectifStrategique = null;
    public $selectedObjectifSpecifique = null;
    public $selectedAction = null;
    public $isExporting = false;
    public $exportProgress = 0;
    public $isExportingPdf = false;
    public $exportPdfProgress = 0;

    protected $listeners = [
        'openVueGeneraleModal' => 'openModal',
        'refreshVueGenerale' => 'loadData'
    ];

    public function mount()
    {
        $this->loadData();
    }

    public function openModal()
    {
        Log::info('🔄 [VUE-GENERALE] Méthode openModal appelée');
        $this->showModal = true;
        $this->loadData();
        Log::info('✅ [VUE-GENERALE] Modal ouvert, showModal = ' . ($this->showModal ? 'true' : 'false'));
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetFilters();
    }

    public function loadData()
    {
        try {
            $this->isLoading = true;
            
            $query = Pilier::with([
                'objectifsStrategiques.objectifsSpecifiques.actions.sousActions',
                'objectifsStrategiques.objectifsSpecifiques.actions.owner',
                'objectifsStrategiques.objectifsSpecifiques.owner',
                'objectifsStrategiques.owner',
                'owner'
            ]);

            if ($this->searchTerm) {
                $query->where(function($q) {
                    $q->where('libelle', 'like', '%' . $this->searchTerm . '%')
                      ->orWhere('code', 'like', '%' . $this->searchTerm . '%')
                      ->orWhereHas('objectifsStrategiques', function($os) {
                          $os->where('libelle', 'like', '%' . $this->searchTerm . '%')
                             ->orWhere('code', 'like', '%' . $this->searchTerm . '%');
                      });
                });
            }

            $this->piliers = $query->get();
            
            Log::info('Vue Générale - Données chargées', [
                'count' => $this->piliers->count(),
                'piliers_with_os' => $this->piliers->filter(function($p) {
                    return $p->objectifsStrategiques->count() > 0;
                })->count(),
                'piliers_without_os' => $this->piliers->filter(function($p) {
                    return $p->objectifsStrategiques->count() === 0;
                })->count()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement de la Vue Générale', ['error' => $e->getMessage()]);
            $this->dispatch('showToast', (object)['type' => 'error', 'message' => 'Erreur lors du chargement des données']);
        } finally {
            $this->isLoading = false;
        }
    }

    public function resetFilters()
    {
        $this->searchTerm = '';
        $this->selectedPilier = null;
        $this->selectedObjectifStrategique = null;
        $this->selectedObjectifSpecifique = null;
        $this->selectedAction = null;
    }

    public function filterByPilier($pilierId)
    {
        $this->selectedPilier = $pilierId;
        $this->selectedObjectifStrategique = null;
        $this->selectedObjectifSpecifique = null;
        $this->selectedAction = null;
    }

    public function filterByObjectifStrategique($objectifStrategiqueId)
    {
        $this->selectedObjectifStrategique = $objectifStrategiqueId;
        $this->selectedObjectifSpecifique = null;
        $this->selectedAction = null;
    }

    public function filterByObjectifSpecifique($objectifSpecifiqueId)
    {
        $this->selectedObjectifSpecifique = $objectifSpecifiqueId;
        $this->selectedObjectifSpecifique = null;
    }

    public function filterByAction($actionId)
    {
        $this->selectedAction = $actionId;
    }

    public function getFilteredPiliers()
    {
        if (!$this->piliers) {
            return collect();
        }

        $filtered = $this->piliers;

        if ($this->selectedPilier) {
            $filtered = $filtered->where('id', $this->selectedPilier);
        }

        if ($this->selectedObjectifStrategique) {
            $filtered = $filtered->filter(function($pilier) {
                return $pilier->objectifsStrategiques->contains('id', $this->selectedObjectifStrategique);
            });
        }

        if ($this->selectedObjectifSpecifique) {
            $filtered = $filtered->filter(function($pilier) {
                return $pilier->objectifsStrategiques->flatMap(function($os) {
                    return $os->objectifsSpecifiques;
                })->contains('id', $this->selectedObjectifSpecifique);
            });
        }

        if ($this->selectedAction) {
            $filtered = $filtered->filter(function($pilier) {
                return $pilier->objectifsStrategiques->flatMap(function($os) {
                    return $os->objectifsSpecifiques->flatMap(function($ospec) {
                        return $ospec->actions;
                    });
                })->contains('id', $this->selectedAction);
            });
        }

        return $filtered;
    }

    public function calculateEcart($dateEcheance, $dateRealisation)
    {
        if (!$dateEcheance) {
            return null;
        }
        
            $echeance = Carbon::parse($dateEcheance);
        $realisation = $dateRealisation ? Carbon::parse($dateRealisation) : Carbon::now();

        // Calculer la différence en jours avec précision
        $diffInDays = $echeance->diffInDays($realisation, false);
        
        // Arrondir à l'entier le plus proche et prendre la valeur absolue
        $diffRounded = abs(round($diffInDays));
        
        // Formater le message de manière lisible
        if ($realisation->gt($echeance)) {
            // En retard
            if ($diffRounded == 0) {
                return 'À jour';
            } elseif ($diffRounded == 1) {
                return '1 jour de retard';
            } else {
                return $diffRounded . ' jours de retard';
            }
        } else {
            // En avance
            if ($diffRounded == 0) {
                return 'À jour';
            } elseif ($diffRounded == 1) {
                return '1 jour d\'avance';
            } else {
                return $diffRounded . ' jours d\'avance';
            }
        }
    }

    public function exportToExcel()
    {
        try {
            $this->isExporting = true;
            $this->exportProgress = 0;
            Log::info('🔄 [EXPORT-EXCEL] Début de l\'export Excel');
            
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Vue Générale Hiérarchique');
            
            $this->exportProgress = 20;
            $this->setExcelHeaders($sheet);
            
            $this->exportProgress = 40;
            $this->setExcelData($sheet);
            
            $this->exportProgress = 60;
            $this->formatExcelSheet($sheet);
            
            $this->exportProgress = 80;
            
            $filename = 'vue_generale_hierarchique_' . date('Y-m-d_H-i-s') . '.xlsx';
            $filepath = storage_path('app/exports/' . $filename);
            
            if (!file_exists(dirname($filepath))) {
                mkdir(dirname($filepath), 0755, true);
            }
            
            $writer = new Xlsx($spreadsheet);
            $writer->save($filepath);
            
            $this->exportProgress = 100;
            Log::info('✅ [EXPORT-EXCEL] Fichier Excel généré avec succès', ['filename' => $filename]);
            
            // Dispatch de l'événement avec plus de données pour le débogage
            $this->dispatch('downloadExcelFile', [
                'filepath' => $filepath, 
                'filename' => $filename,
                'timestamp' => now()->timestamp,
                'size' => file_exists($filepath) ? filesize($filepath) : 0
            ]);
            
            // Log supplémentaire pour vérifier l'émission
            Log::info('📤 [EXCEL] Événement downloadExcelFile émis', [
                'filename' => $filename,
                'filepath' => $filepath,
                'file_exists' => file_exists($filepath),
                'file_size' => file_exists($filepath) ? filesize($filepath) : 0
            ]);
            
            // Forcer le téléchargement côté client
            $this->dispatch('forceDownload', [
                'type' => 'excel',
                'filename' => $filename,
                'url' => '/download-excel/' . urlencode($filename)
            ]);
            
            // Redirection directe comme backup
            $this->js("window.open('/download-excel/" . urlencode($filename) . "', '_blank')");
            
        } catch (\Exception $e) {
            Log::error('❌ [EXPORT-EXCEL] Erreur lors de l\'export Excel', ['error' => $e->getMessage()]);
            $this->dispatch('showToast', (object)['type' => 'error', 'message' => 'Erreur lors de l\'export Excel: ' . $e->getMessage()]);
        } finally {
            $this->isExporting = false;
            $this->exportProgress = 0;
        }
    }

    public function exportToPdf()
    {
        try {
            $this->isExportingPdf = true;
            $this->exportPdfProgress = 0;
            Log::info('🔄 [EXPORT-PDF] Début de l\'export PDF');
            
            $this->exportPdfProgress = 30;
            
            $data = [
                'piliers' => $this->piliers,
                'dateExport' => Carbon::now()->format('d/m/Y à H:i'),
                'calculateEcart' => function($dateEcheance, $dateRealisation) {
                    return $this->calculateEcart($dateEcheance, $dateRealisation);
                }
            ];
            
            $this->exportPdfProgress = 60;
            
            $pdf = Pdf::loadView('exports.vue-generale-pdf', $data);
            $pdf->setPaper('A4', 'landscape');
            
            $this->exportPdfProgress = 80;
            
            $filename = 'vue_generale_hierarchique_' . date('Y-m-d_H-i-s') . '.pdf';
            $filepath = storage_path('app/exports/' . $filename);
            
            if (!file_exists(dirname($filepath))) {
                mkdir(dirname($filepath), 0755, true);
            }
            
            $pdf->save($filepath);
            
            $this->exportPdfProgress = 100;
            Log::info('✅ [EXPORT-PDF] Fichier PDF généré avec succès', ['filename' => $filename]);
            
            // Dispatch de l'événement avec plus de données pour le débogage
            $this->dispatch('downloadPdfFile', [
                'filepath' => $filepath, 
                'filename' => $filename,
                'timestamp' => now()->timestamp,
                'size' => file_exists($filepath) ? filesize($filepath) : 0
            ]);
            
            // Log supplémentaire pour vérifier l'émission
            Log::info('📤 [PDF] Événement downloadPdfFile émis', [
                'filename' => $filename,
                'filepath' => $filepath,
                'file_exists' => file_exists($filepath),
                'file_size' => file_exists($filepath) ? filesize($filepath) : 0
            ]);
            
            // Forcer le téléchargement côté client
            $this->dispatch('forceDownload', [
                'type' => 'pdf',
                'filename' => $filename,
                'url' => '/download-pdf/' . urlencode($filename)
            ]);
            
            // Redirection directe comme backup
            $this->js("window.open('/download-pdf/" . urlencode($filename) . "', '_blank')");
            
        } catch (\Exception $e) {
            Log::error('❌ [EXPORT-PDF] Erreur lors de l\'export PDF', ['error' => $e->getMessage()]);
            $this->dispatch('showToast', (object)['type' => 'error', 'message' => 'Erreur lors de l\'export PDF: ' . $e->getMessage()]);
        } finally {
            $this->isExportingPdf = false;
            $this->exportPdfProgress = 0;
        }
    }

    private function setExcelHeaders($sheet)
    {
        // Titre principal
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'VUE GÉNÉRALE HIÉRARCHIQUE - PILOTAGE STRATÉGIQUE');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('4472C4');
        $sheet->getStyle('A1')->getFont()->getColor()->setRGB('FFFFFF');

        // Date d'export
        $sheet->mergeCells('A2:I2');
        $sheet->setCellValue('A2', 'Export généré le ' . Carbon::now()->format('d/m/Y à H:i'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getFont()->setItalic(true);

        // En-têtes des colonnes
        $headers = [
            'A4' => 'PILIER',
            'B4' => 'COMITÉ STRATÉGIQUE',
            'C4' => 'COMITÉ DE PILOTAGE',
            'D4' => 'ACTIONS',
            'E4' => 'SOUS-ACTIONS',
            'F4' => 'ÉCHÉANCE',
            'G4' => 'RÉALISATION',
            'H4' => 'ÉCART',
            'I4' => 'PROGRESSION'
        ];

        foreach ($headers as $cell => $header) {
            $sheet->setCellValue($cell, $header);
            $sheet->getStyle($cell)->getFont()->setBold(true);
            $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($cell)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D9E1F2');
            $sheet->getStyle($cell)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }

        // Sous-en-têtes
        $subHeaders = [
            'A5' => 'Code | Libellé | %',
            'B5' => 'Code | Libellé | % | Owner',
            'C5' => 'Code | Libellé | % | Owner',
            'D5' => 'Code | Libellé | % | Owner',
            'E5' => 'Code | Libellé | % | Owner',
            'F5' => 'Date limite',
            'G5' => 'Date réalisée',
            'H5' => 'Délai',
            'I5' => '% Avancement'
        ];

        foreach ($subHeaders as $cell => $subHeader) {
            $sheet->setCellValue($cell, $subHeader);
            $sheet->getStyle($cell)->getFont()->setItalic(true);
            $sheet->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($cell)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E7E6E6');
            $sheet->getStyle($cell)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }
    }

    private function setExcelData($sheet)
    {
        $row = 6;
        
        foreach ($this->piliers as $pilier) {
            if ($pilier->objectifsStrategiques->count() > 0) {
                foreach ($pilier->objectifsStrategiques as $objectifStrategique) {
                    if ($objectifStrategique->objectifsSpecifiques->count() > 0) {
                        foreach ($objectifStrategique->objectifsSpecifiques as $objectifSpecifique) {
                            if ($objectifSpecifique->actions->count() > 0) {
                                foreach ($objectifSpecifique->actions as $action) {
                                    if ($action->sousActions->count() > 0) {
                                        foreach ($action->sousActions as $sousAction) {
                                            $this->addExcelRow($sheet, $row, $pilier, $objectifStrategique, $objectifSpecifique, $action, $sousAction);
                                            $row++;
                                        }
                                    } else {
                                        $this->addExcelRow($sheet, $row, $pilier, $objectifStrategique, $objectifSpecifique, $action, null);
                                        $row++;
                                    }
                                }
                            } else {
                                $this->addExcelRow($sheet, $row, $pilier, $objectifStrategique, $objectifSpecifique, null, null);
                                $row++;
                            }
                        }
                    } else {
                        $this->addExcelRow($sheet, $row, $pilier, $objectifStrategique, null, null, null);
                        $row++;
                    }
                }
            } else {
                $this->addExcelRow($sheet, $row, $pilier, null, null, null, null);
                $row++;
            }
        }
    }

    private function addExcelRow($sheet, $row, $pilier, $objectifStrategique = null, $objectifSpecifique = null, $action = null, $sousAction = null)
    {
        // Pilier
        if ($pilier) {
            $pilierTaux = $pilier->taux_avancement ?? 0;
            $pilierData = $pilier->code . "\n" . $pilier->libelle . "\n" . number_format($pilierTaux, 0) . "%";
            $sheet->setCellValue('A' . $row, $pilierData);
            $sheet->getStyle('A' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E7E6E6');
        }
        
        // Objectif Stratégique
        if ($objectifStrategique) {
            $osTaux = $objectifStrategique->taux_avancement ?? 0;
            $osData = $pilier->code . "." . $objectifStrategique->code . "\n" . $objectifStrategique->libelle . "\n" . number_format($osTaux, 0) . "%\n" . ($objectifStrategique->owner->name ?? 'Non assigné');
            $sheet->setCellValue('B' . $row, $osData);
            $sheet->getStyle('B' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D5E8D4');
        }
        
        // Objectif Spécifique
        if ($objectifSpecifique) {
            $ospecTaux = $objectifSpecifique->taux_avancement ?? 0;
            $ospecData = $pilier->code . "." . $objectifStrategique->code . "." . $objectifSpecifique->code . "\n" . $objectifSpecifique->libelle . "\n" . number_format($ospecTaux, 0) . "%\n" . ($objectifSpecifique->owner->name ?? 'Non assigné');
            $sheet->setCellValue('C' . $row, $ospecData);
            $sheet->getStyle('C' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFF2CC');
        }
        
        // Action
        if ($action) {
            $actionTaux = $action->taux_avancement ?? 0;
            $actionData = $pilier->code . "." . $objectifStrategique->code . "." . $objectifSpecifique->code . "." . $action->code . "\n" . $action->libelle . "\n" . number_format($actionTaux, 0) . "%\n" . ($action->owner->name ?? 'Non assigné');
            $sheet->setCellValue('D' . $row, $actionData);
            $sheet->getStyle('D' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8CECC');
        }
        
        // Sous-action
        if ($sousAction) {
            $sousActionTaux = $sousAction->taux_avancement ?? 0;
            $sousActionData = $pilier->code . "." . $objectifStrategique->code . "." . $objectifSpecifique->code . "." . $action->code . "." . $sousAction->code . "\n" . $sousAction->libelle . "\n" . number_format($sousActionTaux, 0) . "%\n" . ($sousAction->owner->name ?? 'Non assigné');
            $sheet->setCellValue('E' . $row, $sousActionData);
            $sheet->getStyle('E' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E1D5E7');
            
            // Dates et progression
            $sheet->setCellValue('F' . $row, $sousAction->date_echeance ? Carbon::parse($sousAction->date_echeance)->format('d/m/Y') : 'Non définie');
            $sheet->setCellValue('G' . $row, $sousAction->date_realisation ? Carbon::parse($sousAction->date_realisation)->format('d/m/Y') : '-');
            $sheet->setCellValue('H' . $row, $this->calculateEcart($sousAction->date_echeance, $sousAction->date_realisation) ?: '-');
            $sheet->setCellValue('I' . $row, number_format($sousActionTaux, 0) . '%');
        } else {
            $sheet->setCellValue('E' . $row, 'Aucune sous-action');
            $sheet->setCellValue('F' . $row, 'Non définie');
            $sheet->setCellValue('G' . $row, 'En attente');
            $sheet->setCellValue('H' . $row, 'N/A');
            $sheet->setCellValue('I' . $row, number_format($actionTaux ?? 0, 0) . '%');
        }
        
        // Mise en forme de la ligne
        $sheet->getRowDimension($row)->setRowHeight(60);
        $sheet->getStyle('A' . $row . ':I' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A' . $row . ':I' . $row)->getAlignment()->setWrapText(true);
    }

    private function formatExcelSheet($sheet)
    {
        // Largeurs des colonnes
        $sheet->getColumnDimension('A')->setWidth(25); // PILIER
        $sheet->getColumnDimension('B')->setWidth(30); // COMITÉ STRATÉGIQUE
        $sheet->getColumnDimension('C')->setWidth(30); // COMITÉ DE PILOTAGE
        $sheet->getColumnDimension('D')->setWidth(30); // ACTIONS
        $sheet->getColumnDimension('E')->setWidth(30); // SOUS-ACTIONS
        $sheet->getColumnDimension('F')->setWidth(15); // ÉCHÉANCE
        $sheet->getColumnDimension('G')->setWidth(15); // RÉALISATION
        $sheet->getColumnDimension('H')->setWidth(20); // ÉCART
        $sheet->getColumnDimension('I')->setWidth(15); // PROGRESSION
        
        // Bordures
        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];
        
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:I' . $lastRow)->applyFromArray($borderStyle);
        
        // Statistiques en bas
        $statsRow = $lastRow + 2;
        $sheet->setCellValue('A' . $statsRow, 'STATISTIQUES D\'EXPORT');
        $sheet->getStyle('A' . $statsRow)->getFont()->setBold(true)->setSize(14);
        $sheet->mergeCells('A' . $statsRow . ':I' . $statsRow);
        
        $statsRow++;
        $sheet->setCellValue('A' . $statsRow, 'Total Piliers: ' . $this->piliers->count());
        $sheet->setCellValue('B' . $statsRow, 'Total Objectifs Stratégiques: ' . $this->piliers->sum(function($p) { 
            return $p->objectifsStrategiques->count(); 
        }));
        
        $totalActions = $this->piliers->sum(function($p) {
            return $p->objectifsStrategiques->sum(function($os) {
                return $os->objectifsSpecifiques->sum(function($ospec) {
                    return $ospec->actions->count();
                });
            });
        });
        
        $sheet->setCellValue('C' . $statsRow, 'Total Actions: ' . $totalActions);
    }

    public function render()
    {
        $filteredPiliers = $this->getFilteredPiliers();
        
        return view('livewire.vue-generale-modal', [
            'filteredPiliers' => $filteredPiliers
        ]);
    }
} 