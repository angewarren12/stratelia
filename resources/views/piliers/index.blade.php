@extends('layouts.app')

@section('title', 'Gestion des Piliers')

@section('content')
<style>
    .progress {
        height: 25px;
        border-radius: 12px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        overflow: hidden;
        box-shadow: inset 0 1px 2px rgba(0,0,0,.1);
    }
    .progress-bar {
        line-height: 25px;
        font-size: 13px;
        font-weight: 600;
        text-shadow: 0 1px 2px rgba(0,0,0,.3);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        min-width: 0;
    }
    
    /* Masquer complètement les barres de progression à 0% */
    .progress-bar[style*="width: 0%"],
    .progress-bar[style*="width: 0.00%"],
    .progress-bar[style*="width: 0.0%"] {
        width: 0% !important;
        min-width: 0 !important;
        background: transparent !important;
        display: none !important;
    }
    
    /* Alternative : masquer toutes les barres avec une largeur très faible */
    .progress-bar[style*="width: 0.1%"],
    .progress-bar[style*="width: 0.2%"],
    .progress-bar[style*="width: 0.3%"],
    .progress-bar[style*="width: 0.4%"],
    .progress-bar[style*="width: 0.5%"] {
        width: 0% !important;
        min-width: 0 !important;
        background: transparent !important;
    }
    .progress-bar::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite;
    }
    @keyframes shimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }
    .progress-bar.bg-success {
        background: linear-gradient(45deg, #28a745, #20c997);
    }
    .progress-bar.bg-info {
        background: linear-gradient(45deg, #17a2b8, #6f42c1);
    }
    .progress-bar.bg-warning {
        background: linear-gradient(45deg, #ffc107, #fd7e14);
    }
    .progress-bar.bg-danger {
        background: linear-gradient(45deg, #dc3545, #e83e8c);
    }
    .taux-avancement-display {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0;
        padding: 0.5rem 0;
    }
    .text-success { color: #28a745 !important; }
    .text-info { color: #17a2b8 !important; }
    .text-warning { color: #ffc107 !important; }
    .text-danger { color: #dc3545 !important; }
    .card {
        transition: all 0.3s ease;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,.1);
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,.15);
    }
    .pilier-card, .objectif-strategique-card, .objectif-specifique-card, .action-card {
        position: relative;
    }
    .pilier-card::before, .objectif-strategique-card::before, 
    .objectif-specifique-card::before, .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #007bff, #6610f2);
        border-radius: 12px 12px 0 0;
    }
    
    /* Styles responsifs pour le modal des couleurs hiérarchiques */
    #colorPreviewModal .modal-dialog {
        max-width: 95vw;
        margin: 1rem auto;
    }
    
    #colorPreviewModal .modal-content {
        border-radius: 1rem;
        overflow: hidden;
    }
    
    #colorPreviewModal .modal-header {
        background: linear-gradient(135deg, #20B2AA 0%, #48D1CC 100%);
        color: white;
        border-bottom: none;
    }
    
    #colorPreviewModal .modal-title {
        font-size: 1.1rem;
        font-weight: 600;
    }
    
    #colorPreviewModal .modal-body {
        padding: 1.5rem;
    }
    
    #colorPreviewModal .card {
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 1.5rem;
    }
    
    #colorPreviewModal .card-header {
        border-radius: 0.75rem 0.75rem 0 0 !important;
        padding: 1rem;
        font-weight: 600;
    }
    
    #colorPreviewModal .card-body {
        padding: 1.5rem;
    }
    
    /* Styles pour les éléments de couleur */
    .color-preview-item {
        padding: 0.5rem;
    }
    
    .color-badge {
        border-radius: 0.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .color-badge:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    
    .color-code {
        font-family: 'Courier New', monospace;
        background: #f8f9fa;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        border: 1px solid #e9ecef;
        margin-top: 0.5rem;
    }
    
    /* Responsive pour petits écrans */
    @media (max-width: 768px) {
        #colorPreviewModal .modal-dialog {
            max-width: 98vw;
            margin: 0.5rem auto;
        }
        
        #colorPreviewModal .modal-body {
            padding: 1rem;
        }
        
        #colorPreviewModal .card-body {
            padding: 1rem;
        }
        
        .color-preview-item {
            padding: 0.25rem;
        }
        
        .color-badge {
            padding: 6px 8px !important;
            font-size: 0.8rem !important;
            max-width: 100px !important;
        }
        
        .color-code {
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
        }
        
        /* Forcer l'affichage en grille sur très petits écrans */
        #colorPreviewModal .col-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }
    
    /* Responsive pour écrans moyens */
    @media (min-width: 769px) and (max-width: 1024px) {
        #colorPreviewModal .modal-dialog {
            max-width: 90vw;
        }
        
        .color-badge {
            max-width: 110px !important;
        }
    }
    
    /* Responsive pour grands écrans */
    @media (min-width: 1025px) {
        #colorPreviewModal .modal-dialog {
            max-width: 80vw;
        }
        
        .color-badge {
            max-width: 120px !important;
        }
    }
    
    /* Styles pour le sélecteur de couleur */
    .color-palette {
        margin-top: 10px;
    }
    
    .color-option {
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    
    .color-option:hover {
        transform: scale(1.05);
    }
    
    .color-option.selected {
        transform: scale(1.1);
    }
    
    /* Styles pour les notifications toast */
    .toast-container {
        z-index: 9999;
    }
    
    .toast {
        min-width: 300px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        border: none;
    }
    
    .toast.bg-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
    }
    
    .toast.bg-danger {
        background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%) !important;
    }
    
    .toast.bg-warning {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%) !important;
        color: #212529 !important;
    }
    
    .toast.bg-info {
        background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%) !important;
    }
    
    .toast .toast-body {
        padding: 1rem 1.25rem;
        font-size: 0.95rem;
        font-weight: 500;
    }
    
    .toast .btn-close {
        opacity: 0.8;
        transition: opacity 0.2s ease;
    }
    
    .toast .btn-close:hover {
        opacity: 1;
    }
    
    /* Styles pour les boutons avec couleur dynamique */
    .btn-dynamic-color {
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .btn-dynamic-color:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        filter: brightness(1.1);
    }
    
    .btn-dynamic-color:active {
        transform: translateY(0);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .color-preview {
        height: 50px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        text-shadow: 0 1px 2px rgba(0,0,0,0.3);
        border: 3px solid transparent;
        transition: all 0.2s ease;
    }
    
    .color-option.selected .color-preview {
        border-color: #333;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    
    .color-option-edit {
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    
    .color-option-edit:hover {
        transform: scale(1.05);
    }
    
    .color-option-edit.selected {
        transform: scale(1.1);
    }
    
    .color-option-edit.selected .color-preview {
        border-color: #333;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    
    .color-name {
        font-size: 12px;
    }
    
    /* 🎨 Optimisations mobiles pour les sélecteurs de couleur */
    @media (max-width: 768px) {
        .color-palette .row {
            margin: 0 -5px;
        }
        
        .color-palette .col-6 {
            padding: 0 5px;
        }
        
        .color-option, .color-option-edit {
            margin-bottom: 8px;
        }
        
        .color-preview {
            height: 60px !important;
            min-height: 60px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 8px !important;
            border: 2px solid rgba(255,255,255,0.3) !important;
            transition: all 0.2s ease !important;
        }
        
        .color-name {
            font-size: 11px !important;
            font-weight: 600 !important;
            text-shadow: 0 1px 2px rgba(0,0,0,0.5) !important;
            white-space: nowrap !important;
        }
        
        .color-option:hover, .color-option-edit:hover {
            transform: scale(1.02) !important;
        }
        
        .color-option.selected, .color-option-edit.selected {
            transform: scale(1.05) !important;
        }
        
        .color-option.selected .color-preview, .color-option-edit.selected .color-preview {
            border-color: #333 !important;
            box-shadow: 0 3px 8px rgba(0,0,0,0.4) !important;
        }
    }
    
    /* 🎨 Optimisations pour très petits écrans */
    @media (max-width: 480px) {
        .color-preview {
            height: 50px !important;
            min-height: 50px !important;
        }
        
        .color-name {
            font-size: 10px !important;
        }
        
        .color-palette .col-6 {
            padding: 0 3px;
        }
        
        .color-palette .row {
            margin: 0 -3px;
        }
    }
    
    /* 🎨 Sélecteur de couleur moderne */
    .modern-color-selector {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #dee2e6;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        position: relative;
        overflow: hidden;
    }
    
    .modern-color-selector::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #007bff, #28a745, #dc3545, #ffc107, #6f42c1, #fd7e14, #20c997, #e83e8c);
        border-radius: 16px 16px 0 0;
    }
    
    .color-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    
    .color-item, .color-item-edit {
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 8px;
        border-radius: 12px;
        position: relative;
    }
    
    .color-item:hover, .color-item-edit:hover {
        transform: translateY(-4px);
        background: rgba(255,255,255,0.8);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .color-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        position: relative;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        border: 3px solid transparent;
        overflow: hidden;
    }
    
    .color-circle::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: inherit;
        border-radius: 50%;
        z-index: 1;
    }
    
    .color-check {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0);
        z-index: 2;
        background: rgba(255,255,255,0.95);
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }
    
    .color-check i {
        color: #333;
        font-size: 12px;
        font-weight: bold;
    }
    
    .color-item.selected .color-circle,
    .color-item-edit.selected .color-circle {
        transform: scale(1.1);
        border-color: #333;
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
    
    .color-item.selected .color-check,
    .color-item-edit.selected .color-check {
        transform: translate(-50%, -50%) scale(1);
    }
    
    .color-label {
        margin-top: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #495057;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .color-item.selected .color-label,
    .color-item-edit.selected .color-label {
        color: #007bff;
        font-weight: 700;
    }
    
    .selected-color-preview {
        display: flex;
        align-items: center;
        background: rgba(255,255,255,0.9);
        border-radius: 12px;
        padding: 16px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .preview-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        border: 3px solid #fff;
    }
    
    .preview-circle i {
        color: white;
        font-size: 14px;
        font-weight: bold;
        text-shadow: 0 1px 2px rgba(0,0,0,0.3);
    }
    
    .preview-info {
        display: flex;
        flex-direction: column;
    }
    
    .preview-label {
        font-size: 11px;
        color: #6c757d;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .preview-name {
        font-size: 16px;
        font-weight: 700;
        color: #333;
        margin-top: 2px;
    }
    
    /* 🎨 Animations et effets */
    @keyframes colorPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    .color-item:active, .color-item-edit:active {
        animation: colorPulse 0.2s ease;
    }
    
    /* 🎨 Responsive pour mobile */
    @media (max-width: 768px) {
        .modern-color-selector {
            padding: 16px;
            border-radius: 12px;
        }
        
        .color-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .color-circle {
            width: 50px;
            height: 50px;
        }
        
        .color-check {
            width: 20px;
            height: 20px;
        }
        
        .color-check i {
            font-size: 10px;
        }
        
        .color-label {
            font-size: 11px;
        }
        
        .selected-color-preview {
            padding: 12px;
        }
        
        .preview-circle {
            width: 35px;
            height: 35px;
        }
        
        .preview-circle i {
            font-size: 12px;
        }
    }
    
    @media (max-width: 480px) {
        .color-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        
        .color-circle {
            width: 45px;
            height: 45px;
        }
        
        .color-check {
            width: 18px;
            height: 18px;
        }
        
        .color-check i {
            font-size: 9px;
        }
    }
    
    /* 🎯 Styles responsifs pour les boutons du header */
    .btn-responsive {
        font-weight: 600;
        border-radius: 10px;
        min-width: auto;
        white-space: nowrap;
        transition: all 0.3s ease;
    }
    
    /* Optimisations pour les boutons du header sur mobile */
    @media (max-width: 768px) {
        .btn-responsive {
            font-size: 0.8rem;
            padding: 0.375rem 0.75rem;
            min-width: 80px;
        }
        
        .btn-responsive .btn-text {
            font-size: 0.75rem;
        }
        
        .btn-responsive i {
            font-size: 0.8rem;
        }
    }
    
    @media (max-width: 576px) {
        .btn-responsive {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            min-width: 70px;
        }
        
        .btn-responsive .btn-text {
            font-size: 0.7rem;
        }
        
        .btn-responsive i {
            font-size: 0.75rem;
        }
    }
    
    /* Assurer que les boutons restent sur une ligne */
    .d-flex.flex-wrap.gap-2 {
        flex-wrap: nowrap;
    }
    
    @media (max-width: 576px) {
        .d-flex.flex-wrap.gap-2 {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
    
    .btn-responsive:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        filter: brightness(1.05);
    }
    
    .btn-responsive:active {
        transform: translateY(0);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .btn-responsive i {
        font-size: 0.9rem;
        transition: transform 0.3s ease;
    }
    
    .btn-responsive:hover i {
        transform: scale(1.05);
    }
    
    /* Responsive pour écrans <= 576px (très petits écrans) */
    @media (max-width: 576px) {
        .btn-responsive {
            width: 100%;
            justify-content: center;
            padding: 8px 12px;
            font-size: 0.8rem;
            margin-bottom: 0.5rem;
        }
        
        .btn-responsive .btn-text {
            display: inline;
        }
        
        .btn-responsive i {
            font-size: 0.9rem;
            margin-right: 8px !important;
        }
        
        /* Réorganiser le header sur très petits écrans */
        .d-flex.flex-column.flex-lg-row {
            gap: 1rem !important;
        }
        
        .d-flex.flex-column.flex-sm-row {
            flex-direction: column !important;
        }
    }
    
    /* Responsive pour écrans 577px - 768px (petits écrans) */
    @media (min-width: 577px) and (max-width: 768px) {
        .btn-responsive {
            padding: 8px 12px;
            font-size: 0.8rem;
            flex: 1;
            min-width: 0;
        }
        
        .btn-responsive .btn-text {
            display: inline;
        }
        
        .btn-responsive i {
            font-size: 0.9rem;
        }
        
        /* Permettre le wrap des boutons sur 2 lignes si nécessaire */
        .d-flex.flex-column.flex-sm-row {
            flex-wrap: wrap;
        }
    }
    
    /* Responsive pour écrans 769px - 992px (tablettes) */
    @media (min-width: 769px) and (max-width: 992px) {
        .btn-responsive {
            padding: 8px 12px;
            font-size: 0.8rem;
            white-space: nowrap;
        }
        
        .btn-responsive .btn-text {
            display: inline;
        }
        
        .btn-responsive i {
            font-size: 0.8rem;
        }
    }
    
    /* Responsive pour écrans 993px - 1200px (petits desktops) */
    @media (min-width: 993px) and (max-width: 1200px) {
        .btn-responsive {
            padding: 8px 14px;
            font-size: 0.85rem;
        }
        
        .btn-responsive .btn-text {
            display: inline;
        }
    }
    
    /* Responsive pour grands écrans >= 1201px */
    @media (min-width: 1201px) {
        .btn-responsive {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
        
        .btn-responsive .btn-text {
            display: inline;
        }
    }
    
    /* Animation pour les boutons */
    .btn-responsive::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
        z-index: 1;
    }
    
    .btn-responsive:hover::before {
        left: 100%;
    }
    
    .btn-responsive * {
        position: relative;
        z-index: 2;
    }
    
    /* Couleurs spécifiques améliorées */
    .btn-info.btn-responsive {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border-color: #17a2b8;
    }
    
    .btn-info.btn-responsive:hover {
        background: linear-gradient(135deg, #138496 0%, #0f6674 100%);
        border-color: #138496;
    }
    
    .btn-warning.btn-responsive {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        border-color: #ffc107;
        color: #212529 !important;
    }
    
    .btn-warning.btn-responsive:hover {
        background: linear-gradient(135deg, #e0a800 0%, #c69500 100%);
        border-color: #e0a800;
        color: #212529 !important;
    }
    
    .btn-success.btn-responsive {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        border-color: #28a745;
    }
    
    .btn-success.btn-responsive:hover {
        background: linear-gradient(135deg, #1e7e34 0%, #155724 100%);
        border-color: #1e7e34;
    }
    
    /* Focus et accessibilité */
    .btn-responsive:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(0,123,255,0.25);
    }
    
    .btn-responsive:focus-visible {
        outline: 2px solid #007bff;
        outline-offset: 2px;
    }
    
    /* États désactivés */
    .btn-responsive:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none !important;
        filter: none !important;
    }
    
    .btn-responsive:disabled:hover {
        transform: none !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
    }

    /* ========================================
       STYLES POUR LA RECHERCHE DES PILIERS
       ======================================== */

    /* Zone de recherche des piliers */
    #searchPiliers {
        border-radius: 8px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }

    #searchPiliers:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        transform: scale(1.02);
    }

    /* Surbrillance des résultats de recherche */
    .pilier-search-highlight {
        background-color: #fff3cd;
        color: #856404;
        padding: 2px 4px;
        border-radius: 4px;
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    /* Lignes cachées par la recherche */
    .search-hidden {
        display: none !important;
    }

    /* Message "aucun résultat" */
    .pilier-search-no-results {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        color: #856404;
    }

    .pilier-search-no-results .btn-outline-secondary {
        border-color: #856404;
        color: #856404;
    }

    .pilier-search-no-results .btn-outline-secondary:hover {
        background-color: #856404;
        color: white;
    }

    /* Animation pour les résultats de recherche */
    tbody tr:not(.search-hidden) {
        animation: fadeInPilier 0.3s ease;
    }

    @keyframes fadeInPilier {
        from { 
            opacity: 0; 
            transform: translateY(-5px); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0); 
        }
    }

    /* Responsive pour la recherche des piliers */
    @media (max-width: 768px) {
        #searchPiliers {
            font-size: 16px; /* Évite le zoom sur iOS */
        }
        
        .pilier-search-no-results {
            margin: 1rem 0.5rem;
            padding: 1rem;
        }
        
        .pilier-search-no-results .btn {
            width: 100%;
            margin-top: 0.5rem;
        }
    }

    /* ========================================
       FIN DES STYLES POUR LA RECHERCHE PILIERS
       ======================================== */

    /* Boutons extra-small pour le tableau */
    .btn-xs {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        line-height: 1.2;
        border-radius: 0.25rem;
        min-height: 24px;
    }

    .btn-xs i {
        font-size: 0.7rem;
    }

    .fa-xs {
        font-size: 0.7rem !important;
    }

    /* ========================================
       CORRECTION DES SCROLLBARS MULTIPLES SUR MOBILE
       ======================================== */
    
    /* Permettre le scroll dans toutes les directions sur mobile */
    @media (max-width: 768px) {
        /* Permettre le scroll dans toutes les directions sur le body principal */
        body {
            overflow-x: auto !important;  /* Permettre le scroll horizontal */
            overflow-y: auto !important;  /* Permettre le scroll vertical */
        }
        
        /* Permettre le scroll sur les conteneurs internes sur mobile */
        .container-fluid,
        .row,
        .col-12,
        .card,
        .card-body {
            overflow: visible !important;
        }
        
        /* Permettre le scroll sur les tableaux */
        .table-responsive {
            overflow-x: auto !important;
            overflow-y: auto !important;  /* Permettre le scroll vertical */
        }
        
        /* Permettre le scroll sur les modals et overlays */
        .modal,
        .modal-content,
        .modal-body {
            overflow: auto !important;  /* Permettre le scroll si nécessaire */
        }
        
        /* Permettre le scroll sur les éléments de navigation */
        .navbar,
        .navbar-nav,
        .dropdown-menu {
            overflow: visible !important;
        }
    }

    /* Correction spécifique pour très petits écrans */
    @media (max-width: 576px) {
        /* Supprimer tous les scrollbars non essentiels */
        * {
            scrollbar-width: none !important; /* Firefox */
            -ms-overflow-style: none !important; /* IE/Edge */
        }
        
        /* Masquer les scrollbars WebKit sur mobile */
        *::-webkit-scrollbar {
            display: none !important;
        }
        
        /* Permettre le scroll dans toutes les directions sur le body */
        body {
            overflow-y: auto !important;
            overflow-x: auto !important;  /* Permettre le scroll horizontal */
        }
        
        /* Permettre le scroll sur les tableaux */
        .table-responsive {
            overflow-x: auto !important;
            overflow-y: auto !important;  /* Permettre le scroll vertical */
            -webkit-overflow-scrolling: touch;
        }
    }

    /* ========================================
       FIN CORRECTION SCROLLBARS MULTIPLES
       ======================================== */
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center mb-4 gap-3">
                <h2 class="mb-0">
                    <i class="fas fa-layer-group me-2 text-success"></i>
                    Gestion des Piliers
                </h2>
                <div class="d-flex flex-wrap gap-2 w-100 w-lg-auto">
                    
                    <button type="button" class="btn btn-info btn-responsive btn-sm" onclick="openVueGeneraleModal()">
                        <i class="fas fa-chart-line me-1 me-md-2"></i>
                        <span class="btn-text d-none d-sm-inline">Vue Générale</span>
                        <span class="btn-text d-sm-none">Vue</span>
                    </button>
                    <button type="button" class="btn btn-warning btn-responsive btn-sm" onclick="showColorPreview()">
                        <i class="fas fa-palette me-1 me-md-2"></i>
                        <span class="btn-text d-none d-sm-inline">Aperçu Couleurs</span>
                        <span class="btn-text d-sm-none">Couleurs</span>
                    </button>
                    @if(Auth::user()->isAdminGeneral())
                    <button type="button" class="btn btn-success btn-responsive btn-sm" data-bs-toggle="modal" data-bs-target="#createPilierModal">
                        <i class="fas fa-plus me-1 me-md-2"></i>
                        <span class="btn-text d-none d-sm-inline">Nouveau Pilier</span>
                        <span class="btn-text d-sm-none">Nouveau</span>
                    </button>
                    @endif
                </div>
            </div>

            <!-- Tableau des piliers -->
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-list me-2"></i>
                    Liste des Piliers ({{ $piliers->count() }})
                </div>
                <div class="card-body">
                    @if($piliers->count() > 0)
                        <!-- Zone de recherche pour les piliers -->
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" 
                                       class="form-control" 
                                       id="searchPiliers" 
                                       placeholder="Rechercher dans les piliers (code, libellé, description)..."
                                       onkeyup="filterPiliers(this.value)">
                                <button class="btn btn-outline-secondary" 
                                        type="button" 
                                        onclick="clearPiliersSearch()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Recherchez par code (P1, P2...), libellé ou description
                                </small>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Code</th>
                                        <th>Libellé</th>
                                        <th>Description</th>
                                        <th>Progression</th>
                                        <th>Date d'échéance</th>
                                        <th>Objectifs Stratégiques</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($piliers as $pilier)
                                    <tr>
                                        <td>
                                                                     <span class="badge fs-6" style="background: {{ $pilier->color ?? '#007bff' }}; color: {{ $pilier->getTextColor($pilier->color ?? '#007bff') }};">{{ $pilier->code }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $pilier->libelle }}</strong>
                                        </td>
                                        <td>
                                            @if($pilier->description)
                                                {{ Str::limit($pilier->description, 50) }}
                                            @else
                                                <span class="text-muted">Aucune description</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column align-items-start">
                                                <div class="d-flex justify-content-between align-items-center w-100 mb-1">
                                                  
                                                    <span class="badge fw-bold" style="background: {{ $pilier->getHierarchicalColor(4) }}; color: {{ $pilier->getTextColor($pilier->getHierarchicalColor(4)) }};">
                                                        {{ number_format($pilier->taux_avancement, 2) }}%
                                                    </span>
                                                </div>
                                                <div class="progress mb-2 progress-compact" style="width: 100%; background: #e9ecef;">
                                                    <div class="progress-bar" 
                                                         style="width: {{ $pilier->taux_avancement }}%; background: {{ $pilier->getHierarchicalColor(4) }};"
                                                         role="progressbar" 
                                                         aria-valuenow="{{ $pilier->taux_avancement }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            @php
                                                $maxEcheance = $pilier->getMaxEcheanceDate();
                                            @endphp
                                            @if($maxEcheance)
                                                <span class="badge bg-warning text-dark" title="Date d'Échéance 
imale des sous-actions">
                                                    <i class="fas fa-calendar-alt me-1"></i>
                                                    {{ \Carbon\Carbon::parse($maxEcheance)->format('d/m/Y') }}
                                                </span>
                                            @else
                                                <span class="badge bg-light text-muted">
                                                    <i class="fas fa-calendar-times me-1"></i>
                                                    Aucune échéance
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $pilier->objectifsStrategiques->count() }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <!-- Bouton Vue hiérarchique V2 (nouveau) - accessible à tous -->
                                                <button type="button" 
                                                        class="btn btn-xs btn-outline-primary"
                                                        onclick="openPilierHierarchiqueV2({{ $pilier->id }})"
                                                        title="Vue hiérarchique V2 (nouveau)">
                                                    <i class="fas fa-eye fa-xs"></i>
                                                </button>
                                                
                                                {{-- Bouton Vue hiérarchique V1 (ancien) - masqué
                                                <button type="button" 
                                                        class="btn btn-xs btn-outline-info"
                                                        onclick="openPilierHierarchiqueModal({{ $pilier->id }})"
                                                        title="Vue hiérarchique V1 (ancien)">
                                                    <i class="fas fa-sitemap fa-xs"></i>
                                                </button>
                                                --}}
                                                
                                                <!-- Boutons d'édition et suppression - seulement pour les admins -->
                                                @if(Auth::user()->isAdminGeneral())
                                                <button type="button" class="btn btn-xs btn-outline-warning"
                                                        title="Modifier"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editPilierModal"
                                                        data-pilier-id="{{ $pilier->id }}"
                                                        data-pilier-code="{{ $pilier->code }}"
                                                        data-pilier-libelle="{{ $pilier->libelle }}"
                                                        data-pilier-description="{{ $pilier->description ?? '' }}"
                                                        data-pilier-color="{{ $pilier->color ?? '#007bff' }}"
                                                        onclick="chargerDonneesPilierEdit(this)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        title="Supprimer"
                                                        onclick="supprimerPilier({{ $pilier->id }}, '{{ addslashes($pilier->libelle) }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun pilier</h5>
                            <p class="text-muted">Commencez par créer votre premier pilier stratégique.</p>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createPilierModal">
                                <i class="fas fa-plus me-2"></i>
                                Créer le premier pilier
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Conteneur pour les notifications toast -->
<div id="toast-container" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>

<!-- Modal Créer Pilier -->
<div class="modal fade" id="createPilierModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouveau Pilier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createPilierForm">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Description optionnelle du pilier..."></textarea>
                    </div>
                    
                    <!-- 🎨 Sélecteur de couleur moderne -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-palette me-2"></i>Couleur du Pilier
                        </label>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Cette couleur sera utilisée pour identifier visuellement ce pilier et tous ses éléments hiérarchiques
                        </p>
                        
                        <!-- Sélecteur de couleur moderne -->
                        <div class="modern-color-selector">
                            <div class="color-grid">
                                <div class="color-item" data-color="#007bff" data-name="Bleu">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #00AE9E 0%, #008F82 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Bleu</span>
                                </div>
                                
                                <div class="color-item" data-color="#28a745" data-name="Vert">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Vert</span>
                                </div>
                                
                                <div class="color-item" data-color="#dc3545" data-name="Rouge">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Rouge</span>
                                </div>
                                
                                <div class="color-item" data-color="#ffc107" data-name="Jaune">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Jaune</span>
                                </div>
                                
                                <div class="color-item" data-color="#6f42c1" data-name="Violet">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #6f42c1 0%, #5a2d91 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Violet</span>
                                </div>
                                
                                <div class="color-item" data-color="#fd7e14" data-name="Orange">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #fd7e14 0%, #e55a00 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Orange</span>
                                </div>
                                
                                <div class="color-item" data-color="#20c997" data-name="Turquoise">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Turquoise</span>
                                </div>
                                
                                <div class="color-item" data-color="#e83e8c" data-name="Rose">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #e83e8c 0%, #d63384 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Rose</span>
                                </div>
                            </div>
                            
                            <!-- Indicateur de sélection -->
                            <div class="selected-color-preview">
                                <div class="preview-circle" id="selectedColorPreview" style="background: linear-gradient(135deg, #00AE9E 0%, #008F82 100%);">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="preview-info">
                                    <span class="preview-label">Couleur sélectionnée</span>
                                    <span class="preview-name" id="selectedColorName">Bleu</span>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="color" id="selected_color" value="#007bff">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Éditer Pilier -->
<div class="modal fade" id="editPilierModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier le Pilier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editPilierForm">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="pilier_id" id="editPilierId">
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" id="editPilierCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" id="editPilierLibelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="editPilierDescription" rows="3"></textarea>
                    </div>
                    
                    <!-- 🎨 Sélecteur de couleur moderne pour l'édition -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-palette me-2"></i>Couleur du Pilier
                        </label>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Cette couleur sera utilisée pour identifier visuellement ce pilier et tous ses éléments hiérarchiques
                        </p>
                        
                        <!-- Sélecteur de couleur moderne -->
                        <div class="modern-color-selector">
                            <div class="color-grid">
                                <div class="color-item-edit" data-color="#007bff" data-name="Bleu">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #00AE9E 0%, #008F82 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Bleu</span>
                                </div>
                                
                                <div class="color-item-edit" data-color="#28a745" data-name="Vert">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Vert</span>
                                </div>
                                
                                <div class="color-item-edit" data-color="#dc3545" data-name="Rouge">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Rouge</span>
                                </div>
                                
                                <div class="color-item-edit" data-color="#ffc107" data-name="Jaune">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Jaune</span>
                                </div>
                                
                                <div class="color-item-edit" data-color="#6f42c1" data-name="Violet">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #6f42c1 0%, #5a2d91 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Violet</span>
                                </div>
                                
                                <div class="color-item-edit" data-color="#fd7e14" data-name="Orange">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #fd7e14 0%, #e55a00 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Orange</span>
                                </div>
                                
                                <div class="color-item-edit" data-color="#20c997" data-name="Turquoise">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Turquoise</span>
                                </div>
                                
                                <div class="color-item-edit" data-color="#e83e8c" data-name="Rose">
                                    <div class="color-circle" style="background: linear-gradient(135deg, #e83e8c 0%, #d63384 100%);">
                                        <div class="color-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                    <span class="color-label">Rose</span>
                                </div>
                            </div>
                            
                            <!-- Indicateur de sélection -->
                            <div class="selected-color-preview">
                                <div class="preview-circle" id="editSelectedColorPreview" style="background: linear-gradient(135deg, #00AE9E 0%, #008F82 100%);">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="preview-info">
                                    <span class="preview-label">Couleur sélectionnée</span>
                                    <span class="preview-name" id="editSelectedColorName">Bleu</span>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="color" id="edit_selected_color" value="#007bff">
                    </div>
            </div>
            <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
            </form>
        </div>
    </div>
</div>



<!-- Modal Créer Objectif Stratégique -->
<div class="modal fade" id="createObjectifStrategiqueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouvel Objectif Stratégique</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createObjectifStrategiqueForm">
                <div class="modal-body">
                    <input type="hidden" name="pilier_id" id="createObjectifStrategiquePilierId">
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" id="createObjectifStrategiqueCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Owner</label>
                        <select class="form-select" name="owner_id">
                            <option value="">Sélectionner un owner</option>
                            @foreach(App\Models\User::whereHas('role', function($query) {
                                $query->whereIn('nom', ['admin_general', 'owner_os']);
                            })->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Éditer Objectif Stratégique -->
<div class="modal fade" id="editObjectifStrategiqueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier l'Objectif Stratégique</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editObjectifStrategiqueForm">
                <div class="modal-body">
                    <input type="hidden" name="objectif_id" id="editObjectifStrategiqueId">
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" id="editObjectifStrategiqueCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" id="editObjectifStrategiqueLibelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="editObjectifStrategiqueDescription" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilier *</label>
                        <select class="form-select" name="pilier_id" id="editObjectifStrategiquePilierId" required>
                            <option value="">Sélectionner un pilier</option>
                            @foreach(App\Models\Pilier::all() as $pilier)
                                <option value="{{ $pilier->id }}">{{ $pilier->code }} - {{ $pilier->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Owner</label>
                        <select class="form-select" name="owner_id" id="editObjectifStrategiqueOwnerId">
                            <option value="">Sélectionner un owner</option>
                            @foreach(App\Models\User::whereHas('role', function($query) {
                                $query->whereIn('nom', ['admin_general', 'owner_os']);
                            })->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Créer Objectif Spécifique -->
<div class="modal fade" id="createObjectifSpecifiqueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouvel Objectif Spécifique</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createObjectifSpecifiqueForm">
                <div class="modal-body">
                    <input type="hidden" name="objectif_strategique_id" id="createObjectifSpecifiqueObjectifStrategiqueId">
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" id="createObjectifSpecifiqueCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Owner</label>
                        <select class="form-select" name="owner_id">
                            <option value="">Sélectionner un owner</option>
                            @foreach(App\Models\User::whereHas('role', function($query) {
                                $query->whereIn('nom', ['admin_general', 'owner_os', 'owner_pil']);
                            })->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Éditer Objectif Spécifique -->
<div class="modal fade" id="editObjectifSpecifiqueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier l'Objectif Spécifique</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editObjectifSpecifiqueForm">
                <div class="modal-body">
                    <input type="hidden" name="objectif_id" id="editObjectifSpecifiqueId">
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" id="editObjectifSpecifiqueCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" id="editObjectifSpecifiqueLibelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="editObjectifSpecifiqueDescription" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Objectif Stratégique *</label>
                        <select class="form-select" name="objectif_strategique_id" id="editObjectifSpecifiqueObjectifStrategiqueId" required>
                            <option value="">Sélectionner un objectif stratégique</option>
                            @foreach(App\Models\ObjectifStrategique::all() as $objectifStrategique)
                                <option value="{{ $objectifStrategique->id }}">{{ $objectifStrategique->code_complet }} - {{ $objectifStrategique->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Owner</label>
                        <select class="form-select" name="owner_id" id="editObjectifSpecifiqueOwnerId">
                            <option value="">Sélectionner un owner</option>
                            @foreach(App\Models\User::whereHas('role', function($query) {
                                $query->whereIn('nom', ['admin_general', 'owner_os', 'owner_pil']);
                            })->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Créer Action -->
<div class="modal fade" id="createActionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouvelle Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createActionForm">
                <div class="modal-body">
                    <input type="hidden" name="objectif_specifique_id" id="createActionObjectifSpecifiqueId">
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" id="createActionCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Owner</label>
                        <select class="form-select" name="owner_id">
                            <option value="">Sélectionner un owner</option>
                            @foreach(App\Models\User::whereHas('role', function($query) {
                                $query->whereIn('nom', ['admin_general', 'owner_os', 'owner_pil', 'owner_action']);
                            })->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Éditer Action -->
<div class="modal fade" id="editActionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier l'Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editActionForm">
                <div class="modal-body">
                    <input type="hidden" name="action_id" id="editActionId">
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" id="editActionCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" id="editActionLibelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="editActionDescription" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Objectif Spécifique *</label>
                        <select class="form-select" name="objectif_specifique_id" id="editActionObjectifSpecifiqueId" required>
                            <option value="">Sélectionner un objectif spécifique</option>
                            @foreach(App\Models\ObjectifSpecifique::all() as $objectifSpecifique)
                                <option value="{{ $objectifSpecifique->id }}">{{ $objectifSpecifique->code_complet }} - {{ $objectifSpecifique->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Owner</label>
                        <select class="form-select" name="owner_id" id="editActionOwnerId">
                            <option value="">Sélectionner un owner</option>
                            @foreach(App\Models\User::whereHas('role', function($query) {
                                $query->whereIn('nom', ['admin_general', 'owner_os', 'owner_pil', 'owner_action']);
                            })->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Créer Sous-Action -->
<div class="modal fade" id="createSousActionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouvelle Sous-Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createSousActionForm">
                <div class="modal-body">
                    <input type="hidden" name="action_id" id="createSousActionActionId">
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" id="createSousActionCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Taux d'avancement (%) *</label>
                        <input type="number" class="form-control" name="taux_avancement" min="0" max="100" value="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date d'échéance</label>
                        <input type="date" class="form-control" name="date_echeance">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Owner</label>
                        <select class="form-select" name="owner_id">
                            <option value="">Sélectionner un owner</option>
                            @foreach(App\Models\User::whereHas('role', function($query) {
                                $query->whereIn('nom', ['admin_general', 'owner_os', 'owner_pil', 'owner_action', 'owner_sous_action']);
                            })->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Éditer Sous-Action -->
<div class="modal fade" id="editSousActionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier la Sous-Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editSousActionForm">
                <div class="modal-body">
                    <input type="hidden" name="sous_action_id" id="editSousActionId">
                    <div class="mb-3">
                        <label class="form-label">Code *</label>
                        <input type="text" class="form-control" name="code" id="editSousActionCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Libellé *</label>
                        <input type="text" class="form-control" name="libelle" id="editSousActionLibelle" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="editSousActionDescription" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Taux d'avancement (%) *</label>
                        <input type="number" class="form-control" name="taux_avancement" id="editSousActionTauxAvancement" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date d'échéance</label>
                        <input type="date" class="form-control" name="date_echeance" id="editSousActionDateEcheance">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Action *</label>
                        <select class="form-select" name="action_id" id="editSousActionActionId" required>
                            <option value="">Sélectionner une action</option>
                            @foreach(App\Models\Action::all() as $action)
                                <option value="{{ $action->id }}">{{ $action->code_complet }} - {{ $action->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Owner</label>
                        <select class="form-select" name="owner_id" id="editSousActionOwnerId">
                            <option value="">Sélectionner un owner</option>
                            @foreach(App\Models\User::whereHas('role', function($query) {
                                $query->whereIn('nom', ['admin_general', 'owner_os', 'owner_pil', 'owner_action', 'owner_sous_action']);
                            })->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Vue Générale Améliorée -->
<div class="modal fade" id="vueGeneraleModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <!-- Header avec navigation et filtres -->
            <div class="modal-header bg-gradient-primary text-white border-0">
                <div class="d-flex align-items-center w-100">
                    <div class="flex-grow-1">
                        <h4 class="modal-title mb-0">
                            <i class="fas fa-chart-network me-2"></i>
                            Vue Générale - Stratelia
                        </h4>
                        <small class="text-white-50">Vue d'ensemble complète de la hiérarchie stratégique</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-light btn-sm" onclick="toggleViewMode()">
                            <i class="fas fa-th-large me-1"></i>
                            <span id="viewModeText">Vue Tableau</span>
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm" onclick="exportVueGenerale()">
                            <i class="fas fa-download me-1"></i>
                            Exporter
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Barre d'outils avec filtres -->
            <div class="modal-toolbar bg-light border-bottom p-3">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" id="searchVueGenerale" placeholder="Rechercher...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="filterStatus">
                            <option value="">Tous les statuts</option>
                            <option value="success">Terminé</option>
                            <option value="warning">En cours</option>
                            <option value="danger">En retard</option>
                            <option value="secondary">Non démarré</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="filterOwner">
                            <option value="">Tous les owners</option>
                            <!-- Options chargées dynamiquement -->
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="refreshVueGenerale()">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm" onclick="toggleFilters()">
                                <i class="fas fa-filter"></i>
                                Filtres
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="modal-body p-0" style="height: calc(100vh - 200px);">
                <!-- Vue Tableau (par défaut) -->
                <div id="tableView" class="h-100">
                    <div class="table-responsive h-100">
                        <table class="table table-hover mb-0" id="tableauVueGenerale">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th class="text-center" style="width: 15%;">
                                        <i class="fas fa-bullseye me-1"></i>
                                        COMITÉ STRATÉGIQUE
                                    </th>
                                    <th class="text-center" style="width: 15%;">
                                        <i class="fas fa-list-check me-1"></i>
                                        COMITÉ DE PILOTAGE
                                    </th>
                                    <th class="text-center" style="width: 15%;">
                                        <i class="fas fa-tasks me-1"></i>
                                        ACTIONS
                                    </th>
                                    <th class="text-center" style="width: 15%;">
                                        <i class="fas fa-check-circle me-1"></i>
                                        SOUS-ACTIONS
                                    </th>
                                    <th class="text-center" style="width: 8%;">
                                        <i class="fas fa-percentage me-1"></i>
                                        PROGRESSION
                                    </th>
                                    <th class="text-center" style="width: 12%;">
                                        <i class="fas fa-user me-1"></i>
                                        OWNER
                                    </th>
                                    <th class="text-center" style="width: 10%;">
                                        <i class="fas fa-calendar me-1"></i>
                                        ÉCHÉANCE
                                    </th>
                                    <th class="text-center" style="width: 10%;">
                                        <i class="fas fa-info-circle me-1"></i>
                                        STATUT
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="tbodyVueGenerale">
                                <!-- Le contenu sera chargé dynamiquement -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Vue Cartes (alternative) -->
                <div id="cardView" class="h-100 d-none">
                    <div class="container-fluid h-100 p-4">
                        <div class="row" id="cardContainer">
                            <!-- Les cartes seront chargées dynamiquement -->
                        </div>
                    </div>
                </div>

                <!-- Indicateur de chargement -->
                <div id="loadingIndicator" class="d-none">
                    <div class="d-flex justify-content-center align-items-center h-100">
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                            <h5 class="text-muted">Chargement de la vue générale...</h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer avec statistiques -->
            <div class="modal-footer bg-light border-top">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div class="d-flex gap-3">
                        <div class="text-center">
                            <div class="h5 mb-0 text-success" id="statsCompleted">0</div>
                            <small class="text-muted">Terminés</small>
                        </div>
                        <div class="text-center">
                            <div class="h5 mb-0 text-warning" id="statsInProgress">0</div>
                            <small class="text-muted">En cours</small>
                        </div>
                        <div class="text-center">
                            <div class="h5 mb-0 text-danger" id="statsOverdue">0</div>
                            <small class="text-muted">En retard</small>
                        </div>
                        <div class="text-center">
                            <div class="h5 mb-0 text-secondary" id="statsNotStarted">0</div>
                            <small class="text-muted">Non démarrés</small>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge bg-success me-2">Terminé</span>
                        <span class="badge bg-warning me-2">En cours</span>
                        <span class="badge bg-danger me-2">En retard</span>
                        <span class="badge bg-secondary me-2">Non démarré</span>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                            <i class="fas fa-check me-2"></i>
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
        // Listener pour les toasts Livewire
        document.addEventListener('livewire:init', () => {
            Livewire.on('showToast', (event) => {
                console.log('🔍 [DEBUG] Toast event reçu:', event);
                // L'événement est un tableau avec un objet
                const toastData = event[0];
                showToast(toastData.type, toastData.message);
            });
            
            // Écouter les mises à jour de taux pour rafraîchir la page
            Livewire.on('refreshPilierList', () => {
                console.log('🔄 Rafraîchissement de la liste des piliers...');
                window.location.reload();
            });
            

        });

        // Fonction pour ouvrir le modal Livewire - SUPPRIMÉE

        // Fonction pour ouvrir la Vue Générale
        function openVueGeneraleModal() {
            console.log('🔍 [DEBUG] Ouverture de la Vue Générale');
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('openVueGeneraleModal');
            } else {
                console.error('❌ [ERROR] Livewire not initialized');
                alert('Erreur: Livewire n\'est pas initialisé');
            }
        }
        
        // Fonction pour ouvrir le modal Planning Global
        function openProjectPlanningModal() {
            console.log('📅 [DEBUG] Ouverture du Planning Global');
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('openProjectPlanningModal');
            } else {
                console.error('❌ [ERROR] Livewire not initialized');
                alert('Erreur: Livewire n\'est pas initialisé');
            }
        }


// Variables globales pour la navigation hiérarchique
let niveauActuel = 'pilier';
let historiqueNavigation = [];

// Fonction utilitaire pour échapper les caractères spéciaux dans les chaînes JavaScript
function escapeJsString(str) {
    if (!str) return '';
    return str.replace(/\\/g, '\\\\')
              .replace(/'/g, "\\'")
              .replace(/"/g, '\\"')
              .replace(/\n/g, '\\n')
              .replace(/\r/g, '\\r')
              .replace(/\t/g, '\\t');
}

// Fonction pour ouvrir la modale hiérarchique du pilier
function ouvrirModalPilier(button) {
    const pilierId = button.getAttribute('data-pilier-id');
    const code = button.getAttribute('data-pilier-code');
    const libelle = button.getAttribute('data-pilier-libelle');
    const description = button.getAttribute('data-pilier-description');
    const tauxAvancement = button.getAttribute('data-pilier-taux');
    const nbObjectifsStrategiques = button.getAttribute('data-pilier-count');

    // Réinitialiser la navigation
    historiqueNavigation = [];
    niveauActuel = 'pilier';

    // Charger les données du pilier
            chargerDonneesPilier(pilierId, code, libelle);
    
    // Afficher la modale
    const modal = new bootstrap.Modal(document.getElementById('hierarchieModal'));
    modal.show();
}

// Fonction pour charger les données du pilier dans la modale hiérarchique
function chargerDonneesPilier(pilierId, code, libelle, isRetour = false) {
    console.log('🚀 [DEBUG] chargerDonneesPilier appelée avec:', { pilierId, code, libelle, isRetour });
    
    const modalTitle = document.getElementById('hierarchieModalTitle');
    const modalBody = document.getElementById('hierarchieModalBody');
    const btnRetour = document.getElementById('btnRetour');

    // Ne modifier le titre que si ce n'est pas un retour
    if (!isRetour) {
    modalTitle.textContent = `Détails du Pilier ${code}`;
    }
    btnRetour.style.display = 'none';

    // Afficher un indicateur de chargement
    modalBody.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary mb-3" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <h5 class="text-muted">Chargement des données du pilier...</h5>
        </div>
    `;

    console.log('🌐 [DEBUG] Appel AJAX vers:', `/api/piliers/${pilierId}/objectifs-strategiques`);

    // Charger les objectifs stratégiques via AJAX
    fetch(`/api/piliers/${pilierId}/objectifs-strategiques`)
        .then(response => {
            console.log('📡 [DEBUG] Réponse reçue:', { status: response.status, statusText: response.statusText });
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('📊 [DEBUG] Données reçues:', data);
            let objectifsStrategiquesHtml = '';
            if (data.objectifs_strategiques && data.objectifs_strategiques.length > 0) {
                data.objectifs_strategiques.forEach(objectif => {
                    objectifsStrategiquesHtml += `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <span class="badge bg-info me-2">${code}.${objectif.code}</span>
                                    </h6>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                onclick="voirObjectifStrategique(${objectif.id}, '${escapeJsString(objectif.code)}', '${escapeJsString(objectif.libelle)}', ${pilierId}, '${escapeJsString(code)}', '${escapeJsString(libelle)}')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                                onclick="modifierObjectifStrategique(${objectif.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Objectif:</strong>
                                        <p class="mb-0 text-dark">${escapeJsString(objectif.libelle)}</p>
                                    </div>
                                    ${objectif.description ? `
                                    <div class="mb-3">
                                        <strong>Description:</strong>
                                        <p class="mb-0 text-muted small">${escapeJsString(objectif.description)}</p>
                                    </div>
                                    ` : ''}
                                    <div class="mb-3">
                                        <strong>Owner:</strong>
                                        <div class="mt-1">
                                        ${objectif.owner ? `<span class="badge bg-success"><i class="fas fa-user me-1"></i>${objectif.owner.name || objectif.owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                    </div>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Pourcentage:</strong>
                                        <div class="progress mt-1" style="height: 12px;">
                                            <div class="progress-bar bg-success" style="width: ${objectif.taux_avancement}%" role="progressbar" aria-valuenow="${objectif.taux_avancement}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <div class="text-center mt-1">
                                            <span class="badge bg-success fs-6">${objectif.taux_avancement}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            } else {
                objectifsStrategiquesHtml = `
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-bullseye fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun objectif stratégique</h5>
                            <p class="text-muted">Ce pilier n'a pas encore d'objectifs stratégiques.</p>
                            <button type="button" class="btn btn-dynamic-color" onclick="ajouterObjectifStrategique(${pilierId})" style="background: ${data.color || '#007bff'}; border-color: ${data.color || '#007bff'}; color: white; font-weight: 600; padding: 12px 24px; font-size: 1.1rem;">
                                <i class="fas fa-plus me-2"></i>
                                Créer le premier objectif
                            </button>
                        </div>
                    </div>
                `;
            }

            console.log('🔨 [DEBUG] Génération du HTML pour le modal...');
            
            const modalHtml = `
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-info-circle me-2"></i>
                                Détails du Pilier
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>Code:</strong>
                                        <span class="badge bg-primary fs-6">${code}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Libellé:</strong>
                                        <h5 class="text-dark">${libelle}</h5>
                                    </div>
                                </div>
                                ${data.description ? `<div class="mb-3"><strong>Description:</strong><p class="mb-0 text-muted">${escapeJsString(data.description)}</p></div>` : ''}
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Progression:</strong>
                                        <div class="progress mt-1" style="height: 20px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: ${data.taux_avancement || 0}%" aria-valuenow="${data.taux_avancement || 0}" aria-valuemin="0" aria-valuemax="100">${data.taux_avancement || 0}%</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Objectifs Stratégiques:</strong> ${data.objectifs_strategiques ? data.objectifs_strategiques.length : 0}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-line me-2"></i>
                                Statistiques
                            </div>
                            <div class="card-body">
                                <div class="text-center">
                                    <h2 class="text-success mb-3">${data.taux_avancement || 0}%</h2>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <h4 class="text-muted">${data.objectifs_strategiques ? data.objectifs_strategiques.length : 0}</h4>
                                            <small class="text-muted">Objectifs Stratégiques</small>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="text-success">${data.objectifs_strategiques ? data.objectifs_strategiques.filter(o => o.taux_avancement == 100).length : 0}</h4>
                                            <small class="text-muted">Terminés</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-success">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-bullseye me-2"></i>
                            Objectifs Stratégiques (${data.objectifs_strategiques ? data.objectifs_strategiques.length : 0})
                        </div>
                        <button type="button" class="btn btn-light btn-sm" onclick="ajouterObjectifStrategique(${pilierId})">
                            <i class="fas fa-plus me-1"></i>
                            Ajouter un Objectif
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            ${objectifsStrategiquesHtml}
                        </div>
                    </div>
                </div>
            `;
            
            console.log('📝 [DEBUG] HTML généré, longueur:', modalHtml.length);
            console.log('📝 [DEBUG] Premiers 500 caractères du HTML:', modalHtml.substring(0, 500));
            
            // Assigner le HTML au modal
            modalBody.innerHTML = modalHtml;
            
            // Appliquer la couleur dynamique aux boutons
            applyDynamicColorToButtons(data.color);
            
            console.log('✅ [DEBUG] HTML assigné au modal avec succès');
        })
        .catch(error => {
            console.error('💥 [DEBUG] Erreur lors du chargement:', error);
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Erreur lors du chargement des données</h5>
                    <p class="mb-0">Détails: ${error.message}</p>
                    <button type="button" class="btn btn-primary mt-3" onclick="chargerDonneesPilier(${pilierId}, '${code}', '${libelle}')">
                        <i class="fas fa-redo me-2"></i>Réessayer
                                        </button>
                        </div>
                    `;
                });
}



// Fonction pour retourner au niveau précédent (nouvelle approche)
function retourNiveauPrecedent() {
    console.log('🔄 [DEBUG] Retour au niveau précédent');
    
    if (currentAction) {
        // Retour vers l'objectif spécifique
        voirObjectifSpecifique(currentObjectifSpecifique.id, currentObjectifSpecifique.code, currentObjectifSpecifique.libelle);
    } else if (currentObjectifSpecifique) {
        // Retour vers l'objectif stratégique
        if (currentObjectifStrategique && currentPilier) {
            voirObjectifStrategique(currentObjectifStrategique.id, currentObjectifStrategique.code, currentObjectifStrategique.libelle, currentPilier.id, currentPilier.code, currentPilier.libelle);
        } else {
            retourPiliers();
        }
    } else if (currentObjectifStrategique) {
        // Retour vers le pilier
        if (currentPilier) {
            voirPilier(currentPilier.id, currentPilier.code, currentPilier.libelle);
        } else {
            retourPiliers();
        }
    } else {
        // Retour vers la liste des piliers
        retourPiliers();
    }
}

// Gestion des formulaires avec indicateurs de chargement
document.getElementById('createPilierForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    console.log('🚀 [DEBUG] Soumission du formulaire de création de pilier');
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Afficher l'indicateur de chargement
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Création...';
    submitBtn.disabled = true;
    
    const formData = new FormData(this);
    
    // Log des données du formulaire
    console.log('📋 [DEBUG] Données du formulaire:', {
        code: formData.get('code'),
        libelle: formData.get('libelle'),
        description: formData.get('description'),
        color: formData.get('color')
    });
    
    fetch('{{ route("piliers.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('📡 [DEBUG] Réponse reçue:', { status: response.status, statusText: response.statusText });
        
        // Vérifier si la réponse est OK
        if (!response.ok) {
            throw new Error(`Erreur HTTP: ${response.status} ${response.statusText}`);
        }
        
        // Vérifier le type de contenu
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('La réponse n\'est pas au format JSON');
        }
        
        return response.json();
    })
    .then(data => {
        console.log('📊 [DEBUG] Données de réponse:', data);
        
        if (data.success) {
            showToast('success', 'Pilier créé avec succès !');
            
            // Fermer la modale
            const modal = bootstrap.Modal.getInstance(document.getElementById('createPilierModal'));
            modal.hide();
            
            // Recharger la page après un court délai
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showToast('error', 'Erreur lors de la création : ' + data.message);
            // Restaurer le bouton
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            // NE PAS recharger la page en cas d'erreur
        }
    })
    .catch(error => {
        console.error('❌ [ERROR] Erreur lors de la création:', error);
        showToast('error', 'Erreur lors de la création. Veuillez réessayer.');
        // Restaurer le bouton
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        // NE PAS recharger la page en cas d'erreur
    });
});

document.getElementById('editPilierForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    console.log('✏️ [DEBUG] Soumission du formulaire de modification de pilier');
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Afficher l'indicateur de chargement
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sauvegarde...';
    submitBtn.disabled = true;
    
    const formData = new FormData(this);
    const pilierId = document.getElementById('editPilierId').value;
    
    // Ajouter la méthode PUT pour Laravel
    formData.append('_method', 'PUT');
    
    // Log des données du formulaire
    console.log('📋 [DEBUG] Données du formulaire de modification:', {
        pilierId: pilierId,
        code: formData.get('code'),
        libelle: formData.get('libelle'),
        description: formData.get('description'),
        color: formData.get('color')
    });
    
    fetch(`/piliers/${pilierId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('📡 [DEBUG] Réponse reçue:', { status: response.status, statusText: response.statusText });
        
        // Vérifier si la réponse est OK
        if (!response.ok) {
            throw new Error(`Erreur HTTP: ${response.status} ${response.statusText}`);
        }
        
        // Vérifier le type de contenu
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('La réponse n\'est pas au format JSON');
        }
        
        return response.json();
    })
    .then(data => {
        console.log('📊 [DEBUG] Données de réponse:', data);
        
        if (data.success) {
            showToast('success', 'Pilier modifié avec succès !');
            
            // Fermer la modale
            const modal = bootstrap.Modal.getInstance(document.getElementById('editPilierModal'));
            modal.hide();
            
            // Recharger la page après un court délai
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showToast('error', 'Erreur lors de la modification : ' + data.message);
            // Restaurer le bouton
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            // NE PAS recharger la page en cas d'erreur
        }
    })
    .catch(error => {
        console.error('❌ [ERROR] Erreur lors de la modification:', error);
        showToast('error', 'Erreur lors de la modification. Veuillez réessayer.');
        // Restaurer le bouton
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        // NE PAS recharger la page en cas d'erreur
    });
});

document.getElementById('createObjectifStrategiqueForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    console.log('🚀 [DEBUG] Soumission du formulaire de création d\'objectif stratégique');
    
    // Récupérer les données du formulaire
    const code = document.getElementById('createObjectifStrategiqueCode').value;
    const libelle = document.getElementById('createObjectifStrategiqueLibelle').value;
    const description = document.getElementById('createObjectifStrategiqueDescription').value;
    const pilierId = document.getElementById('createObjectifStrategiquePilierId').value;
    const ownerId = document.getElementById('createObjectifStrategiqueOwnerId').value;
    
    console.log('📊 [DEBUG] Données du formulaire:', {
        code, libelle, description, pilierId, ownerId
    });
    
    // Préparer les données JSON
    const data = {
        code: code,
        libelle: libelle,
        description: description,
        pilier_id: pilierId,
        owner_id: ownerId || null
    };
    
    console.log('📤 [DEBUG] Données à envoyer:', data);
    
    fetch(`/api/objectifs-strategiques`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('📡 [DEBUG] Réponse reçue:', { status: response.status, statusText: response.statusText });
        return response.json();
    })
    .then(data => {
        console.log('📊 [DEBUG] Données de réponse:', data);
        
        if (data.success) {
            // Fermer la modale de création
            const modal = bootstrap.Modal.getInstance(document.getElementById('createObjectifStrategiqueModal'));
            modal.hide();
            
            // Recharger les données du pilier pour mettre à jour la liste
            const button = document.querySelector(`button[data-pilier-id="${pilierId}"]`);
            if (button) {
                ouvrirModalPilier(button);
            }
            
            showToast('success', 'Objectif stratégique créé avec succès !');
        } else {
            // Gestion spécifique des erreurs de validation
            if (data.errors) {
                let errorMessage = 'Erreurs de validation :\n';
                Object.keys(data.errors).forEach(field => {
                    errorMessage += `- ${field}: ${data.errors[field][0]}\n`;
                });
                alert(errorMessage);
            } else if (data.message) {
            alert('Erreur lors de la création : ' + data.message);
            } else {
                alert('Erreur lors de la création.');
            }
        }
    })
    .catch(error => {
        console.error('💥 [DEBUG] Erreur:', error);
        alert('Erreur lors de la création : ' + error.message);
    });
});

document.getElementById('editObjectifStrategiqueForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    console.log('🚀 [DEBUG] Soumission du formulaire d\'édition d\'objectif stratégique');
    
    // Récupérer les données du formulaire
    const objectifId = document.getElementById('editObjectifStrategiqueId').value;
    const code = document.getElementById('editObjectifStrategiqueCode').value;
    const libelle = document.getElementById('editObjectifStrategiqueLibelle').value;
    const description = document.getElementById('editObjectifStrategiqueDescription').value;
    const pilierId = document.getElementById('editObjectifStrategiquePilierId').value;
    const ownerId = document.getElementById('editObjectifStrategiqueOwnerId').value;
    
    console.log('📊 [DEBUG] Données du formulaire:', {
        objectifId, code, libelle, description, pilierId, ownerId
    });
    
    // Préparer les données JSON
    const data = {
        code: code,
        libelle: libelle,
        description: description,
        pilier_id: pilierId,
        owner_id: ownerId || null
    };
    
    console.log('📤 [DEBUG] Données à envoyer:', data);
    
    fetch(`/api/objectifs-strategiques/${objectifId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('📡 [DEBUG] Réponse reçue:', { status: response.status, statusText: response.statusText });
        return response.json();
    })
    .then(data => {
        console.log('📊 [DEBUG] Données de réponse:', data);
        
        if (data.success) {
            // Fermer la modale d'édition
            const modal = bootstrap.Modal.getInstance(document.getElementById('editObjectifStrategiqueModal'));
            modal.hide();
            
            // Recharger les données du pilier pour mettre à jour la liste
            const button = document.querySelector(`button[data-pilier-id="${pilierId}"]`);
            if (button) {
                ouvrirModalPilier(button);
            }
            
            showToast('success', 'Objectif stratégique modifié avec succès !');
        } else {
            // Gestion spécifique des erreurs de validation
            if (data.errors) {
                let errorMessage = 'Erreurs de validation :\n';
                Object.keys(data.errors).forEach(field => {
                    errorMessage += `- ${field}: ${data.errors[field][0]}\n`;
                });
                alert(errorMessage);
            } else if (data.message) {
            alert('Erreur lors de la modification : ' + data.message);
            } else {
                alert('Erreur lors de la modification.');
            }
        }
    })
    .catch(error => {
        console.error('💥 [DEBUG] Erreur:', error);
        alert('Erreur lors de la modification : ' + error.message);
    });
});

document.getElementById('createObjectifSpecifiqueForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('_token', '{{ csrf_token() }}');
    const objectifStrategiqueId = document.getElementById('createObjectifSpecifiqueObjectifStrategiqueId').value;
    
    fetch(`/api/objectifs-specifiques`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Fermer la modale de création
            const modal = bootstrap.Modal.getInstance(document.getElementById('createObjectifSpecifiqueModal'));
            modal.hide();
            
            // Recharger dynamiquement le contenu de l'objectif stratégique
            // Extraire les informations de l'objectif stratégique depuis le titre de la modale
            const modalTitle = document.getElementById('hierarchieModalTitle').textContent;
            const codeMatch = modalTitle.match(/OS\d+/);
            const code = codeMatch ? codeMatch[0] : 'OS1';
            
            // Extraire le libellé depuis le titre
            const libelleMatch = modalTitle.match(/Détails de l'Objectif Stratégique (.+)/);
            const libelle = libelleMatch ? libelleMatch[1] : '';
            
            rechargerObjectifStrategique(objectifStrategiqueId, code, libelle);
        } else {
            // Gestion spécifique des erreurs de validation
            if (data.errors && data.errors.code) {
                alert('Erreur de code : ' + data.errors.code[0]);
            } else if (data.message) {
            alert('Erreur lors de la création : ' + data.message);
            } else {
                alert('Erreur lors de la création.');
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la création.');
    });
});

document.getElementById('editObjectifSpecifiqueForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const objectifId = document.getElementById('editObjectifSpecifiqueId').value;
    const objectifStrategiqueId = document.getElementById('editObjectifSpecifiqueObjectifStrategiqueId').value;
    
    // Collecter les données du formulaire
    const formData = {
        code: document.getElementById('editObjectifSpecifiqueCode').value,
        libelle: document.getElementById('editObjectifSpecifiqueLibelle').value,
        description: document.getElementById('editObjectifSpecifiqueDescription').value,
        objectif_strategique_id: objectifStrategiqueId,
        owner_id: document.getElementById('editObjectifSpecifiqueOwnerId').value
    };
    
    fetch(`/api/objectifs-specifiques/${objectifId}`, {
        method: 'PUT',
        body: JSON.stringify(formData),
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Fermer la modale d'édition
            const modal = bootstrap.Modal.getInstance(document.getElementById('editObjectifSpecifiqueModal'));
            modal.hide();
            
            // Recharger dynamiquement le contenu de l'objectif stratégique
            const modalTitle = document.getElementById('hierarchieModalTitle').textContent;
            const codeMatch = modalTitle.match(/OS\d+/);
            const code = codeMatch ? codeMatch[0] : 'OS1';
            
            // Extraire le libellé depuis le titre
            const libelleMatch = modalTitle.match(/Détails de l'Objectif Stratégique (.+)/);
            const libelle = libelleMatch ? libelleMatch[1] : '';
            
            rechargerObjectifStrategique(objectifStrategiqueId, code, libelle);
        } else {
            // Gestion spécifique des erreurs de validation
            if (data.errors && data.errors.code) {
                alert('Erreur de code : ' + data.errors.code[0]);
            } else if (data.message) {
            alert('Erreur lors de la modification : ' + data.message);
            } else {
                alert('Erreur lors de la modification.');
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la modification.');
    });
});

document.getElementById('createActionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('_token', '{{ csrf_token() }}');
    const objectifSpecifiqueId = document.getElementById('createActionObjectifSpecifiqueId').value;
    
    fetch(`/api/actions`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Fermer la modale de création
            const modal = bootstrap.Modal.getInstance(document.getElementById('createActionModal'));
            modal.hide();
            
            // Recharger dynamiquement le contenu de l'objectif spécifique
            // Extraire les informations de l'objectif spécifique depuis le titre de la modale
            const modalTitle = document.getElementById('hierarchieModalTitle').textContent;
            const codeMatch = modalTitle.match(/PIL\d+/);
            const code = codeMatch ? codeMatch[0] : 'PIL1';
            
            // Extraire le libellé depuis le titre
            const libelleMatch = modalTitle.match(/Détails de l'Objectif Spécifique (.+)/);
            const libelle = libelleMatch ? libelleMatch[1] : '';
            
            rechargerObjectifSpecifique(objectifSpecifiqueId, code, libelle);
        } else {
            // Gestion spécifique des erreurs de validation
            if (data.errors && data.errors.code) {
                alert('Erreur de code : ' + data.errors.code[0]);
            } else if (data.message) {
            alert('Erreur lors de la création : ' + data.message);
            } else {
                alert('Erreur lors de la création.');
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la création.');
    });
});

document.getElementById('editActionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const actionId = document.getElementById('editActionId').value;
    const objectifSpecifiqueId = document.getElementById('editActionObjectifSpecifiqueId').value;
    
    // Collecter les données du formulaire
    const formData = {
        code: document.getElementById('editActionCode').value,
        libelle: document.getElementById('editActionLibelle').value,
        description: document.getElementById('editActionDescription').value,
        objectif_specifique_id: objectifSpecifiqueId,
        owner_id: document.getElementById('editActionOwnerId').value
    };
    
    fetch(`/api/actions/${actionId}`, {
        method: 'PUT',
        body: JSON.stringify(formData),
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Fermer la modale d'édition
            const modal = bootstrap.Modal.getInstance(document.getElementById('editActionModal'));
            modal.hide();
            
            // Recharger dynamiquement le contenu de l'objectif spécifique
            const modalTitle = document.getElementById('hierarchieModalTitle').textContent;
            const codeMatch = modalTitle.match(/PIL\d+/);
            const code = codeMatch ? codeMatch[0] : 'PIL1';
            
            // Extraire le libellé depuis le titre
            const libelleMatch = modalTitle.match(/Détails de l'Objectif Spécifique (.+)/);
            const libelle = libelleMatch ? libelleMatch[1] : '';
            
            rechargerObjectifSpecifique(objectifSpecifiqueId, code, libelle);
        } else {
            // Gestion spécifique des erreurs de validation
            if (data.errors && data.errors.code) {
                alert('Erreur de code : ' + data.errors.code[0]);
            } else if (data.message) {
            alert('Erreur lors de la modification : ' + data.message);
            } else {
                alert('Erreur lors de la modification.');
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la modification.');
    });
});

document.getElementById('createSousActionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    console.log('🚀 [DEBUG] Début de la création de sous-action');
    
    const formData = new FormData(this);
    formData.append('_token', '{{ csrf_token() }}');
    const actionId = document.getElementById('createSousActionActionId').value;
    
    console.log('📋 [DEBUG] Données du formulaire:');
    console.log('- Action ID:', actionId);
    console.log('- Code:', formData.get('code'));
    console.log('- Libellé:', formData.get('libelle'));
    console.log('- Description:', formData.get('description'));
    console.log('- Taux d\'avancement:', formData.get('taux_avancement'));
    console.log('- Date d\'échéance:', formData.get('date_echeance'));
    console.log('- Owner ID:', formData.get('owner_id'));
    console.log('- CSRF Token:', formData.get('_token'));
    
    console.log('🌐 [DEBUG] Envoi de la requête POST vers /api/sous-actions');
    
    fetch(`/api/sous-actions`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('📡 [DEBUG] Réponse reçue:');
        console.log('- Status:', response.status);
        console.log('- Status Text:', response.statusText);
        console.log('- Headers:', response.headers);
        
        if (!response.ok) {
            console.error('❌ [DEBUG] Erreur HTTP:', response.status, response.statusText);
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return response.json();
    })
    .then(data => {
        console.log('📊 [DEBUG] Données reçues:', data);
        
        if (data.success) {
            console.log('✅ [DEBUG] Création réussie, fermeture de la modale');
            
            // Fermer la modale de création
            const modal = bootstrap.Modal.getInstance(document.getElementById('createSousActionModal'));
            modal.hide();
            
            console.log('🔄 [DEBUG] Rechargement de l\'action...');
            
            // Recharger dynamiquement le contenu de l'action
            // Extraire les informations de l'action depuis le titre de la modale
            const modalTitle = document.getElementById('hierarchieModalTitle').textContent;
            console.log('📝 [DEBUG] Titre de la modale:', modalTitle);
            
            const codeMatch = modalTitle.match(/ACT\d+/);
            const code = codeMatch ? codeMatch[0] : 'ACT1';
            console.log('🔍 [DEBUG] Code extrait:', code);
            
            // Extraire le libellé depuis le titre
            const libelleMatch = modalTitle.match(/Détails de l'Action (.+)/);
            const libelle = libelleMatch ? libelleMatch[1] : '';
            console.log('🔍 [DEBUG] Libellé extrait:', libelle);
            
            console.log('🔄 [DEBUG] Appel de rechargerAction avec:', { actionId, code, libelle });
            rechargerAction(actionId, code, libelle);
            
            console.log('✅ [DEBUG] Processus de création terminé avec succès');
        } else {
            console.error('❌ [DEBUG] Erreur de création:', data);
            
            // Gestion spécifique des erreurs de validation
            if (data.errors && data.errors.code) {
                console.error('❌ [DEBUG] Erreur de code:', data.errors.code[0]);
                alert('Erreur de code : ' + data.errors.code[0]);
            } else if (data.errors && data.errors.libelle) {
                console.error('❌ [DEBUG] Erreur de libellé:', data.errors.libelle[0]);
                alert('Erreur de libellé : ' + data.errors.libelle[0]);
            } else if (data.errors && data.errors.taux_avancement) {
                console.error('❌ [DEBUG] Erreur de taux d\'avancement:', data.errors.taux_avancement[0]);
                alert('Erreur de taux d\'avancement : ' + data.errors.taux_avancement[0]);
            } else if (data.message) {
                console.error('❌ [DEBUG] Message d\'erreur:', data.message);
            alert('Erreur lors de la création : ' + data.message);
            } else {
                console.error('❌ [DEBUG] Erreur inconnue');
                alert('Erreur lors de la création.');
            }
        }
    })
    .catch(error => {
        console.error('💥 [DEBUG] Erreur fatale:', error);
        console.error('💥 [DEBUG] Stack trace:', error.stack);
        alert('Erreur lors de la création: ' + error.message);
    });
});

document.getElementById('editSousActionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('_token', '{{ csrf_token() }}');
    const sousActionId = document.getElementById('editSousActionId').value;
    const actionId = document.getElementById('editSousActionActionId').value;
    
    fetch(`/api/sous-actions/${sousActionId}`, {
        method: 'PUT',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Fermer la modale d'édition
            const modal = bootstrap.Modal.getInstance(document.getElementById('editSousActionModal'));
            modal.hide();
            
            // Recharger dynamiquement le contenu de l'action
            const modalTitle = document.getElementById('hierarchieModalTitle').textContent;
            const codeMatch = modalTitle.match(/ACT\d+/);
            const code = codeMatch ? codeMatch[0] : 'ACT1';
            
            // Extraire le libellé depuis le titre
            const libelleMatch = modalTitle.match(/Détails de l'Action (.+)/);
            const libelle = libelleMatch ? libelleMatch[1] : '';
            
            rechargerAction(actionId, code, libelle);
        } else {
            // Gestion spécifique des erreurs de validation
            if (data.errors && data.errors.code) {
                alert('Erreur de code : ' + data.errors.code[0]);
            } else if (data.message) {
            alert('Erreur lors de la modification : ' + data.message);
            } else {
                alert('Erreur lors de la modification.');
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la modification.');
    });
});

function supprimerPilier(pilierId, libelle) {
    console.log('🗑️ [DEBUG] Tentative de suppression du pilier:', pilierId, libelle);
    
    // Vérifier d'abord si le pilier a des objectifs stratégiques
    fetch(`/api/piliers/${pilierId}/objectifs-strategiques`)
        .then(response => response.json())
        .then(data => {
            const hasObjectifs = data.objectifs_strategiques && data.objectifs_strategiques.length > 0;
            
            if (hasObjectifs) {
                // Le pilier a des objectifs stratégiques - impossible de le supprimer
                showToast('error', `Impossible de supprimer le pilier "${libelle}" car il contient des objectifs stratégiques.`);
                return;
            }
            
            // Vérifier s'il y a des sous-actions via la hiérarchie
            let hasSubActions = false;
            if (data.objectifs_strategiques) {
                for (const objectif of data.objectifs_strategiques) {
                    if (objectif.objectifs_specifiques_count > 0) {
                        hasSubActions = true;
                        break;
                    }
                }
            }
            
            if (hasSubActions) {
                showToast('error', `Impossible de supprimer le pilier "${libelle}" car il contient des actions et sous-actions.`);
                return;
            }
            
            // Le pilier peut être supprimé - demander confirmation
            if (confirm(`Êtes-vous sûr de vouloir supprimer le pilier "${libelle}" ?\n\n⚠️  ATTENTION : Cette action est irréversible !`)) {
                // Trouver le bouton de suppression et le désactiver
                const deleteBtn = document.querySelector(`button[onclick*="supprimerPilier(${pilierId}"]`);
                const originalHTML = deleteBtn ? deleteBtn.innerHTML : '';
                
                // Afficher l'indicateur de chargement
                if (deleteBtn) {
                    deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    deleteBtn.disabled = true;
                }
                
                // Créer un formulaire temporaire pour la suppression
                const formData = new FormData();
                formData.append('_method', 'DELETE');
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                
                fetch(`/piliers/${pilierId}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('success', `Pilier "${libelle}" supprimé avec succès !`);
                        window.location.reload();
                    } else {
                        showToast('error', 'Erreur lors de la suppression : ' + data.message);
                        // Restaurer le bouton
                        if (deleteBtn) {
                            deleteBtn.innerHTML = originalHTML;
                            deleteBtn.disabled = false;
                        }
                    }
                })
                .catch(error => {
                    console.error('❌ [ERROR] Erreur lors de la suppression:', error);
                    showToast('error', 'Erreur lors de la suppression.');
                    // Restaurer le bouton
                    if (deleteBtn) {
                        deleteBtn.innerHTML = originalHTML;
                        deleteBtn.disabled = false;
                    }
                });
            }
        })
        .catch(error => {
            console.error('❌ [ERROR] Erreur lors de la vérification des objectifs:', error);
            showToast('error', 'Erreur lors de la vérification des données du pilier.');
        });
}

// Fonction pour ajouter une sous-action
function ajouterSousAction(actionId) {
    console.log('🚀 [DEBUG] ajouterSousAction appelée avec actionId:', actionId);
    
    // Afficher la modale de création de sous-action
    const modal = new bootstrap.Modal(document.getElementById('createSousActionModal'));
    
    // Pré-remplir l'action sélectionnée
    document.getElementById('createSousActionActionId').value = actionId;
    console.log('📝 [DEBUG] Action ID pré-rempli:', actionId);
    
    // Suggérer un code basé sur les sous-actions existantes
    console.log('🔍 [DEBUG] Récupération des codes existants...');
    fetch(`/api/sous-actions/codes/${actionId}`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Codes existants reçus:', data);
            const codeInput = document.getElementById('createSousActionCode');
            const existingCodes = data.codes;
            let nextCode = 'SA1';
            
            if (existingCodes.length > 0) {
                // Trouver le prochain numéro disponible
                const numbers = existingCodes.map(code => parseInt(code.replace('SA', ''))).filter(n => !isNaN(n));
                if (numbers.length > 0) {
                    const maxNumber = Math.max(...numbers);
                    nextCode = `SA${maxNumber + 1}`;
                }
            }
            
            console.log('🔢 [DEBUG] Code suggéré:', nextCode);
            codeInput.value = nextCode;
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors de la récupération des codes:', error);
        });
    
    console.log('📋 [DEBUG] Affichage de la modale');
    modal.show();
}

// Fonction pour modifier une sous-action
function modifierSousAction(sousActionId) {
    alert('Fonction de modification de sous-action à implémenter');
}

// Fonction pour recharger dynamiquement le contenu d'un objectif stratégique
function rechargerObjectifStrategique(objectifStrategiqueId, code, libelle, pilierId) {
    fetch(`/api/objectifs-strategiques/${objectifStrategiqueId}/objectifs-specifiques`)
        .then(response => response.json())
        .then(data => {
            let objectifsSpecifiquesHtml = '';
            if (data.objectifs_specifiques && data.objectifs_specifiques.length > 0) {
                data.objectifs_specifiques.forEach(objectif => {
                    objectifsSpecifiquesHtml += `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <span class="badge bg-info me-2">${objectif.code}</span>
                                        ${objectif.libelle}
                                    </h6>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                onclick="voirObjectifSpecifique(${objectif.id}, '${escapeJsString(objectif.code)}', '${escapeJsString(objectif.libelle)}', ${objectifStrategiqueId})">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                                onclick="modifierObjectifSpecifique(${objectif.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    ${objectif.description ? `<p class="card-text small">${escapeJsString(objectif.description)}</p>` : ''}
                                    <div class="mb-2">
                                        <small class="text-muted">Owner:</small>
                                        ${objectif.owner ? `<span class="badge bg-success"><i class="fas fa-user me-1"></i>${objectif.owner.name || objectif.owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                    </div>
                                    <div class="progress mb-2" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: ${objectif.taux_avancement}%"></div>
                                    </div>
                                    <span class="badge bg-success">${objectif.taux_avancement}%</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
            } else {
                objectifsSpecifiquesHtml = `
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-list-check fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun objectif spécifique</h5>
                            <p class="text-muted">Cet objectif stratégique n'a pas encore d'objectifs spécifiques.</p>
                            <button type="button" class="btn btn-primary" onclick="ajouterObjectifSpecifique(${objectifStrategiqueId})">
                                <i class="fas fa-plus me-2"></i>
                                Créer le premier objectif
                            </button>
                        </div>
                    </div>
                `;
            }

            // Mettre à jour spécifiquement la section des objectifs spécifiques
            // Chercher la carte qui contient le bouton "Ajouter un Objectif" pour identifier la bonne section
            const cards = document.querySelectorAll('.card.border-success');
            let targetCard = null;
            
            for (let card of cards) {
                const addButton = card.querySelector('button[onclick*="ajouterObjectifSpecifique"]');
                if (addButton) {
                    targetCard = card;
                    break;
                }
            }
            
            if (targetCard) {
                // Mettre à jour le contenu de la section des objectifs spécifiques
                const objectifsSpecifiquesSection = targetCard.querySelector('.card-body .row');
            if (objectifsSpecifiquesSection) {
                objectifsSpecifiquesSection.innerHTML = objectifsSpecifiquesHtml;
            }
            
            // Mettre à jour le compteur dans le header de la section
                const headerCount = targetCard.querySelector('.card-header .d-flex div:first-child');
            if (headerCount) {
                headerCount.innerHTML = `<i class="fas fa-list-check me-2"></i> Objectifs Spécifiques (${data.objectifs_specifiques ? data.objectifs_specifiques.length : 0})`;
                }
            }
            
            // Mettre à jour les statistiques dans la carte de droite
            const statsCount = document.querySelector('.col-md-4 .card-body .text-center .row .col-6 h4.text-muted');
            if (statsCount) {
                statsCount.textContent = data.objectifs_specifiques ? data.objectifs_specifiques.length : 0;
            }
            
            const statsCompleted = document.querySelector('.col-md-4 .card-body .text-center .row .col-6 h4.text-success');
            if (statsCompleted) {
                statsCompleted.textContent = data.objectifs_specifiques ? data.objectifs_specifiques.filter(os => os.taux_avancement == 100).length : 0;
            }
            
            // Mettre à jour la barre de progression dans la carte de détails
            const progressBar = document.querySelector('.col-md-8 .card-body .progress .progress-bar');
            if (progressBar) {
                progressBar.style.width = `${data.taux_avancement || 0}%`;
                progressBar.textContent = `${data.taux_avancement || 0}%`;
                progressBar.setAttribute('aria-valuenow', data.taux_avancement || 0);
            }
            
            // Mettre à jour le pourcentage dans les statistiques
            const percentageDisplay = document.querySelector('.col-md-4 .card-body .text-center h2.text-success');
            if (percentageDisplay) {
                percentageDisplay.textContent = `${data.taux_avancement || 0}%`;
            }
            
            // Mettre à jour le compteur dans la carte de détails
            const detailsCount = document.querySelector('.col-md-8 .card-body .row .col-md-6:last-child strong:last-child');
            if (detailsCount) {
                detailsCount.nextSibling.textContent = ` ${data.objectifs_specifiques ? data.objectifs_specifiques.length : 0}`;
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
        });
}

// Fonctions pour les actions et sous-actions
function ajouterAction(objectifSpecifiqueId) {
    // Afficher la modale de création d'action
    const modal = new bootstrap.Modal(document.getElementById('createActionModal'));
    
    // Pré-remplir l'objectif spécifique sélectionné
    document.getElementById('createActionObjectifSpecifiqueId').value = objectifSpecifiqueId;
    
    // Suggérer un code basé sur les actions existantes
    fetch(`/api/actions/codes/${objectifSpecifiqueId}`)
        .then(response => response.json())
        .then(data => {
            const codeInput = document.getElementById('createActionCode');
            const existingCodes = data.codes;
            let nextCode = 'ACT1';
            
            if (existingCodes.length > 0) {
                // Trouver le prochain numéro disponible
                const numbers = existingCodes.map(code => parseInt(code.replace('ACT', ''))).filter(n => !isNaN(n));
                if (numbers.length > 0) {
                    const maxNumber = Math.max(...numbers);
                    nextCode = `ACT${maxNumber + 1}`;
                }
            }
            
            codeInput.value = nextCode;
        })
        .catch(error => {
            console.error('Erreur lors de la récupération des codes:', error);
        });
    
    modal.show();
}

// Fonction pour modifier une action
function modifierAction(actionId) {
    // Charger les données de l'action
    fetch(`/api/actions/${actionId}`)
        .then(response => response.json())
        .then(data => {
            // Remplir le formulaire d'édition
            document.getElementById('editActionId').value = actionId;
            document.getElementById('editActionCode').value = data.action.code;
            document.getElementById('editActionLibelle').value = data.action.libelle;
            document.getElementById('editActionDescription').value = data.action.description || '';
            document.getElementById('editActionObjectifSpecifiqueId').value = data.action.objectif_specifique_id;
            document.getElementById('editActionOwnerId').value = data.action.owner_id || '';
            
            // Afficher la modale d'édition
            const modal = new bootstrap.Modal(document.getElementById('editActionModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement des données.');
        });
}

// Fonction pour ajouter une sous-action
function ajouterSousAction(actionId) {
    console.log('🚀 [DEBUG] ajouterSousAction appelée avec actionId:', actionId);
    
    // Afficher la modale de création de sous-action
    const modal = new bootstrap.Modal(document.getElementById('createSousActionModal'));
    
    // Pré-remplir l'action sélectionnée
    document.getElementById('createSousActionActionId').value = actionId;
    console.log('📝 [DEBUG] Action ID pré-rempli:', actionId);
    
    // Suggérer un code basé sur les sous-actions existantes
    console.log('🔍 [DEBUG] Récupération des codes existants...');
    fetch(`/api/sous-actions/codes/${actionId}`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Codes existants reçus:', data);
            const codeInput = document.getElementById('createSousActionCode');
            const existingCodes = data.codes;
            let nextCode = 'SA1';
            
            if (existingCodes.length > 0) {
                // Trouver le prochain numéro disponible
                const numbers = existingCodes.map(code => parseInt(code.replace('SA', ''))).filter(n => !isNaN(n));
                if (numbers.length > 0) {
                    const maxNumber = Math.max(...numbers);
                    nextCode = `SA${maxNumber + 1}`;
                }
            }
            
            console.log('🔢 [DEBUG] Code suggéré:', nextCode);
            codeInput.value = nextCode;
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors de la récupération des codes:', error);
        });
    
    console.log('📋 [DEBUG] Affichage de la modale');
    modal.show();
}

// Fonction pour modifier une sous-action
function modifierSousAction(sousActionId) {
    // Charger les données de la sous-action
    fetch(`/api/sous-actions/${sousActionId}`)
        .then(response => response.json())
        .then(data => {
            // Remplir le formulaire d'édition
            document.getElementById('editSousActionId').value = sousActionId;
            document.getElementById('editSousActionCode').value = data.sous_action.code;
            document.getElementById('editSousActionLibelle').value = data.sous_action.libelle;
            document.getElementById('editSousActionDescription').value = data.sous_action.description || '';
            document.getElementById('editSousActionTauxAvancement').value = data.sous_action.taux_avancement;
            document.getElementById('editSousActionDateEcheance').value = data.sous_action.date_echeance || '';
            document.getElementById('editSousActionActionId').value = data.sous_action.action_id;
            document.getElementById('editSousActionOwnerId').value = data.sous_action.owner_id || '';
            
            // Afficher la modale d'édition
            const modal = new bootstrap.Modal(document.getElementById('editSousActionModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement des données.');
        });
}

// Fonction pour recharger dynamiquement le contenu d'une action
function rechargerAction(actionId, code, libelle) {
    console.log('🔄 [DEBUG] rechargerAction appelée avec:', { actionId, code, libelle });
    
    fetch(`/api/actions/${actionId}/sous-actions`)
        .then(response => {
            console.log('📡 [DEBUG] Réponse rechargerAction:');
            console.log('- Status:', response.status);
            console.log('- Status Text:', response.statusText);
            
            if (!response.ok) {
                console.error('❌ [DEBUG] Erreur HTTP dans rechargerAction:', response.status, response.statusText);
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            return response.json();
        })
        .then(data => {
            console.log('📊 [DEBUG] Données rechargerAction reçues:', data);
            let sousActionsHtml = '';
            if (data.sous_actions && data.sous_actions.length > 0) {
                data.sous_actions.forEach(sousAction => {
                    sousActionsHtml += `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <span class="badge bg-info me-2">${sousAction.code}</span>
                                        ${sousAction.libelle}
                                    </h6>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                                onclick="modifierSousAction(${sousAction.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    ${sousAction.description ? `<p class="card-text small">${escapeJsString(sousAction.description)}</p>` : ''}
                                    <div class="mb-2">
                                        <small class="text-muted">Owner:</small>
                                        ${sousAction.owner ? `<span class="badge bg-success"><i class="fas fa-user me-1"></i>${sousAction.owner.name || sousAction.owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                    </div>
                                    
                                    <!-- Curseur interactif pour le taux d'avancement -->
                                    <div class="mb-3">
                                        <label class="form-label small mb-1">
                                            <i class="fas fa-sliders-h me-1"></i>Taux d'avancement: <span class="badge bg-primary" id="taux-display-${sousAction.id}">${sousAction.taux_avancement}%</span>
                                        </label>
                                        <input type="range" 
                                               class="form-range" 
                                               id="taux-slider-${sousAction.id}"
                                               min="0" 
                                               max="100" 
                                               value="${sousAction.taux_avancement}"
                                               oninput="updateTauxDisplay(${sousAction.id}, this.value)"
                                               onchange="updateSousActionTaux(${sousAction.id}, this.value)">
                                        <div class="d-flex justify-content-between small text-muted">
                                            <span>0%</span>
                                            <span>100%</span>
                                        </div>
                                    </div>
                                    
                                    <div class="progress mb-2" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: ${sousAction.taux_avancement}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            } else {
                sousActionsHtml = `
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucune sous-action</h5>
                            <p class="text-muted">Cette action n'a pas encore de sous-actions.</p>
                            <button type="button" class="btn btn-primary" onclick="ajouterSousAction(${actionId})">
                                <i class="fas fa-plus me-2"></i>
                                Créer la première sous-action
                            </button>
                        </div>
                    </div>
                `;
            }

            // Mettre à jour spécifiquement la section des sous-actions
            // Chercher la carte qui contient le bouton "Ajouter une Sous-action" pour identifier la bonne section
            const cards = document.querySelectorAll('.card.border-success');
            let targetCard = null;
            
            for (let card of cards) {
                const addButton = card.querySelector('button[onclick*="ajouterSousAction"]');
                if (addButton) {
                    targetCard = card;
                    break;
                }
            }
            
            if (targetCard) {
                // Mettre à jour le contenu de la section des sous-actions
                const sousActionsSection = targetCard.querySelector('.card-body .row');
            if (sousActionsSection) {
                sousActionsSection.innerHTML = sousActionsHtml;
            }
            
            // Mettre à jour le compteur dans le header de la section
                const headerCount = targetCard.querySelector('.card-header .d-flex div:first-child');
            if (headerCount) {
                headerCount.innerHTML = `<i class="fas fa-list me-2"></i> Sous-actions (${data.sous_actions ? data.sous_actions.length : 0})`;
                }
            }
            
            // Mettre à jour les statistiques dans la carte de droite
            const statsCount = document.querySelector('.col-md-4 .card-body .text-center .row .col-6 h4.text-muted');
            if (statsCount) {
                statsCount.textContent = data.sous_actions ? data.sous_actions.length : 0;
            }
            
            const statsCompleted = document.querySelector('.col-md-4 .card-body .text-center .row .col-6 h4.text-success');
            if (statsCompleted) {
                statsCompleted.textContent = data.sous_actions ? data.sous_actions.filter(sa => sa.taux_avancement == 100).length : 0;
            }
            
            // Mettre à jour la barre de progression dans la carte de détails
            const progressBar = document.querySelector('.col-md-8 .card-body .progress .progress-bar');
            if (progressBar) {
                progressBar.style.width = `${data.taux_avancement || 0}%`;
                progressBar.textContent = `${data.taux_avancement || 0}%`;
                progressBar.setAttribute('aria-valuenow', data.taux_avancement || 0);
            }
            
            // Mettre à jour le pourcentage dans les statistiques
            const percentageDisplay = document.querySelector('.col-md-4 .card-body .text-center h2.text-success');
            if (percentageDisplay) {
                percentageDisplay.textContent = `${data.taux_avancement || 0}%`;
            }
            
            // Mettre à jour le compteur dans la carte de détails
            const detailsCount = document.querySelector('.col-md-8 .card-body .row .col-md-6:last-child strong:last-child');
            if (detailsCount) {
                detailsCount.nextSibling.textContent = ` ${data.sous_actions ? data.sous_actions.length : 0}`;
            }
            
            console.log('✅ [DEBUG] rechargerAction terminée avec succès');
            console.log('📊 [DEBUG] Nombre de sous-actions:', data.sous_actions ? data.sous_actions.length : 0);
        })
        .catch(error => {
            console.error('💥 [DEBUG] Erreur dans rechargerAction:', error);
            console.error('💥 [DEBUG] Stack trace:', error.stack);
        });
}

// Fonction pour voir les détails d'un objectif spécifique
function voirObjectifSpecifique(objectifId, code, libelle, parentId) {
    // Sauvegarder l'état actuel avec plus d'informations
    historiqueNavigation.push({
        niveau: niveauActuel,
        titre: document.getElementById('hierarchieModalTitle').textContent,
        contenu: document.getElementById('hierarchieModalBody').innerHTML,
        objectifId: objectifId,
        code: code,
        libelle: libelle,
        parentId: parentId
    });
    
    niveauActuel = 'objectif_specifique';
    
    // Charger les données de l'objectif spécifique
    chargerDonneesObjectifSpecifique(objectifId, code, libelle, parentId);
    
    // Afficher le bouton retour
    document.getElementById('btnRetour').style.display = 'block';
}

// Fonction pour charger les données d'un objectif spécifique
function chargerDonneesObjectifSpecifique(objectifId, code, libelle, parentId) {
    const modalTitle = document.getElementById('hierarchieModalTitle');
    
    // Charger les actions via AJAX
    fetch(`/api/objectifs-specifiques/${objectifId}/actions`)
        .then(response => response.json())
        .then(data => {
            // Mettre à jour le titre avec le code concaténé
            modalTitle.textContent = `Détails de l'Objectif Spécifique ${data.pilier_code}.${data.objectif_strategique_code}.${code}`;
            
            let actionsHtml = '';
            if (data.actions && data.actions.length > 0) {
                data.actions.forEach(action => {
                    actionsHtml += `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <span class="badge bg-info me-2">${data.pilier_code}.${data.objectif_strategique_code}.${code}.${action.code}</span>
                                    </h6>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                onclick="voirAction(${action.id}, '${escapeJsString(action.code)}', '${escapeJsString(action.libelle)}', ${objectifId})">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                                onclick="modifierAction(${action.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Action:</strong>
                                        <p class="mb-0 text-dark">${escapeJsString(action.libelle)}</p>
                                    </div>
                                    ${action.description ? `
                                    <div class="mb-3">
                                        <strong>Description:</strong>
                                        <p class="mb-0 text-muted small">${escapeJsString(action.description)}</p>
                                    </div>
                                    ` : ''}
                                    <div class="mb-3">
                                        <strong>Owner:</strong>
                                        <div class="mt-1">
                                        ${action.owner ? `<span class="badge bg-success"><i class="fas fa-user me-1"></i>${action.owner.name || action.owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                    </div>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Pourcentage:</strong>
                                        <div class="progress mt-1" style="height: 12px;">
                                            <div class="progress-bar bg-success" style="width: ${action.taux_avancement}%" role="progressbar" aria-valuenow="${action.taux_avancement}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <div class="text-center mt-1">
                                            <span class="badge bg-success fs-6">${action.taux_avancement}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            } else {
                actionsHtml = `
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucune action</h5>
                            <p class="text-muted">Cet objectif spécifique n'a pas encore d'actions.</p>
                            <button type="button" class="btn btn-primary" onclick="ajouterAction(${objectifId})">
                                <i class="fas fa-plus me-2"></i>
                                Créer la première action
                            </button>
                        </div>
                    </div>
                `;
            }

            document.getElementById('hierarchieModalBody').innerHTML = `
                <!-- Carte de contexte du Pilier parent -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-layer-group me-2"></i>
                                Contexte - Pilier Parent
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Code Pilier:</strong>
                                        <span class="badge bg-primary fs-6">${data.pilier_code || 'N/A'}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Libellé Pilier:</strong>
                                        <h6 class="text-dark mb-0">${data.pilier_libelle || 'N/A'}</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Progression Pilier:</strong>
                                        <div class="progress mt-1" style="height: 15px;">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: ${data.taux_avancement || 0}%" aria-valuenow="${data.taux_avancement || 0}" aria-valuemin="0" aria-valuemax="100">${data.taux_avancement || 0}%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carte de contexte de l'Objectif Stratégique parent -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark">
                                <i class="fas fa-bullseye me-2"></i>
                                Contexte - Objectif Stratégique Parent
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Code OS:</strong>
                                        <span class="badge bg-warning text-dark fs-6">${data.objectif_strategique_code || 'N/A'}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Libellé OS:</strong>
                                        <h6 class="text-dark mb-0">${data.objectif_strategique_libelle || 'N/A'}</h6>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Owner OS:</strong>
                                        <div class="mt-1">
                                            ${data.objectif_strategique_owner ? `<span class="badge bg-success">${data.objectif_strategique_owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <strong>Progression:</strong>
                                        <div class="progress mt-1" style="height: 15px;">
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: ${data.taux_avancement || 0}%" aria-valuenow="${data.taux_avancement || 0}" aria-valuemin="0" aria-valuemax="100">${data.taux_avancement || 0}%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-info-circle me-2"></i>
                                Détails de l'Objectif Spécifique
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <strong>Code:</strong>
                                        <span class="badge bg-primary fs-6">${data.pilier_code}.${data.objectif_strategique_code}.${code}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Libellé:</strong>
                                        <h5 class="text-dark">${libelle}</h5>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Owner:</strong>
                                        <div class="mt-1">
                                            ${data.objectif_specifique_owner ? `<span class="badge bg-success"><i class="fas fa-user me-1"></i>${data.objectif_specifique_owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Progression:</strong>
                                        <div class="progress mt-1" style="height: 20px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: ${data.taux_avancement || 0}%" aria-valuenow="${data.taux_avancement || 0}" aria-valuemin="0" aria-valuemax="100">${data.taux_avancement || 0}%</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Actions:</strong> ${data.actions ? data.actions.length : 0}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-line me-2"></i>
                                Statistiques
                            </div>
                            <div class="card-body">
                                <div class="text-center">
                                    <h2 class="text-success mb-3">${data.taux_avancement || 0}%</h2>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <h4 class="text-muted">${data.actions ? data.actions.length : 0}</h4>
                                            <small class="text-muted">Actions</small>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="text-success">${data.actions ? data.actions.filter(a => a.taux_avancement == 100).length : 0}</h4>
                                            <small class="text-muted">Terminées</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card border-success">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-tasks me-2"></i>
                            Actions (${data.actions ? data.actions.length : 0})
                        </div>
                        <button type="button" class="btn btn-light btn-sm" onclick="ajouterAction(${objectifId})">
                            <i class="fas fa-plus me-1"></i>
                            Ajouter une Action
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            ${actionsHtml}
                        </div>
                    </div>
                </div>
            `;
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('hierarchieModalBody').innerHTML = '<div class="alert alert-danger">Erreur lors du chargement des données.</div>';
        });
    
    // Afficher le bouton retour
    document.getElementById('btnRetour').style.display = 'block';
}

// Fonction pour voir les détails d'une action
function voirAction(actionId, code, libelle, objectifId) {
    // Sauvegarder l'état actuel avec plus d'informations
    historiqueNavigation.push({
        niveau: niveauActuel,
        titre: document.getElementById('hierarchieModalTitle').textContent,
        contenu: document.getElementById('hierarchieModalBody').innerHTML,
        actionId: actionId,
        code: code,
        libelle: libelle,
        objectifId: objectifId
    });
    
    niveauActuel = 'action';
    
    // Charger les données de l'action
    chargerDonneesAction(actionId, code, libelle, objectifId);
    
    // Afficher le bouton retour
    document.getElementById('btnRetour').style.display = 'block';
}

// Fonction pour charger les données d'une action
function chargerDonneesAction(actionId, code, libelle, objectifId) {
    const modalTitle = document.getElementById('hierarchieModalTitle');
    
    // Charger les sous-actions via AJAX
    fetch(`/api/actions/${actionId}/sous-actions`)
        .then(response => response.json())
        .then(data => {
            // Mettre à jour le titre avec le code concaténé
            modalTitle.textContent = `Détails de l'Action ${data.pilier_code}.${data.objectif_strategique_code}.${data.objectif_specifique_code}.${code}`;
            
            let sousActionsHtml = '';
            if (data.sous_actions && data.sous_actions.length > 0) {
                data.sous_actions.forEach(sousAction => {
                    sousActionsHtml += `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <span class="badge bg-info me-2">${data.pilier_code}.${data.objectif_strategique_code}.${data.objectif_specifique_code}.${code}.${sousAction.code}</span>
                                    </h6>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                                onclick="modifierSousAction(${sousAction.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Sous-Action:</strong>
                                        <p class="mb-0 text-dark">${escapeJsString(sousAction.libelle)}</p>
                                    </div>
                                    ${sousAction.description ? `
                                    <div class="mb-3">
                                        <strong>Description:</strong>
                                        <p class="mb-0 text-muted small">${escapeJsString(sousAction.description)}</p>
                                    </div>
                                    ` : ''}
                                    <div class="mb-3">
                                        <strong>Owner:</strong>
                                        <div class="mt-1">
                                        ${sousAction.owner ? `<span class="badge bg-success"><i class="fas fa-user me-1"></i>${sousAction.owner.name || sousAction.owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                        </div>
                                    </div>
                                    
                                    <!-- Curseur interactif pour le taux d'avancement -->
                                    <div class="mb-3">
                                        <label class="form-label small mb-1">
                                            <i class="fas fa-sliders-h me-1"></i>Taux d'avancement: <span class="badge bg-primary" id="taux-display-${sousAction.id}">${sousAction.taux_avancement}%</span>
                                        </label>
                                        <input type="range" 
                                               class="form-range" 
                                               id="taux-slider-${sousAction.id}"
                                               min="0" 
                                               max="100" 
                                               value="${sousAction.taux_avancement}"
                                               oninput="updateTauxDisplay(${sousAction.id}, this.value)"
                                               onchange="updateSousActionTaux(${sousAction.id}, this.value)">
                                        <div class="d-flex justify-content-between small text-muted">
                                            <span>0%</span>
                                            <span>100%</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <strong>Pourcentage:</strong>
                                        <div class="progress mt-1" style="height: 12px;">
                                            <div class="progress-bar bg-success" style="width: ${sousAction.taux_avancement}%" role="progressbar" aria-valuenow="${sousAction.taux_avancement}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <div class="text-center mt-1">
                                            <span class="badge bg-success fs-6">${sousAction.taux_avancement}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            } else {
                sousActionsHtml = `
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucune sous-action</h5>
                            <p class="text-muted">Cette action n'a pas encore de sous-actions.</p>
                            <button type="button" class="btn btn-primary" onclick="ajouterSousAction(${actionId})">
                                <i class="fas fa-plus me-2"></i>
                                Créer la première sous-action
                            </button>
                        </div>
                    </div>
                `;
            }

            document.getElementById('hierarchieModalBody').innerHTML = `
                <!-- Carte de contexte du Pilier parent -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-layer-group me-2"></i>
                                Contexte - Pilier Parent
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Code Pilier:</strong>
                                        <span class="badge bg-primary fs-6">${data.pilier_code || 'N/A'}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Libellé Pilier:</strong>
                                        <h6 class="text-dark mb-0">${data.pilier_libelle || 'N/A'}</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Progression Pilier:</strong>
                                        <div class="progress mt-1" style="height: 15px;">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: ${data.taux_avancement || 0}%" aria-valuenow="${data.taux_avancement || 0}" aria-valuemin="0" aria-valuemax="100">${data.taux_avancement || 0}%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carte de contexte de l'Objectif Stratégique parent -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark">
                                <i class="fas fa-bullseye me-2"></i>
                                Contexte - Objectif Stratégique Parent
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Code OS:</strong>
                                        <span class="badge bg-warning text-dark fs-6">${data.objectif_strategique_code || 'N/A'}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Libellé OS:</strong>
                                        <h6 class="text-dark mb-0">${data.objectif_strategique_libelle || 'N/A'}</h6>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Owner OS:</strong>
                                        <div class="mt-1">
                                            ${data.objectif_strategique_owner ? `<span class="badge bg-success">${data.objectif_strategique_owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <strong>Progression:</strong>
                                        <div class="progress mt-1" style="height: 15px;">
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: ${data.taux_avancement || 0}%" aria-valuenow="${data.taux_avancement || 0}" aria-valuemin="0" aria-valuemax="100">${data.taux_avancement || 0}%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carte de contexte de l'Objectif Spécifique parent -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-list-check me-2"></i>
                                Contexte - Objectif Spécifique Parent
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Code OS:</strong>
                                        <span class="badge bg-success fs-6">${data.objectif_specifique_code || 'N/A'}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Libellé OS:</strong>
                                        <h6 class="text-dark mb-0">${data.objectif_specifique_libelle || 'N/A'}</h6>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Owner OS:</strong>
                                        <div class="mt-1">
                                            ${data.objectif_specifique_owner ? `<span class="badge bg-success">${data.objectif_specifique_owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <strong>Progression:</strong>
                                        <div class="progress mt-1" style="height: 15px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: ${data.taux_avancement || 0}%" aria-valuenow="${data.taux_avancement || 0}" aria-valuemin="0" aria-valuemax="100">${data.taux_avancement || 0}%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-info-circle me-2"></i>
                                Détails de l'Action
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <strong>Code:</strong>
                                        <span class="badge bg-primary fs-6">${data.pilier_code}.${data.objectif_strategique_code}.${data.objectif_specifique_code}.${code}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Libellé:</strong>
                                        <h5 class="text-dark">${libelle}</h5>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Owner:</strong>
                                        <div class="mt-1">
                                            ${data.action_owner ? `<span class="badge bg-success"><i class="fas fa-user me-1"></i>${data.action_owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Progression:</strong>
                                        <div class="progress mt-1" style="height: 20px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: ${data.taux_avancement || 0}%" aria-valuenow="${data.taux_avancement || 0}" aria-valuemin="0" aria-valuemax="100">${data.taux_avancement || 0}%</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Sous-actions:</strong> ${data.sous_actions ? data.sous_actions.length : 0}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-line me-2"></i>
                                Statistiques
                            </div>
                            <div class="card-body">
                                <div class="text-center">
                                    <h2 class="text-success mb-3">${data.taux_avancement || 0}%</h2>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <h4 class="text-muted">${data.sous_actions ? data.sous_actions.length : 0}</h4>
                                            <small class="text-muted">Sous-actions</small>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="text-success">${data.sous_actions ? data.sous_actions.filter(sa => sa.taux_avancement == 100).length : 0}</h4>
                                            <small class="text-muted">Terminées</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card border-success">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-list me-2"></i>
                            Sous-actions (${data.sous_actions ? data.sous_actions.length : 0})
                        </div>
                        <button type="button" class="btn btn-light btn-sm" onclick="ajouterSousAction(${actionId})">
                            <i class="fas fa-plus me-1"></i>
                            Ajouter une Sous-action
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            ${sousActionsHtml}
                        </div>
                    </div>
                </div>
            `;
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('hierarchieModalBody').innerHTML = '<div class="alert alert-danger">Erreur lors du chargement des données.</div>';
        });
    
    // Afficher le bouton retour
    document.getElementById('btnRetour').style.display = 'block';
}

// Fonction pour recharger un objectif stratégique après modification
function rechargerObjectifStrategique(objectifId, code, libelle) {
    // Recharger les données de l'objectif stratégique
    chargerDonneesObjectifStrategique(objectifId, code, libelle, null);
    
    // Afficher une notification de succès
    showToast('success', 'Objectif spécifique créé avec succès !', 'Succès');
}

// Fonction pour recharger un objectif spécifique après modification
function rechargerObjectifSpecifique(objectifId, code, libelle) {
    // Recharger les données de l'objectif spécifique
    chargerDonneesObjectifSpecifique(objectifId, code, libelle, null);
    
    // Afficher une notification de succès
    showToast('success', 'Action créée avec succès !', 'Succès');
}

// Fonction pour recharger une action après modification
function rechargerAction(actionId, code, libelle) {
    // Recharger les données de l'action
    chargerDonneesAction(actionId, code, libelle, null);
    
    // Afficher une notification de succès
    showToast('success', 'Sous-action créée avec succès !', 'Succès');
}

// Fonction pour recharger une sous-action après modification
function rechargerSousAction(sousActionId, code, libelle) {
    // Recharger les données de la sous-action
    chargerDonneesSousAction(sousActionId, code, libelle, null);
    
    // Afficher une notification de succès
    showToast('success', 'Sous-action modifiée avec succès !', 'Succès');
}

// Fonction pour mettre à jour l'affichage du taux en temps réel
function updateTauxDisplay(sousActionId, value) {
    const displayElement = document.getElementById(`taux-display-${sousActionId}`);
    if (displayElement) {
        displayElement.textContent = `${value}%`;
    }
    
    // Mettre à jour aussi la barre de progression
    const progressBar = document.querySelector(`#taux-slider-${sousActionId}`).closest('.card-body').querySelector('.progress-bar');
    if (progressBar) {
        progressBar.style.width = `${value}%`;
    }
}

// Fonction pour mettre à jour le taux d'une sous-action et recalculer tous les parents
function updateSousActionTaux(sousActionId, newTaux) {
    console.log('🔄 [DEBUG] Mise à jour du taux de sous-action:', { sousActionId, newTaux });
    console.log('📡 [DEBUG] Envoi de la requête PUT vers /api/sous-actions/' + sousActionId + '/taux-avancement');
    
    const requestData = {
        taux_avancement: newTaux
    };
    
    console.log('📋 [DEBUG] Données envoyées:', requestData);
    console.log('🔑 [DEBUG] CSRF Token:', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    fetch(`/api/sous-actions/${sousActionId}/taux-avancement`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify(requestData)
    })
    .then(response => {
        console.log('📡 [DEBUG] Réponse reçue:');
        console.log('- Status:', response.status);
        console.log('- Status Text:', response.statusText);
        console.log('- Headers:', response.headers);
        
        if (!response.ok) {
            console.error('❌ [DEBUG] Erreur HTTP:', response.status, response.statusText);
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return response.json();
    })
    .then(data => {
        console.log('📊 [DEBUG] Données reçues:', data);
        
        if (data.success) {
            console.log('✅ [DEBUG] Taux mis à jour avec succès:', data);
            console.log('📈 [DEBUG] Taux mis à jour:', data.updated_taux);
            
            // Mettre à jour tous les taux parents dans l'interface
            updateAllParentTaux(data.updated_taux);
            
            // Mettre à jour les taux sur toutes les étapes de navigation
            updateTauxOnAllNavigationSteps();
            
            // Recharger automatiquement les données de la page actuelle après 1 seconde
            setTimeout(() => {
                rechargerDonneesActuelles();
            }, 1000);
            
            // Recharger aussi la page principale si on est sur la page principale
            if (niveauActuel === 'pilier') {
                setTimeout(() => {
                    rechargerPagePrincipale();
                }, 1500);
            }
            
            // Afficher une notification de succès
            showToast('success', `Taux d'avancement mis à jour à ${newTaux}%`);
        } else {
            console.error('❌ [DEBUG] Erreur lors de la mise à jour:', data);
            showToast('error', 'Erreur lors de la mise à jour du taux: ' + (data.message || 'Erreur inconnue'));
        }
    })
    .catch(error => {
        console.error('💥 [DEBUG] Erreur fatale:', error);
        console.error('💥 [DEBUG] Stack trace:', error.stack);
        showToast('error', 'Erreur lors de la mise à jour du taux: ' + error.message);
    });
}

// Fonction pour mettre à jour tous les taux parents dans l'interface avec un affichage amélioré
function updateAllParentTaux(updatedTaux) {
    console.log('🔄 [DEBUG] Mise à jour des taux parents:', updatedTaux);
    
    // Mettre à jour le taux de l'action dans la section "Détails de l'Action"
    if (updatedTaux.action !== undefined) {
        console.log('📊 [DEBUG] Mise à jour du taux d\'action:', updatedTaux.action);
        
        // Mettre à jour la barre de progression de l'action
        const actionProgressBar = document.querySelector('.modal-body .row .col-md-8 .card-body .progress .progress-bar');
        if (actionProgressBar) {
            actionProgressBar.style.width = `${updatedTaux.action}%`;
            actionProgressBar.textContent = `${updatedTaux.action.toFixed(1)}%`;
            actionProgressBar.setAttribute('aria-valuenow', updatedTaux.action);
            
            // Améliorer l'apparence de la barre de progression
            actionProgressBar.className = 'progress-bar';
            if (updatedTaux.action >= 100) {
                actionProgressBar.classList.add('bg-success');
            } else if (updatedTaux.action >= 75) {
                actionProgressBar.classList.add('bg-info');
            } else if (updatedTaux.action >= 50) {
                actionProgressBar.classList.add('bg-warning');
            } else {
                actionProgressBar.classList.add('bg-danger');
            }
            
            console.log('✅ [DEBUG] Barre de progression d\'action mise à jour');
        } else {
            console.warn('⚠️ [DEBUG] Barre de progression d\'action non trouvée');
        }
        
        // Mettre à jour l'affichage du pourcentage dans les statistiques
        const actionPercentageDisplay = document.querySelector('.modal-body .row .col-md-4 .card-body .text-center h2');
        if (actionPercentageDisplay) {
            actionPercentageDisplay.textContent = `${updatedTaux.action.toFixed(1)}%`;
            actionPercentageDisplay.className = 'text-center h2';
            if (updatedTaux.action >= 100) {
                actionPercentageDisplay.classList.add('text-success');
            } else if (updatedTaux.action >= 75) {
                actionPercentageDisplay.classList.add('text-info');
            } else if (updatedTaux.action >= 50) {
                actionPercentageDisplay.classList.add('text-warning');
            } else {
                actionPercentageDisplay.classList.add('text-danger');
            }
            console.log('✅ [DEBUG] Pourcentage d\'action dans les statistiques mis à jour');
        } else {
            console.warn('⚠️ [DEBUG] Pourcentage d\'action dans les statistiques non trouvé');
        }
    }
    
    // Mettre à jour le taux de l'objectif spécifique dans le contexte
    if (updatedTaux.objectif_specifique !== undefined) {
        console.log('📊 [DEBUG] Mise à jour du taux d\'objectif spécifique:', updatedTaux.objectif_specifique);
        
        // Chercher la carte de contexte de l'objectif spécifique par son contenu
        const contextCards = document.querySelectorAll('.modal-body .card');
        let objectifSpecifiqueCard = null;
        
        for (let card of contextCards) {
            const header = card.querySelector('.card-header');
            if (header && header.textContent.includes('Objectif Spécifique Parent')) {
                objectifSpecifiqueCard = card;
                break;
            }
        }
        
        if (objectifSpecifiqueCard) {
            const progressBar = objectifSpecifiqueCard.querySelector('.progress .progress-bar');
            if (progressBar) {
                progressBar.style.width = `${updatedTaux.objectif_specifique}%`;
                progressBar.textContent = `${updatedTaux.objectif_specifique.toFixed(1)}%`;
                progressBar.setAttribute('aria-valuenow', updatedTaux.objectif_specifique);
                
                // Améliorer l'apparence de la barre de progression
                progressBar.className = 'progress-bar';
                if (updatedTaux.objectif_specifique >= 100) {
                    progressBar.classList.add('bg-success');
                } else if (updatedTaux.objectif_specifique >= 75) {
                    progressBar.classList.add('bg-info');
                } else if (updatedTaux.objectif_specifique >= 50) {
                    progressBar.classList.add('bg-warning');
                } else {
                    progressBar.classList.add('bg-danger');
                }
                
                console.log('✅ [DEBUG] Barre de progression d\'objectif spécifique mise à jour');
            } else {
                console.warn('⚠️ [DEBUG] Barre de progression d\'objectif spécifique non trouvée');
            }
        } else {
            console.warn('⚠️ [DEBUG] Carte d\'objectif spécifique non trouvée');
        }
    }
    
    // Mettre à jour le taux de l'objectif stratégique dans le contexte
    if (updatedTaux.objectif_strategique !== undefined) {
        console.log('📊 [DEBUG] Mise à jour du taux d\'objectif stratégique:', updatedTaux.objectif_strategique);
        
        // Chercher la carte de contexte de l'objectif stratégique par son contenu
        const contextCards = document.querySelectorAll('.modal-body .card');
        let objectifStrategiqueCard = null;
        
        for (let card of contextCards) {
            const header = card.querySelector('.card-header');
            if (header && header.textContent.includes('Objectif Stratégique Parent')) {
                objectifStrategiqueCard = card;
                break;
            }
        }
        
        if (objectifStrategiqueCard) {
            const progressBar = objectifStrategiqueCard.querySelector('.progress .progress-bar');
            if (progressBar) {
                progressBar.style.width = `${updatedTaux.objectif_strategique}%`;
                progressBar.textContent = `${updatedTaux.objectif_strategique.toFixed(1)}%`;
                progressBar.setAttribute('aria-valuenow', updatedTaux.objectif_strategique);
                
                // Améliorer l'apparence de la barre de progression
                progressBar.className = 'progress-bar';
                if (updatedTaux.objectif_strategique >= 100) {
                    progressBar.classList.add('bg-success');
                } else if (updatedTaux.objectif_strategique >= 75) {
                    progressBar.classList.add('bg-info');
                } else if (updatedTaux.objectif_strategique >= 50) {
                    progressBar.classList.add('bg-warning');
                } else {
                    progressBar.classList.add('bg-danger');
                }
                
                console.log('✅ [DEBUG] Barre de progression d\'objectif stratégique mise à jour');
            } else {
                console.warn('⚠️ [DEBUG] Barre de progression d\'objectif stratégique non trouvée');
            }
        } else {
            console.warn('⚠️ [DEBUG] Carte d\'objectif stratégique non trouvée');
        }
    }
    
    // Mettre à jour le taux du pilier dans le contexte
    if (updatedTaux.pilier !== undefined) {
        console.log('📊 [DEBUG] Mise à jour du taux de pilier:', updatedTaux.pilier);
        
        // Chercher la carte de contexte du pilier par son contenu
        const contextCards = document.querySelectorAll('.modal-body .card');
        let pilierCard = null;
        
        for (let card of contextCards) {
            const header = card.querySelector('.card-header');
            if (header && header.textContent.includes('Pilier Parent')) {
                pilierCard = card;
                break;
            }
        }
        
        if (pilierCard) {
            const progressBar = pilierCard.querySelector('.progress .progress-bar');
            if (progressBar) {
                progressBar.style.width = `${updatedTaux.pilier}%`;
                progressBar.textContent = `${updatedTaux.pilier.toFixed(1)}%`;
                progressBar.setAttribute('aria-valuenow', updatedTaux.pilier);
                
                // Améliorer l'apparence de la barre de progression
                progressBar.className = 'progress-bar';
                if (updatedTaux.pilier >= 100) {
                    progressBar.classList.add('bg-success');
                } else if (updatedTaux.pilier >= 75) {
                    progressBar.classList.add('bg-info');
                } else if (updatedTaux.pilier >= 50) {
                    progressBar.classList.add('bg-warning');
                } else {
                    progressBar.classList.add('bg-danger');
                }
                
                console.log('✅ [DEBUG] Barre de progression de pilier mise à jour');
            } else {
                console.warn('⚠️ [DEBUG] Barre de progression de pilier non trouvée');
            }
        } else {
            console.warn('⚠️ [DEBUG] Carte de pilier non trouvée');
        }
    }
    
    console.log('✅ [DEBUG] Mise à jour des taux parents terminée');
}

// Fonction pour mettre à jour les taux sur toutes les étapes de navigation
function updateTauxOnAllNavigationSteps() {
    console.log('🔄 [DEBUG] Mise à jour des taux sur toutes les étapes de navigation');
    
    // Mettre à jour les taux sur la page principale (niveau 0 - Piliers)
    updateTauxOnPiliersPage();
    
    // Mettre à jour les taux sur la page des objectifs stratégiques (niveau 1)
    updateTauxOnObjectifsStrategiquesPage();
    
    // Mettre à jour les taux sur la page des objectifs spécifiques (niveau 2)
    updateTauxOnObjectifsSpecifiquesPage();
    
    // Mettre à jour les taux sur la page des actions (niveau 3)
    updateTauxOnActionsPage();
    
    console.log('✅ [DEBUG] Mise à jour des taux sur toutes les étapes terminée');
}

// Fonction pour mettre à jour les taux sur la page des piliers
function updateTauxOnPiliersPage() {
    const pilierCards = document.querySelectorAll('.pilier-card');
    pilierCards.forEach(card => {
        const pilierId = card.getAttribute('data-pilier-id');
        if (pilierId) {
            fetch(`/api/piliers/${pilierId}/taux-avancement`)
        .then(response => response.json())
        .then(data => {
                    if (data.success) {
                        const progressBar = card.querySelector('.progress .progress-bar');
                        const percentageDisplay = card.querySelector('.taux-avancement-display');
                        
                        if (progressBar) {
                            progressBar.style.width = `${data.taux}%`;
                            progressBar.textContent = `${data.taux.toFixed(1)}%`;
                            progressBar.className = 'progress-bar';
                            if (data.taux >= 100) progressBar.classList.add('bg-success');
                            else if (data.taux >= 75) progressBar.classList.add('bg-info');
                            else if (data.taux >= 50) progressBar.classList.add('bg-warning');
                            else progressBar.classList.add('bg-danger');
                        }
                        
                        if (percentageDisplay) {
                            percentageDisplay.textContent = `${data.taux.toFixed(1)}%`;
                        }
                    }
                })
                .catch(error => console.error('Erreur lors de la mise à jour du taux du pilier:', error));
        }
    });
}

// Fonction pour mettre à jour les taux sur la page des objectifs stratégiques
function updateTauxOnObjectifsStrategiquesPage() {
    const objectifStrategiqueCards = document.querySelectorAll('.objectif-strategique-card');
    objectifStrategiqueCards.forEach(card => {
        const objectifStrategiqueId = card.getAttribute('data-objectif-strategique-id');
        if (objectifStrategiqueId) {
            fetch(`/api/objectifs-strategiques/${objectifStrategiqueId}/taux-avancement`)
        .then(response => response.json())
        .then(data => {
                    if (data.success) {
                        const progressBar = card.querySelector('.progress .progress-bar');
                        const percentageDisplay = card.querySelector('.taux-avancement-display');
                        
                        if (progressBar) {
                            progressBar.style.width = `${data.taux}%`;
                            progressBar.textContent = `${data.taux.toFixed(1)}%`;
                            progressBar.className = 'progress-bar';
                            if (data.taux >= 100) progressBar.classList.add('bg-success');
                            else if (data.taux >= 75) progressBar.classList.add('bg-info');
                            else if (data.taux >= 50) progressBar.classList.add('bg-warning');
                            else progressBar.classList.add('bg-danger');
                        }
                        
                        if (percentageDisplay) {
                            percentageDisplay.textContent = `${data.taux.toFixed(1)}%`;
                        }
                    }
                })
                .catch(error => console.error('Erreur lors de la mise à jour du taux de l\'objectif stratégique:', error));
        }
    });
}

// Fonction pour mettre à jour les taux sur la page des objectifs spécifiques
function updateTauxOnObjectifsSpecifiquesPage() {
    const objectifSpecifiqueCards = document.querySelectorAll('.objectif-specifique-card');
    objectifSpecifiqueCards.forEach(card => {
        const objectifSpecifiqueId = card.getAttribute('data-objectif-specifique-id');
        if (objectifSpecifiqueId) {
            fetch(`/api/objectifs-specifiques/${objectifSpecifiqueId}/taux-avancement`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const progressBar = card.querySelector('.progress .progress-bar');
                        const percentageDisplay = card.querySelector('.taux-avancement-display');
                        
                        if (progressBar) {
                            progressBar.style.width = `${data.taux}%`;
                            progressBar.textContent = `${data.taux.toFixed(1)}%`;
                            progressBar.className = 'progress-bar';
                            if (data.taux >= 100) progressBar.classList.add('bg-success');
                            else if (data.taux >= 75) progressBar.classList.add('bg-info');
                            else if (data.taux >= 50) progressBar.classList.add('bg-warning');
                            else progressBar.classList.add('bg-danger');
                        }
                        
                        if (percentageDisplay) {
                            percentageDisplay.textContent = `${data.taux.toFixed(1)}%`;
                        }
                    }
                })
                .catch(error => console.error('Erreur lors de la mise à jour du taux de l\'objectif spécifique:', error));
        }
    });
}

// Fonction pour mettre à jour les taux sur la page des actions
function updateTauxOnActionsPage() {
    const actionCards = document.querySelectorAll('.action-card');
    actionCards.forEach(card => {
        const actionId = card.getAttribute('data-action-id');
        if (actionId) {
            fetch(`/api/actions/${actionId}/taux-avancement`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const progressBar = card.querySelector('.progress .progress-bar');
                        const percentageDisplay = card.querySelector('.taux-avancement-display');
                        
                        if (progressBar) {
                            progressBar.style.width = `${data.taux}%`;
                            progressBar.textContent = `${data.taux.toFixed(1)}%`;
                            progressBar.className = 'progress-bar';
                            if (data.taux >= 100) progressBar.classList.add('bg-success');
                            else if (data.taux >= 75) progressBar.classList.add('bg-info');
                            else if (data.taux >= 50) progressBar.classList.add('bg-warning');
                            else progressBar.classList.add('bg-danger');
                        }
                        
                        if (percentageDisplay) {
                            percentageDisplay.textContent = `${data.taux.toFixed(1)}%`;
                        }
                    }
                })
                .catch(error => console.error('Erreur lors de la mise à jour du taux de l\'action:', error));
        }
    });
}

// Fonction pour recharger les données de la page actuelle
function rechargerDonneesActuelles() {
    console.log('🔄 [DEBUG] Rechargement des données actuelles pour le niveau:', niveauActuel);
    
    const titre = document.getElementById('hierarchieModalTitle').textContent;
    
    if (niveauActuel === 'pilier') {
        // Recharger la page principale
        console.log('🔄 [DEBUG] Rechargement de la page principale');
        rechargerPagePrincipale();
    } else if (niveauActuel === 'action') {
        // Extraire l'ID de l'action du titre
        const match = titre.match(/Détails de l'Action (\w+)/);
        if (match) {
            const code = match[1];
            // Chercher l'ID de l'action dans l'historique ou les données
            const actionId = getActionIdByCode(code);
            if (actionId) {
                console.log('🔄 [DEBUG] Rechargement des données de l\'action:', actionId);
                chargerDonneesAction(actionId, code, '', null);
            } else {
                console.warn('⚠️ [DEBUG] ID de l\'action non trouvé pour le code:', code);
            }
        }
    } else if (niveauActuel === 'objectif_specifique') {
        // Extraire l'ID de l'objectif spécifique du titre
        const match = titre.match(/Détails de l'Objectif Spécifique (\w+)/);
        if (match) {
            const code = match[1];
            // Chercher l'ID de l'objectif spécifique dans l'historique ou les données
            const objectifId = getObjectifSpecifiqueIdByCode(code);
            if (objectifId) {
                console.log('🔄 [DEBUG] Rechargement des données de l\'objectif spécifique:', objectifId);
                chargerDonneesObjectifSpecifique(objectifId, code, '', null);
            } else {
                console.warn('⚠️ [DEBUG] ID de l\'objectif spécifique non trouvé pour le code:', code);
                // Essayer de recharger depuis la page principale
                rechargerDepuisPagePrincipale();
            }
        }
    } else if (niveauActuel === 'objectif_strategique') {
        // Extraire l'ID de l'objectif stratégique du titre
        const match = titre.match(/Détails de l'Objectif Stratégique (\w+)/);
        if (match) {
            const code = match[1];
            // Chercher l'ID de l'objectif stratégique dans l'historique ou les données
            const objectifId = getObjectifStrategiqueIdByCode(code);
            if (objectifId) {
                console.log('🔄 [DEBUG] Rechargement des données de l\'objectif stratégique:', objectifId);
                chargerDonneesObjectifStrategique(objectifId, code, '', null);
            } else {
                console.warn('⚠️ [DEBUG] ID de l\'objectif stratégique non trouvé pour le code:', code);
                // Essayer de recharger depuis la page principale
                rechargerDepuisPagePrincipale();
            }
        }
    }
}

// Fonctions utilitaires pour récupérer les IDs par code
function getActionIdByCode(code) {
    // Chercher dans l'historique de navigation
    for (let i = historiqueNavigation.length - 1; i >= 0; i--) {
        const niveau = historiqueNavigation[i];
        if (niveau.niveau === 'action' && niveau.code === code) {
            return niveau.actionId;
        }
    }
    return null;
}

function getObjectifSpecifiqueIdByCode(code) {
    // Chercher dans l'historique de navigation
    for (let i = historiqueNavigation.length - 1; i >= 0; i--) {
        const niveau = historiqueNavigation[i];
        if (niveau.niveau === 'objectif_specifique' && niveau.code === code) {
            return niveau.objectifId;
        }
    }
    return null;
}

function getObjectifStrategiqueIdByCode(code) {
    // Chercher dans l'historique de navigation
    for (let i = historiqueNavigation.length - 1; i >= 0; i--) {
        const niveau = historiqueNavigation[i];
        if (niveau.niveau === 'objectif_strategique' && niveau.code === code) {
            return niveau.objectifId;
        }
    }
    return null;
}

// Fonction pour recharger depuis la page principale
function rechargerDepuisPagePrincipale() {
    console.log('🔄 [DEBUG] Tentative de rechargement depuis la page principale');
    
    // Recharger la page complète
    window.location.reload();
}

// Fonction pour recharger la page principale
function rechargerPagePrincipale() {
    console.log('🔄 [DEBUG] Rechargement de la page principale');
    
    // Recharger les données des piliers
    fetch('/api/piliers')
        .then(response => response.json())
        .then(data => {
            console.log('🔄 [DEBUG] Données des piliers rechargées:', data);
            
            // Mettre à jour chaque pilier
            data.forEach(pilier => {
                const pilierCard = document.querySelector(`[data-pilier-id="${pilier.id}"]`);
                if (pilierCard) {
                    // Mettre à jour la barre de progression
                    const progressBar = pilierCard.querySelector('.progress-bar');
                    if (progressBar) {
                        const taux = pilier.taux_avancement || 0;
                        progressBar.style.width = `${taux}%`;
                        progressBar.setAttribute('aria-valuenow', taux);
                    }
                    
                    // Mettre à jour le pourcentage
                    const percentageDisplay = pilierCard.querySelector('.text-center h2');
                    if (percentageDisplay) {
                        const taux = pilier.taux_avancement || 0;
                        percentageDisplay.textContent = `${taux.toFixed(2)}%`;
                    }
                    
                    // Mettre à jour les objectifs stratégiques
                    const objectifsStrategiquesContainer = pilierCard.querySelector('.objectifs-strategiques-container');
                    if (objectifsStrategiquesContainer) {
                        rechargerObjectifsStrategiques(pilier.id, objectifsStrategiquesContainer);
                    }
                }
            });
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors du rechargement de la page principale:', error);
        });
}

// Fonction pour recharger les données d'un pilier avec les taux mis à jour
function rechargerDonneesPilier(pilierId, code, libelle) {
    console.log('🔄 [DEBUG] Rechargement des données du pilier:', pilierId, code, libelle);
    
    fetch(`/api/piliers/${pilierId}/objectifs-strategiques`)
        .then(response => response.json())
        .then(data => {
            console.log('🔄 [DEBUG] Données du pilier rechargées:', data);
            
            // Mettre à jour le taux d'avancement du pilier dans les détails
            const pilierTaux = data.taux_avancement || 0;
            
            // Mettre à jour la barre de progression du pilier
            const pilierProgressBar = document.querySelector('.modal-body .row .col-md-8 .card-body .progress .progress-bar');
            if (pilierProgressBar) {
                pilierProgressBar.style.width = `${pilierTaux}%`;
                pilierProgressBar.textContent = `${pilierTaux.toFixed(2)}%`;
                pilierProgressBar.setAttribute('aria-valuenow', pilierTaux);
                console.log('✅ [DEBUG] Barre de progression du pilier mise à jour:', pilierTaux);
            }
            
            // Mettre à jour le pourcentage dans les statistiques
            const statistiquesPercentage = document.querySelector('.modal-body .row .col-md-4 .card-body .text-center h2');
            if (statistiquesPercentage) {
                statistiquesPercentage.textContent = `${pilierTaux.toFixed(2)}%`;
                console.log('✅ [DEBUG] Pourcentage des statistiques mis à jour:', pilierTaux);
            }
            
            // Mettre à jour les objectifs stratégiques
            const objectifsStrategiquesContainer = document.querySelector('.objectifs-strategiques-container');
            if (objectifsStrategiquesContainer) {
                rechargerObjectifsStrategiques(pilierId, objectifsStrategiquesContainer);
            }
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors du rechargement des données du pilier:', error);
        });
}





// Fonction pour appliquer la couleur dynamique aux boutons
function applyDynamicColorToButtons(pilierColor) {
    const color = pilierColor || '#007bff';
    
    // Appliquer la couleur à tous les boutons qui ont besoin de la couleur dynamique
    const buttons = document.querySelectorAll('.btn-dynamic-color');
    buttons.forEach(button => {
        button.style.background = color;
        button.style.borderColor = color;
        button.style.color = 'white';
    });
    
    // Appliquer aussi aux boutons d'ajout d'objectifs stratégiques
    const addButtons = document.querySelectorAll('button[onclick*="ajouterObjectifStrategique"]');
    addButtons.forEach(button => {
        if (button.classList.contains('btn-success') || button.classList.contains('btn-primary')) {
            button.style.background = color;
            button.style.borderColor = color;
            button.style.color = 'white';
        }
    });
}

// Fonction pour afficher des notifications toast
function showToast(type, message) {
    // Définir les couleurs et icônes selon le type
    const toastConfig = {
        success: {
            bgClass: 'bg-success',
            icon: 'check-circle',
            title: 'Succès'
        },
        error: {
            bgClass: 'bg-danger',
            icon: 'exclamation-circle',
            title: 'Erreur'
        },
        warning: {
            bgClass: 'bg-warning',
            icon: 'exclamation-triangle',
            title: 'Attention'
        },
        info: {
            bgClass: 'bg-info',
            icon: 'info-circle',
            title: 'Information'
        }
    };
    
    const config = toastConfig[type] || toastConfig.info;
    
    // Créer un élément toast Bootstrap amélioré
    const toastHtml = `
        <div class="toast align-items-center text-white ${config.bgClass} border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-${config.icon} me-2 fs-5"></i>
                        <div>
                            <strong class="me-2">${config.title}:</strong>
                            ${message}
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    // Utiliser le conteneur toast existant
    const toastContainer = document.getElementById('toast-container');
    
    // Ajouter le toast au conteneur
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    // Récupérer le dernier toast ajouté
    const toastElement = toastContainer.lastElementChild;
    
    // Initialiser et afficher le toast
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: 4000
    });
    
    toast.show();
    
    // Supprimer le toast du DOM après qu'il soit caché
    toastElement.addEventListener('hidden.bs.toast', function() {
        toastElement.remove();
    });
    
    // Log pour le débogage
    console.log(`🍞 [TOAST] ${type.toUpperCase()}: ${message}`);
}

// Fonction pour ajouter un objectif spécifique
function ajouterObjectifSpecifique(objectifStrategiqueId) {
    console.log('🚀 [DEBUG] ajouterObjectifSpecifique appelée avec objectifStrategiqueId:', objectifStrategiqueId);
    
    // Pré-remplir l'objectif stratégique sélectionné
    document.getElementById('createObjectifSpecifiqueObjectifStrategiqueId').value = objectifStrategiqueId;
    
    // Suggérer un code basé sur les objectifs spécifiques existants
    fetch(`/api/objectifs-specifiques/codes/${objectifStrategiqueId}`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Codes existants reçus:', data);
            const codeInput = document.getElementById('createObjectifSpecifiqueCode');
            const existingCodes = data.codes;
            let nextCode = 'PIL1';
            
            if (existingCodes.length > 0) {
                // Trouver le prochain numéro disponible
                const numbers = existingCodes.map(code => parseInt(code.replace('PIL', ''))).filter(n => !isNaN(n));
                if (numbers.length > 0) {
                    const maxNumber = Math.max(...numbers);
                    nextCode = `PIL${maxNumber + 1}`;
                }
            }
            
            console.log('🔢 [DEBUG] Code suggéré:', nextCode);
            codeInput.value = nextCode;
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors de la récupération des codes:', error);
        });
    
    // Afficher la modale de création
    const modal = new bootstrap.Modal(document.getElementById('createObjectifSpecifiqueModal'));
    modal.show();
}

// Fonction pour modifier un objectif spécifique
function modifierObjectifSpecifique(objectifSpecifiqueId) {
    console.log('🚀 [DEBUG] modifierObjectifSpecifique appelée avec objectifSpecifiqueId:', objectifSpecifiqueId);
    
    // Charger les données de l'objectif spécifique
    fetch(`/api/objectifs-specifiques/${objectifSpecifiqueId}`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Données de l\'objectif spécifique reçues:', data);
            
            // Remplir le formulaire d'édition
            document.getElementById('editObjectifSpecifiqueId').value = objectifSpecifiqueId;
            document.getElementById('editObjectifSpecifiqueCode').value = data.objectif_specifique.code;
            document.getElementById('editObjectifSpecifiqueLibelle').value = data.objectif_specifique.libelle;
            document.getElementById('editObjectifSpecifiqueDescription').value = data.objectif_specifique.description || '';
            document.getElementById('editObjectifSpecifiqueObjectifStrategiqueId').value = data.objectif_specifique.objectif_strategique_id;
            document.getElementById('editObjectifSpecifiqueOwnerId').value = data.objectif_specifique.owner_id || '';
            
            // Afficher la modale d'édition
            const modal = new bootstrap.Modal(document.getElementById('editObjectifSpecifiqueModal'));
            modal.show();
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors du chargement des données:', error);
            showToast('error', 'Erreur lors du chargement des données de l\'objectif spécifique');
        });
}

// Fonction pour ajouter une action
function ajouterAction(objectifSpecifiqueId) {
    console.log('🚀 [DEBUG] ajouterAction appelée avec objectifSpecifiqueId:', objectifSpecifiqueId);
    
    // Pré-remplir l'objectif spécifique sélectionné
    document.getElementById('createActionObjectifSpecifiqueId').value = objectifSpecifiqueId;
    
    // Suggérer un code basé sur les actions existantes
    fetch(`/api/actions/codes/${objectifSpecifiqueId}`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Codes existants reçus:', data);
            const codeInput = document.getElementById('createActionCode');
            const existingCodes = data.codes;
            let nextCode = 'A1';
            
            if (existingCodes.length > 0) {
                // Trouver le prochain numéro disponible
                const numbers = existingCodes.map(code => parseInt(code.replace('A', ''))).filter(n => !isNaN(n));
                if (numbers.length > 0) {
                    const maxNumber = Math.max(...numbers);
                    nextCode = `A${maxNumber + 1}`;
                }
            }
            
            console.log('🔢 [DEBUG] Code suggéré:', nextCode);
            codeInput.value = nextCode;
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors de la récupération des codes:', error);
        });
    
    // Afficher la modale de création
    const modal = new bootstrap.Modal(document.getElementById('createActionModal'));
    modal.show();
}

// Fonction pour modifier une action
function modifierAction(actionId) {
    console.log('🚀 [DEBUG] modifierAction appelée avec actionId:', actionId);
    
    // Charger les données de l'action
    fetch(`/api/actions/${actionId}`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Données de l\'action reçues:', data);
            
            // Remplir le formulaire d'édition
            document.getElementById('editActionId').value = actionId;
            document.getElementById('editActionCode').value = data.action.code;
            document.getElementById('editActionLibelle').value = data.action.libelle;
            document.getElementById('editActionDescription').value = data.action.description || '';
            document.getElementById('editActionObjectifSpecifiqueId').value = data.action.objectif_specifique_id;
            document.getElementById('editActionOwnerId').value = data.action.owner_id || '';
            
            // Afficher la modale d'édition
            const modal = new bootstrap.Modal(document.getElementById('editActionModal'));
            modal.show();
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors du chargement des données:', error);
            showToast('error', 'Erreur lors du chargement des données de l\'action');
        });
}

// Fonction pour modifier une sous-action
function modifierSousAction(sousActionId) {
    console.log('🚀 [DEBUG] modifierSousAction appelée avec sousActionId:', sousActionId);
    
    // Charger les données de la sous-action
    fetch(`/api/sous-actions/${sousActionId}`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Données de la sous-action reçues:', data);
            
            // Remplir le formulaire d'édition
            document.getElementById('editSousActionId').value = sousActionId;
            document.getElementById('editSousActionCode').value = data.sous_action.code;
            document.getElementById('editSousActionLibelle').value = data.sous_action.libelle;
            document.getElementById('editSousActionDescription').value = data.sous_action.description || '';
            document.getElementById('editSousActionActionId').value = data.sous_action.action_id;
            document.getElementById('editSousActionTauxAvancement').value = data.sous_action.taux_avancement;
            document.getElementById('editSousActionDateEcheance').value = data.sous_action.date_echeance || '';
            document.getElementById('editSousActionOwnerId').value = data.sous_action.owner_id || '';
            
            // Afficher la modale d'édition
            const modal = new bootstrap.Modal(document.getElementById('editSousActionModal'));
            modal.show();
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors du chargement des données:', error);
            showToast('error', 'Erreur lors du chargement des données de la sous-action');
        });
}

// Fonction pour ajouter un objectif stratégique
function ajouterObjectifStrategique(pilierId) {
    console.log('🚀 [DEBUG] ajouterObjectifStrategique appelée avec pilierId:', pilierId);
    
    // Pré-remplir le pilier sélectionné
    document.getElementById('createObjectifStrategiquePilierId').value = pilierId;
    
    // Suggérer un code basé sur les objectifs stratégiques existants
    fetch(`/api/objectifs-strategiques/codes/${pilierId}`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Codes existants reçus:', data);
            const codeInput = document.getElementById('createObjectifStrategiqueCode');
            const existingCodes = data.codes;
            let nextCode = 'OS1';
            
            if (existingCodes.length > 0) {
                // Trouver le prochain numéro disponible
                const numbers = existingCodes.map(code => parseInt(code.replace('OS', ''))).filter(n => !isNaN(n));
                if (numbers.length > 0) {
                    const maxNumber = Math.max(...numbers);
                    nextCode = `OS${maxNumber + 1}`;
                }
            }
            
            console.log('🔢 [DEBUG] Code suggéré:', nextCode);
            codeInput.value = nextCode;
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors de la récupération des codes:', error);
        });
    
    // Afficher la modale de création
    const modal = new bootstrap.Modal(document.getElementById('createObjectifStrategiqueModal'));
    modal.show();
}

// Fonction pour modifier un objectif stratégique
function modifierObjectifStrategique(objectifStrategiqueId) {
    console.log('🚀 [DEBUG] modifierObjectifStrategique appelée avec objectifStrategiqueId:', objectifStrategiqueId);
    
    // Charger les données de l'objectif stratégique
    fetch(`/api/objectifs-strategiques/${objectifStrategiqueId}`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Données de l\'objectif stratégique reçues:', data);
            
            // Remplir le formulaire d'édition
            document.getElementById('editObjectifStrategiqueId').value = objectifStrategiqueId;
            document.getElementById('editObjectifStrategiqueCode').value = data.objectif_strategique.code;
            document.getElementById('editObjectifStrategiqueLibelle').value = data.objectif_strategique.libelle;
            document.getElementById('editObjectifStrategiqueDescription').value = data.objectif_strategique.description || '';
            document.getElementById('editObjectifStrategiquePilierId').value = data.objectif_strategique.pilier_id;
            document.getElementById('editObjectifStrategiqueOwnerId').value = data.objectif_strategique.owner_id || '';
            
            // Afficher la modale d'édition
            const modal = new bootstrap.Modal(document.getElementById('editObjectifStrategiqueModal'));
            modal.show();
        })
        .catch(error => {
            console.error('❌ [DEBUG] Erreur lors du chargement des données:', error);
            showToast('error', 'Erreur lors du chargement des données de l\'objectif stratégique');
        });
}

// Fonction pour charger les données d'un pilier pour l'édition
function chargerDonneesPilierEdit(button) {
    console.log('🚀 [DEBUG] chargerDonneesPilierEdit appelée');
    
    const pilierId = button.getAttribute('data-pilier-id');
    const code = button.getAttribute('data-pilier-code');
    const libelle = button.getAttribute('data-pilier-libelle');
    const description = button.getAttribute('data-pilier-description');
    const color = button.getAttribute('data-pilier-color');
    
    console.log('📊 [DEBUG] Données du pilier:', { pilierId, code, libelle, description, color });
    console.log('🔍 [DEBUG] Élément libelle trouvé:', document.getElementById('editPilierLibelle'));
    
    // Remplir le formulaire d'édition
    document.getElementById('editPilierId').value = pilierId;
    document.getElementById('editPilierCode').value = code;
    document.getElementById('editPilierLibelle').value = libelle;
    document.getElementById('editPilierDescription').value = description || '';
    
    // Charger la couleur existante du pilier
    const editSelectedColorInput = document.getElementById('edit_selected_color');
    const editSelectedColorPreview = document.getElementById('editSelectedColorPreview');
    const editSelectedColorName = document.getElementById('editSelectedColorName');
    
    if (editSelectedColorInput && color) {
        editSelectedColorInput.value = color;
        console.log('🎨 [DEBUG] Couleur chargée:', color);
        
        // Sélectionner visuellement l'option de couleur correspondante
        const colorItems = document.querySelectorAll('.color-item-edit');
        colorItems.forEach(item => {
            item.classList.remove('selected');
            if (item.getAttribute('data-color') === color) {
                item.classList.add('selected');
                console.log('✅ [DEBUG] Option de couleur sélectionnée:', color);
                
                // Mettre à jour l'aperçu
                if (editSelectedColorPreview && editSelectedColorName) {
                    const colorCircle = item.querySelector('.color-circle');
                    const name = item.getAttribute('data-name');
                    editSelectedColorPreview.style.background = colorCircle.style.background;
                    editSelectedColorName.textContent = name;
                }
            }
        });
    }
    
    console.log('✅ [DEBUG] Formulaire rempli avec les valeurs:', {
        id: document.getElementById('editPilierId').value,
        code: document.getElementById('editPilierCode').value,
        libelle: document.getElementById('editPilierLibelle').value,
        description: document.getElementById('editPilierDescription').value,
        color: editSelectedColorInput ? editSelectedColorInput.value : 'non défini'
    });
    
    // Afficher la modale d'édition
    const modal = new bootstrap.Modal(document.getElementById('editPilierModal'));
    modal.show();
}

// Fonction pour ouvrir la vue générale
function ouvrirVueGenerale() {
    console.log('🚀 [DEBUG] ouvrirVueGenerale appelée');
    
    // Rediriger vers la page de vue générale
    window.location.href = '{{ route("vue-generale") }}';
}

// Fonction pour voir les détails d'un pilier
function voirPilier(pilierId, code, libelle) {
    console.log('🚀 [DEBUG] Voir pilier:', { pilierId, code, libelle });
    
    currentPilier = { id: pilierId, code, libelle };
    currentObjectifStrategique = null;
    currentObjectifSpecifique = null;
    currentAction = null;
    
    const modalTitle = document.getElementById('hierarchieModalTitle');
    const modalBody = document.getElementById('hierarchieModalBody');
    const btnRetour = document.getElementById('btnRetour');
    
    modalTitle.textContent = `Détails du Pilier ${code}`;
    btnRetour.style.display = 'block';
    btnRetour.onclick = retourPiliers;
    
    // Afficher un indicateur de chargement
    modalBody.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-3 text-muted">Chargement des données du pilier...</p>
        </div>
    `;
    
    // Charger les objectifs stratégiques via AJAX
    fetch(`/api/piliers/${pilierId}/objectifs-strategiques`)
        .then(response => response.json())
        .then(data => {
            console.log('📊 [DEBUG] Données du pilier reçues:', data);
            
            let objectifsStrategiquesHtml = '';
            if (data.objectifs_strategiques && data.objectifs_strategiques.length > 0) {
                data.objectifs_strategiques.forEach(objectif => {
                    objectifsStrategiquesHtml += `
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 shadow-sm hover-lift">
                                <div class="card-header bg-gradient-success text-white d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <span class="badge bg-light text-dark me-2">${code}.${objectif.code}</span>
                                        ${objectif.libelle}
                                    </h6>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-light"
                                                onclick="voirObjectifStrategique(${objectif.id}, '${escapeJsString(objectif.code)}', '${escapeJsString(objectif.libelle)}', ${pilierId}, '${escapeJsString(code)}', '${escapeJsString(libelle)}')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-light"
                                                onclick="modifierObjectifStrategique(${objectif.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Description:</strong>
                                        <p class="mb-0 text-muted">${escapeJsString(objectif.description || 'Aucune description')}</p>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Owner:</strong>
                                        <div class="mt-1">
                                            ${objectif.owner ? `<span class="badge bg-success"><i class="fas fa-user me-1"></i>${objectif.owner.name || objectif.owner}</span>` : '<span class="text-muted small">Non assigné</span>'}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Progression:</strong>
                                        <div class="progress mt-2" style="height: 15px;">
                                            <div class="progress-bar bg-success" style="width: ${objectif.taux_avancement}%" 
                                                 role="progressbar" aria-valuenow="${objectif.taux_avancement}" aria-valuemin="0" aria-valuemax="100">
                                                ${objectif.taux_avancement}%
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-info">
                                            <i class="fas fa-list-check me-1"></i>
                                            ${objectif.objectifs_specifiques_count || 0} objectifs spécifiques
                                        </span>
                                        <button type="button" class="btn btn-success btn-sm" 
                                                onclick="voirObjectifStrategique(${objectif.id}, '${escapeJsString(objectif.code)}', '${escapeJsString(objectif.libelle)}', ${pilierId}, '${escapeJsString(code)}', '${escapeJsString(libelle)}')">
                                            <i class="fas fa-arrow-right me-1"></i>
                                            Voir détails
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            } else {
                objectifsStrategiquesHtml = `
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-bullseye fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun objectif stratégique</h5>
                            <p class="text-muted">Ce pilier n'a pas encore d'objectifs stratégiques.</p>
                            <button type="button" class="btn btn-dynamic-color" onclick="ajouterObjectifStrategique(${pilierId})" style="background: ${data.color || '#007bff'}; border-color: ${data.color || '#007bff'}; color: white; font-weight: 600; padding: 12px 24px; font-size: 1.1rem;">
                                <i class="fas fa-plus me-2"></i>
                                Créer le premier objectif
                            </button>
                        </div>
                    </div>
                `;
            }
            
            modalBody.innerHTML = `
                <!-- Informations du pilier -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-info-circle me-2"></i>
                                Détails du Pilier
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Code:</strong>
                                    <span class="badge bg-primary ms-2">${code}</span>
                                </div>
                                <div class="mb-3">
                                    <strong>Libellé:</strong>
                                    <p class="mb-0">${escapeJsString(libelle)}</p>
                                </div>
                                <div class="mb-3">
                                    <strong>Progression:</strong>
                                    <div class="progress mt-2" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: ${data.taux_avancement}%" 
                                             role="progressbar" aria-valuenow="${data.taux_avancement}" aria-valuemin="0" aria-valuemax="100">
                                            <strong>${data.taux_avancement}%</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-line me-2"></i>
                                Statistiques
                            </div>
                            <div class="card-body text-center">
                                <div class="display-4 text-success mb-2">${data.taux_avancement}%</div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="border-end">
                                            <div class="h4 text-primary">${data.objectifs_strategiques ? data.objectifs_strategiques.length : 0}</div>
                                            <small class="text-muted">Objectifs Stratégiques</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="h4 text-success">0</div>
                                        <small class="text-muted">Terminés</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Objectifs Stratégiques -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">
                                <i class="fas fa-bullseye me-2 text-success"></i>
                                Objectifs Stratégiques (${data.objectifs_strategiques ? data.objectifs_strategiques.length : 0})
                            </h5>
                            <button type="button" class="btn btn-success" onclick="ajouterObjectifStrategique(${pilierId})">
                                <i class="fas fa-plus me-2"></i>
                                Ajouter un Objectif
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    ${objectifsStrategiquesHtml}
                </div>
            `;
            
            // Appliquer la couleur dynamique aux boutons
            applyDynamicColorToButtons(data.color);
        })
        .catch(error => {
            console.error('❌ [ERROR] Erreur lors du chargement du pilier:', error);
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Erreur lors du chargement des données du pilier. Veuillez réessayer.
                </div>
            `;
        });
}

// Fonction pour retourner à la liste des piliers
function retourPiliers() {
    console.log('🔄 [DEBUG] Retour à la liste des piliers');
    currentPilier = null;
    currentObjectifStrategique = null;
    currentObjectifSpecifique = null;
    currentAction = null;
    chargerListePiliers();
}

// Fonction pour ouvrir le modal Vue Générale
function openVueGeneraleModal() {
    console.log('🔄 [VUE-GENERALE] Fonction openVueGeneraleModal appelée');
    
    // Utiliser directement le dispatch d'événement Livewire
    console.log('🔄 [VUE-GENERALE] Dispatch de l\'événement openVueGeneraleModal...');
    Livewire.dispatch('openVueGeneraleModal');
}

// Fonction pour ouvrir le modal hiérarchique
function openPilierHierarchiqueModal(pilierId) {
    console.log('🔄 [HIERARCHIQUE] Fonction openPilierHierarchiqueModal appelée avec pilierId:', pilierId);
    
    // Utiliser directement le dispatch d'événement Livewire
    console.log('🔄 [HIERARCHIQUE] Dispatch de l\'événement openPilierHierarchiqueModal...');
    
    // Vérifier que Livewire est disponible
    if (typeof Livewire !== 'undefined') {
        // Essayer de cibler spécifiquement le composant
        const components = Livewire.all();
        let componentFound = false;
        
        console.log('🔍 [HIERARCHIQUE] Composants Livewire disponibles:', Object.keys(components));
        
        // Lister tous les composants pour le débogage
        for (let componentId in components) {
            const component = components[componentId];
            console.log('🔍 [HIERARCHIQUE] Composant:', componentId, 'Propriétés:', Object.keys(component.$wire || {}));
        }
        
        for (let componentId in components) {
            const component = components[componentId];
            if (component.$wire && typeof component.$wire.openModal === 'function') {
                                // Vérifier si c'est le bon composant en cherchant la propriété componentType
                const isHierarchiqueComponent = component.$wire.componentType === 'hierarchique';
                
                if (isHierarchiqueComponent) {
                    console.log('🔍 [HIERARCHIQUE] Composant hiérarchique trouvé:', componentId);
                    try {
                        component.$wire.openModal({ pilierId: pilierId });
                        componentFound = true;
                        console.log('✅ [HIERARCHIQUE] Méthode openModal appelée directement');
                        break;
                    } catch (e) {
                        console.log('❌ [HIERARCHIQUE] Erreur lors de l\'appel direct:', e);
                    }
                } else {
                    console.log('🔍 [HIERARCHIQUE] Composant ignoré (pas hiérarchique):', componentId);
                }
            }
        }
        
        if (!componentFound) {
            // Essayer de cibler le composant par ID
            const hierarchiqueComponent = document.getElementById('pilier-hierarchique-modal');
            if (hierarchiqueComponent && hierarchiqueComponent.__livewire) {
                console.log('🔍 [HIERARCHIQUE] Composant trouvé par ID');
                try {
                    hierarchiqueComponent.__livewire.openModal({ pilierId: pilierId });
                    console.log('✅ [HIERARCHIQUE] Méthode openModal appelée via ID');
                } catch (e) {
                    console.log('❌ [HIERARCHIQUE] Erreur lors de l\'appel via ID:', e);
                    // Fallback vers le dispatch d'événement
                    Livewire.dispatch('openPilierHierarchiqueModal', { pilierId: pilierId });
                    console.log('✅ [HIERARCHIQUE] Événement dispatché (fallback final)');
                }
            } else {
                // Fallback vers le dispatch d'événement
                Livewire.dispatch('openPilierHierarchiqueModal', { pilierId: pilierId });
                console.log('✅ [HIERARCHIQUE] Événement dispatché (fallback)');
            }
        }
    } else {
        console.error('❌ [HIERARCHIQUE] Livewire n\'est pas disponible');
    }
}

// Écouteur pour synchroniser les taux en temps réel sur la page principale
document.addEventListener('livewire:init', () => {
    Livewire.on('tauxUpdated', (event) => {
        console.log('🔄 [SYNC-PRINCIPAL] Événement tauxUpdated reçu:', event);
        
        const tauxData = event[0];
        
        // Mettre à jour les taux des piliers sur la page principale
        if (tauxData.pilier) {
            const pilierId = tauxData.pilier.id;
            const pilierTaux = tauxData.pilier.taux;
            
            // Mettre à jour la barre de progression du pilier
            const pilierProgressBar = document.querySelector(`[data-pilier-id="${pilierId}"] .progress-bar`);
            if (pilierProgressBar) {
                pilierProgressBar.style.width = pilierTaux + '%';
                pilierProgressBar.setAttribute('aria-valuenow', pilierTaux);
                pilierProgressBar.innerHTML = `<strong>${pilierTaux.toFixed(2)}%</strong>`;
            }
            
            // Mettre à jour le pourcentage affiché
            const pilierTauxElement = document.querySelector(`[data-pilier-id="${pilierId}"] .taux-avancement`);
            if (pilierTauxElement) {
                pilierTauxElement.textContent = pilierTaux.toFixed(2) + '%';
            }
            
            console.log('✅ [SYNC-PRINCIPAL] Taux du pilier mis à jour:', pilierId, pilierTaux);
        }
    });
    
    // Écouteur pour vérifier que l'événement hiérarchique est bien reçu
    Livewire.on('openPilierHierarchiqueModal', (event) => {
        console.log('🔄 [HIERARCHIQUE] Événement reçu par l\'écouteur:', event);
        
        // Essayer de trouver le composant hiérarchique et l'appeler
        const components = Livewire.all();
        for (let componentId in components) {
            const component = components[componentId];
            if (component.$wire && component.$wire.showModal !== undefined) {
                console.log('🔍 [HIERARCHIQUE] Composant modal trouvé:', componentId);
                try {
                    component.$wire.openModal(event[0]);
                    console.log('✅ [HIERARCHIQUE] Modal ouvert via écouteur');
                    break;
                } catch (e) {
                    console.log('❌ [HIERARCHIQUE] Erreur lors de l\'ouverture via écouteur:', e);
                }
            }
        }
    });
});

    // JavaScript pour le sélecteur de couleur moderne
document.addEventListener('DOMContentLoaded', function() {
    // Sélecteur de création
    const colorItems = document.querySelectorAll('.color-item');
    const selectedColorInput = document.getElementById('selected_color');
    const selectedColorPreview = document.getElementById('selectedColorPreview');
    const selectedColorName = document.getElementById('selectedColorName');
    
    // Sélectionner la première couleur par défaut
    if (colorItems.length > 0) {
        colorItems[0].classList.add('selected');
        updateColorPreview(colorItems[0], selectedColorPreview, selectedColorName);
    }
    
    colorItems.forEach(item => {
        item.addEventListener('click', function() {
            // Retirer la sélection précédente
            colorItems.forEach(opt => opt.classList.remove('selected'));
            
            // Ajouter la sélection à l'item cliqué
            this.classList.add('selected');
            
            // Mettre à jour la valeur cachée et l'aperçu
            const color = this.getAttribute('data-color');
            const name = this.getAttribute('data-name');
            
            if (selectedColorInput) {
                selectedColorInput.value = color;
            }
            
            updateColorPreview(this, selectedColorPreview, selectedColorName);
        });
    });
    
    // Sélecteur d'édition
    const colorItemsEdit = document.querySelectorAll('.color-item-edit');
    const editSelectedColorInput = document.getElementById('edit_selected_color');
    const editSelectedColorPreview = document.getElementById('editSelectedColorPreview');
    const editSelectedColorName = document.getElementById('editSelectedColorName');
    
    colorItemsEdit.forEach(item => {
        item.addEventListener('click', function() {
            // Retirer la sélection précédente
            colorItemsEdit.forEach(opt => opt.classList.remove('selected'));
            
            // Ajouter la sélection à l'item cliqué
            this.classList.add('selected');
            
            // Mettre à jour la valeur cachée et l'aperçu
            const color = this.getAttribute('data-color');
            const name = this.getAttribute('data-name');
            
            if (editSelectedColorInput) {
                editSelectedColorInput.value = color;
            }
            
            updateColorPreview(this, editSelectedColorPreview, editSelectedColorName);
        });
    });
    
    // Fonction pour mettre à jour l'aperçu de couleur
    function updateColorPreview(item, previewElement, nameElement) {
        if (previewElement && nameElement) {
            const colorCircle = item.querySelector('.color-circle');
            const name = item.getAttribute('data-name');
            
            // Copier le style de la couleur
            previewElement.style.background = colorCircle.style.background;
            nameElement.textContent = name;
        }
    }
});

// Fonction pour ouvrir la modal hiérarchique V2
function openPilierHierarchiqueV2(pilierId) {
    console.log('🔄 Ouverture modal V2 pour pilier:', pilierId);
    console.log('📅 Timestamp:', new Date().toISOString());
    
    // Vérifier que Livewire est disponible
    if (typeof Livewire === 'undefined') {
        console.error('❌ Livewire non disponible');
        return;
    }
    
    // Dispatcher l'événement Livewire
    try {
        Livewire.dispatch('openPilierHierarchique', { pilierId: pilierId });
        console.log('✅ Événement Livewire envoyé avec succès');
        
        // Attendre un peu puis vérifier que le composant a reçu l'événement
        setTimeout(() => {
            console.log('⏰ Vérification après délai');
        }, 100);
        
    } catch (error) {
        console.error('❌ Erreur lors de l\'envoi de l\'événement:', error);
    }
}

// Fonction pour afficher l'aperçu des couleurs hiérarchiques
function showColorPreview() {
    const piliers = @json($piliers);
    let previewHtml = '<div class="modal fade" id="colorPreviewModal" tabindex="-1">';
    previewHtml += '<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">';
    previewHtml += '<div class="modal-content">';
    previewHtml += '<div class="modal-header">';
    previewHtml += '<h5 class="modal-title"><i class="fas fa-palette me-2"></i>Aperçu du Système de Couleurs Hiérarchiques</h5>';
    previewHtml += '<button type="button" class="btn-close" data-bs-dismiss="modal"></button>';
    previewHtml += '</div>';
    previewHtml += '<div class="modal-body">';
    previewHtml += '<p class="text-muted mb-4">Chaque pilier a sa propre couleur qui se propage dans toute sa hiérarchie avec des variations progressives.</p>';
    
    piliers.forEach(pilier => {
        previewHtml += '<div class="card mb-3">';
        previewHtml += '<div class="card-header" style="background: ' + (pilier.color || '#007bff') + '; color: white;">';
        previewHtml += '<h6 class="mb-0">' + pilier.code + ' - ' + pilier.libelle + '</h6>';
        previewHtml += '</div>';
        previewHtml += '<div class="card-body">';
        previewHtml += '<div class="row">';
        
        const levels = [
            { name: 'Pilier', level: 0 },
            { name: 'OS', level: 1 },
            { name: 'OSP', level: 2 },
            { name: 'Action', level: 3 },
            { name: 'SA', level: 4 }
        ];
        
        levels.forEach(level => {
            const color = pilier.color || '#007bff';
            const hex = color.replace('#', '');
            const r = parseInt(hex.substr(0, 2), 16);
            const g = parseInt(hex.substr(2, 2), 16);
            const b = parseInt(hex.substr(4, 2), 16);
            
            // Calculer la variation selon le niveau
            const factors = [1.0, 0.85, 0.7, 0.55, 0.4];
            const factor = factors[level.level];
            
            const newR = Math.min(255, Math.round(r + (255 - r) * (1 - factor)));
            const newG = Math.min(255, Math.round(g + (255 - g) * (1 - factor)));
            const newB = Math.min(255, Math.round(b + (255 - b) * (1 - factor)));
            
            const hierarchicalColor = '#' + 
                newR.toString(16).padStart(2, '0') + 
                newG.toString(16).padStart(2, '0') + 
                newB.toString(16).padStart(2, '0');
            
            const luminance = (0.299 * newR + 0.587 * newG + 0.114 * newB) / 255;
            const textColor = luminance > 0.5 ? 'dark' : 'white';
            
            previewHtml += '<div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-3">';
            previewHtml += '<div class="text-center color-preview-item">';
            previewHtml += '<div class="badge fs-6 mb-2 color-badge" style="background: ' + hierarchicalColor + '; color: ' + textColor + '; padding: 8px 12px; width: 100%; max-width: 120px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">';
            previewHtml += level.name;
            previewHtml += '</div>';
            previewHtml += '<div class="small text-muted color-code" style="font-size: 0.75rem; word-break: break-all;">' + hierarchicalColor + '</div>';
            previewHtml += '</div>';
            previewHtml += '</div>';
        });
        
        previewHtml += '</div>';
        previewHtml += '</div>';
        previewHtml += '</div>';
    });
    
    previewHtml += '</div>';
    previewHtml += '<div class="modal-footer">';
    previewHtml += '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>';
    previewHtml += '</div>';
    previewHtml += '</div>';
    previewHtml += '</div>';
    previewHtml += '</div>';
    
    // Supprimer l'ancien modal s'il existe
    const oldModal = document.getElementById('colorPreviewModal');
    if (oldModal) {
        oldModal.remove();
    }
    
    // Ajouter le nouveau modal au body
    document.body.insertAdjacentHTML('beforeend', previewHtml);
    
    // Afficher le modal
    const modal = new bootstrap.Modal(document.getElementById('colorPreviewModal'));
    modal.show();
}

// Fonction pour recharger les objectifs stratégiques
function rechargerObjectifsStrategiques(pilierId, container) {
    fetch(`/api/piliers/${pilierId}/objectifs-strategiques`)
        .then(response => response.json())
        .then(data => {
            if (data.objectifs_strategiques && data.objectifs_strategiques.length > 0) {
                let html = '';
                data.objectifs_strategiques.forEach(objectif => {
                    html += `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <span class="badge bg-info me-2">${objectif.code}</span>
                                        ${objectif.libelle}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="progress mb-2" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: ${objectif.taux_avancement}%"></div>
                                    </div>
                                    <span class="badge bg-success">${objectif.taux_avancement}%</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
                container.innerHTML = html;
            } else {
                container.innerHTML = '<div class="col-12"><p class="text-muted text-center">Aucun objectif stratégique</p></div>';
            }
        })
        .catch(error => {
            console.error('Erreur lors du rechargement des objectifs stratégiques:', error);
            container.innerHTML = '<div class="col-12"><p class="text-danger text-center">Erreur lors du chargement</p></div>';
        });
}

// ========================================
// FONCTIONS DE RECHERCHE SIMPLE POUR PILIERS
// ========================================

/**
 * Filtrer les piliers selon le terme de recherche
 */
function filterPiliers(searchTerm) {
    const table = document.querySelector('table.table-hover');
    if (!table) return;
    
    const rows = table.querySelectorAll('tbody tr');
    let visibleCount = 0;
    
    searchTerm = searchTerm.toLowerCase().trim();
    
    rows.forEach(row => {
        const shouldShow = pilierMatchesSearch(row, searchTerm);
        
        if (shouldShow) {
            row.style.display = '';
            row.classList.remove('search-hidden');
            visibleCount++;
            highlightPilierMatches(row, searchTerm);
        } else {
            row.style.display = 'none';
            row.classList.add('search-hidden');
            removePilierHighlights(row);
        }
    });
    
    // Mettre à jour le compteur
    updatePiliersCount(visibleCount, rows.length);
    
    // Afficher/masquer le message "aucun résultat"
    updatePiliersEmptyState(visibleCount, searchTerm);
}

/**
 * Vérifier si un pilier correspond à la recherche
 */
function pilierMatchesSearch(row, searchTerm) {
    if (!searchTerm) return true;
    
    // Extraire le texte de toutes les cellules
    const cells = row.querySelectorAll('td');
    let text = '';
    
    cells.forEach(cell => {
        // Ignorer la cellule des actions
        if (!cell.querySelector('.btn-group')) {
            text += ' ' + cell.textContent.trim();
        }
    });
    
    return text.toLowerCase().includes(searchTerm);
}

/**
 * Mettre en surbrillance les correspondances dans un pilier
 */
function highlightPilierMatches(row, searchTerm) {
    if (!searchTerm) return;
    
    const cells = row.querySelectorAll('td');
    cells.forEach(cell => {
        if (!cell.querySelector('.btn-group')) {
            highlightTextInPilierCell(cell, searchTerm);
        }
    });
}

/**
 * Mettre en surbrillance le texte dans une cellule de pilier
 */
function highlightTextInPilierCell(cell, searchTerm) {
    const walker = document.createTreeWalker(
        cell,
        NodeFilter.SHOW_TEXT,
        null,
        false
    );
    
    const textNodes = [];
    let node;
    while (node = walker.nextNode()) {
        textNodes.push(node);
    }
    
    textNodes.forEach(textNode => {
        const text = textNode.textContent;
        const regex = new RegExp(`(${escapeRegex(searchTerm)})`, 'gi');
        
        if (regex.test(text)) {
            const highlightedText = text.replace(regex, '<mark class="pilier-search-highlight">$1</mark>');
            const span = document.createElement('span');
            span.innerHTML = highlightedText;
            textNode.parentNode.replaceChild(span, textNode);
        }
    });
}

/**
 * Supprimer les surbrillances d'un pilier
 */
function removePilierHighlights(row) {
    const highlights = row.querySelectorAll('.pilier-search-highlight');
    highlights.forEach(highlight => {
        const parent = highlight.parentNode;
        parent.replaceChild(document.createTextNode(highlight.textContent), highlight);
        parent.normalize();
    });
}

/**
 * Échapper les caractères spéciaux regex
 */
function escapeRegex(string) {
    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

/**
 * Mettre à jour le compteur de piliers
 */
function updatePiliersCount(visible, total) {
    const header = document.querySelector('.card-header');
    if (header) {
        const currentText = header.innerHTML;
        const newText = currentText.replace(
            /Liste des Piliers \(\d+\)/,
            `Liste des Piliers (${visible === total ? total : visible}/${total})`
        );
        header.innerHTML = newText;
    }
}

/**
 * Mettre à jour l'état vide pour les piliers
 */
function updatePiliersEmptyState(visibleCount, searchTerm) {
    const table = document.querySelector('table.table-hover');
    if (!table) return;
    
    // Supprimer l'ancien message
    const existingMessage = table.parentNode.querySelector('.pilier-search-no-results');
    if (existingMessage) {
        existingMessage.remove();
    }
    
    // Ajouter un message si aucun résultat
    if (visibleCount === 0 && searchTerm.trim()) {
        const message = document.createElement('div');
        message.className = 'pilier-search-no-results alert alert-warning mt-3';
        message.innerHTML = `
            <i class="fas fa-search me-2"></i>
            <strong>Aucun pilier trouvé</strong><br>
            Aucun pilier ne correspond à votre recherche "<em>${searchTerm}</em>".<br>
            <small class="text-muted">Essayez avec un code (P1, P2...), un libellé ou une description</small>
            <button class="btn btn-sm btn-outline-secondary ms-2" onclick="clearPiliersSearch()">
                <i class="fas fa-times me-1"></i>Effacer
            </button>
        `;
        table.parentNode.appendChild(message);
    }
}

/**
 * Effacer la recherche des piliers
 */
function clearPiliersSearch() {
    const searchInput = document.getElementById('searchPiliers');
    if (searchInput) {
        searchInput.value = '';
        filterPiliers('');
        searchInput.focus();
    }
}

// ========================================
// FIN DES FONCTIONS DE RECHERCHE PILIERS
// ========================================

// ========================================
// FONCTION POUR LES COMMENTAIRES D'ACTIONS
// ========================================

/**
 * Fonction pour ouvrir le modal de commentaires d'une action
 * @param {number} actionId - ID de l'action
 */
function openActionComments(actionId) {
    console.log('🔍 [DEBUG] Ouverture du modal de commentaires pour l\'action:', actionId);
    if (typeof Livewire !== 'undefined') {
        Livewire.dispatch('openActionCommentsModal', { actionId: actionId });
    } else {
        console.error('❌ [ERROR] Livewire not initialized');
        alert('Erreur: Livewire n\'est pas initialisé');
    }
}

// ========================================
// FONCTIONS POUR LES COMMENTAIRES HIÉRARCHIQUES
// ========================================

/**
 * Fonction pour ouvrir le modal de commentaires hiérarchiques
 * @param {string} elementType - Type d'élément (pilier, objectif_strategique, objectif_specifique, action, sous_action)
 * @param {number} elementId - ID de l'élément
 */
function openHierarchicalComments(elementType, elementId) {
    console.log('🔍 [DEBUG] Ouverture du modal de commentaires hiérarchiques:', elementType, elementId);
    console.log('🔍 [DEBUG] Livewire disponible:', typeof Livewire !== 'undefined');
    
    if (typeof Livewire !== 'undefined') {
        console.log('🔍 [DEBUG] Dispatch de l\'événement openHierarchicalCommentsModal');
        
        // Essayer plusieurs méthodes de dispatch
        try {
            // Méthode 1: Dispatch global
            Livewire.dispatch('openHierarchicalCommentsModal', { 
                elementType: elementType, 
                elementId: elementId 
            });
            console.log('✅ [DEBUG] Événement dispatché globalement');
            
            // Méthode 2: Dispatch sur le composant spécifique
            const component = Livewire.find('hierarchical-comments-modal');
            if (component) {
                component.call('openModal', elementType, elementId);
                console.log('✅ [DEBUG] Événement dispatché sur le composant');
            } else {
                console.warn('⚠️ [WARNING] Composant hierarchical-comments-modal non trouvé');
                
                // Méthode 3: Essayer avec l'ID
                const componentById = document.getElementById('hierarchical-comments-modal');
                if (componentById) {
                    console.log('🔍 [DEBUG] Composant trouvé par ID, tentative de dispatch direct');
                    Livewire.find(componentById).call('openModal', elementType, elementId);
                } else {
                    console.error('❌ [ERROR] Composant non trouvé par ID non plus');
                }
            }
            
        } catch (error) {
            console.error('❌ [ERROR] Erreur lors du dispatch:', error);
            alert('Erreur lors de l\'ouverture du modal: ' + error.message);
        }
    } else {
        console.error('❌ [ERROR] Livewire not initialized');
        alert('Erreur: Livewire n\'est pas initialisé');
    }
}

// Fonctions spécifiques pour chaque type d'élément
function openPilierComments(pilierId) {
    openHierarchicalComments('pilier', pilierId);
}

function openObjectifStrategiqueComments(osId) {
    openHierarchicalComments('objectif_strategique', osId);
}

function openObjectifSpecifiqueComments(ospId) {
    openHierarchicalComments('objectif_specifique', ospId);
}

function openActionCommentsHierarchical(actionId) {
    openHierarchicalComments('action', actionId);
}

function openSousActionComments(sousActionId) {
    openHierarchicalComments('sous_action', sousActionId);
}

// ========================================
// FIN FONCTIONS COMMENTAIRES HIÉRARCHIQUES
// ========================================

// Fonction de test pour vérifier la disponibilité du composant
function testHierarchicalCommentsComponent() {
    console.log('🔍 [TEST] Test du composant hierarchical-comments-modal');
    
    if (typeof Livewire !== 'undefined') {
        const component = Livewire.find('hierarchical-comments-modal');
        console.log('🔍 [TEST] Composant trouvé:', component);
        
        if (component) {
            console.log('✅ [TEST] Composant disponible, test d\'ouverture');
            component.call('openModal', 'pilier', 1);
        } else {
            console.error('❌ [TEST] Composant non trouvé');
        }
    } else {
        console.error('❌ [TEST] Livewire non disponible');
    }
}

// Exposer la fonction de test globalement
window.testHierarchicalCommentsComponent = testHierarchicalCommentsComponent;

</script>
@endpush

<!-- Composant Livewire pour le modal des détails du pilier - SUPPRIMÉ -->
        <livewire:vue-generale-modal />
        <livewire:pilier-hierarchique-modal wire:key="pilier-hierarchique-modal" id="pilier-hierarchique-modal" />
        <livewire:project-planning-modal wire:key="project-planning-modal" id="project-planning-modal" />
        
        <!-- Composant Livewire pour la modal hiérarchique V2 -->
        <livewire:pilier-hierarchique-v2 wire:key="pilier-hierarchique-v2" />
        
        <!-- Composant Livewire pour le modal des commentaires d'actions -->
        <livewire:action-comments-modal wire:key="action-comments-modal" />
        
        <!-- Composant Livewire pour le modal des commentaires hiérarchiques -->
        <livewire:hierarchical-comments-modal wire:key="hierarchical-comments-modal" id="hierarchical-comments-modal" />
        <livewire:hierarchical-comments-modal wire:key="hierarchical-comments-modal" id="hierarchical-comments-modal" />
        <livewire:hierarchical-comments-modal wire:key="hierarchical-comments-modal" id="hierarchical-comments-modal" />