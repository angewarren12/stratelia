# 🧪 TEST DE LA VALIDATION HIÉRARCHIQUE - SOUS-ACTIONS

## 🎯 **NOUVELLE LOGIQUE IMPLÉMENTÉE**

### **🔐 Règles de Validation Hiérarchique**

1. **Admin Général** : Peut tout faire sans validation
2. **Propriétaire Objectif Stratégique** : Peut tout faire sans validation
3. **Propriétaire Objectif Spécifique** : Peut tout faire sans validation
4. **Propriétaire Action** : Peut tout faire sans validation
5. **Autres Utilisateurs** : Doivent demander validation selon la hiérarchie

### **🎯 Logique de Validation Cascade**

```
Si Action Owner = Sous-Action Owner
├── Validation par → Propriétaire Objectif Spécifique
└── Si pas d'OSP Owner → Propriétaire Objectif Stratégique

Sinon (cas standard)
└── Validation par → Propriétaire de l'Action
```

## 🚀 **EXEMPLES CONCRETS**

### **Exemple 1 : Même Propriétaire Action et Sous-Action**

```
Sous-Action P1.OS1.A1.SA1
├── Propriétaire SA1 : Jean
├── Propriétaire A1 : Jean (même personne)
├── Propriétaire OSP1 : Marie
└── Propriétaire OS1 : Pierre

→ Jean veut diminuer SA1 de 80% à 60%
→ Jean est propriétaire de A1 et SA1
→ Validation requise par Marie (propriétaire OSP1)
```

### **Exemple 2 : Propriétaires Différents**

```
Sous-Action P1.OS1.A1.SA1
├── Propriétaire SA1 : Jean
├── Propriétaire A1 : Marie (personne différente)
├── Propriétaire OSP1 : Pierre
└── Propriétaire OS1 : Sophie

→ Jean veut diminuer SA1 de 80% à 60%
→ Jean n'est PAS propriétaire de A1
→ Validation requise par Marie (propriétaire A1)
```

### **Exemple 3 : Propriétaire Objectif Stratégique**

```
Sous-Action P1.OS1.A1.SA1
├── Propriétaire SA1 : Jean
├── Propriétaire A1 : Marie
├── Propriétaire OSP1 : Pierre
└── Propriétaire OS1 : Sophie

→ Sophie veut diminuer SA1 de 80% à 60%
→ Sophie est propriétaire de OS1
→ Pas de validation requise (autorisation directe)
```

## 🔧 **MODIFICATIONS TECHNIQUES**

### **1. Nouvelle Méthode : `getValidationHierarchy()`**

```php
private function getValidationHierarchy(SousAction $sousAction, User $user): array
{
    // Analyse complète de la hiérarchie des propriétaires
    // Détermine qui peut modifier sans validation
    // Identifie le validateur approprié
}
```

### **2. Nouvelle Méthode : `determineValidator()`**

```php
private function determineValidator(SousAction $sousAction, ?User $actionOwner, ?User $ospOwner, ?User $osOwner): array
{
    // Logique de cascade pour déterminer le validateur
    // Gestion des cas spéciaux et fallbacks
}
```

### **3. Méthode Améliorée : `createProgressionDecreaseValidation()`**

```php
public function createProgressionDecreaseValidation(SousAction $sousAction, User $requester, int $newProgress, string $reason = null): Validation
{
    // Utilise la hiérarchie pour déterminer le validateur
    // Crée la validation avec le bon validateur
    // Envoie la notification au bon niveau
}
```

## 🧪 **TESTS À EFFECTUER**

### **1. Test de la Hiérarchie de Validation**

```bash
# 1. Créer une sous-action avec propriétaire différent de l'action
# 2. Tenter de diminuer la progression
# 3. Vérifier que la validation est créée pour le propriétaire de l'action
# 4. Vérifier les logs de la hiérarchie
```

### **2. Test du Cas Spécial (Même Propriétaire)**

```bash
# 1. Créer une sous-action avec le même propriétaire que l'action
# 2. Tenter de diminuer la progression
# 3. Vérifier que la validation est créée pour le propriétaire OSP
# 4. Vérifier les logs de cascade
```

### **3. Test des Permissions Directes**

```bash
# 1. Se connecter avec le propriétaire de l'objectif stratégique
# 2. Tenter de diminuer une sous-action
# 3. Vérifier qu'aucune validation n'est requise
# 4. Vérifier les logs d'autorisation
```

### **4. Test des Notifications**

```bash
# 1. Créer une demande de validation
# 2. Vérifier que la notification est envoyée au bon validateur
# 3. Vérifier le contenu de la notification
# 4. Vérifier les logs de notification
```

## 📊 **LOGS DE DÉBOGAGE ATTENDUS**

### **Analyse de la Hiérarchie**

```
🔍 Analyse de la hiérarchie de validation
├── sous_action_id: 123
├── sous_action_owner_id: 1 (Jean)
├── action_owner_id: 1 (Jean - même personne)
├── osp_owner_id: 2 (Marie)
├── os_owner_id: 3 (Pierre)
└── user_id: 4 (Paul - demandeur)
```

### **Détermination du Validateur**

```
🎯 Validation par propriétaire OSP (action et sous-action même propriétaire)
├── osp_owner_id: 2
└── osp_owner_name: Marie
```

### **Création de la Validation**

```
✅ Demande de validation créée avec succès
├── validation_id: 456
├── sous_action_id: 123
├── validator_id: 2
├── validator_name: Marie
├── validator_level: objectif_specifique
└── requester_name: Paul
```

## 🔍 **CAS DE TEST SPÉCIAUX**

### **1. Chaîne de Propriétaires Manquants**

```
Sous-Action sans propriétaire d'action
├── Fallback vers propriétaire OSP
├── Si pas d'OSP → propriétaire OS
└── Si pas d'OS → erreur
```

### **2. Validation par Niveaux Supérieurs**

```
Utilisateur niveau Action → Validation par OSP
Utilisateur niveau OSP → Validation par OS
Utilisateur niveau OS → Pas de validation
```

### **3. Gestion des Erreurs**

```
❌ Aucun validateur trouvé dans la hiérarchie
❌ Validateur approprié non trouvé
⚠️ Tentative de création de validation par un utilisateur autorisé
```

## 📱 **INTERFACE UTILISATEUR**

### **Messages d'Information**

-   **"Validation par propriétaire OSP"** : Quand la validation est faite par l'objectif spécifique
-   **"Validation par propriétaire OS"** : Quand la validation est faite par l'objectif stratégique
-   **"Validation par propriétaire de l'action"** : Cas standard

### **Indicateurs Visuels**

-   **👑 Couronne** : Propriétaire de niveau supérieur
-   **🔄 Flèche** : Validation par niveau supérieur
-   **✅ Check** : Autorisation directe
-   **⏳ Horloge** : En attente de validation

## 📋 **CHECKLIST DE VALIDATION**

-   [ ] **Hiérarchie** : Analyse correcte des propriétaires
-   [ ] **Cascade** : Validation par le bon niveau hiérarchique
-   [ ] **Permissions** : Accès direct pour les propriétaires de niveau supérieur
-   [ ] **Notifications** : Envoi au bon validateur
-   [ ] **Logs** : Traçabilité complète de la hiérarchie
-   [ ] **Erreurs** : Gestion des cas limites
-   [ ] **Interface** : Affichage clair des niveaux de validation
-   [ ] **Performance** : Pas de ralentissement notable

## 🎉 **RÉSULTAT ATTENDU**

Après ces tests, vous devriez avoir :

-   ✅ **Une validation hiérarchique intelligente** selon les propriétaires
-   ✅ **Une cascade de validation** qui remonte dans la hiérarchie
-   ✅ **Des permissions claires** pour chaque niveau
-   ✅ **Une traçabilité complète** de la logique de validation
-   ✅ **Une interface utilisateur** qui explique clairement le processus

---

**Statut** : 🟢 **IMPLÉMENTÉ** - Logique de validation hiérarchique créée
**Priorité** : 🔴 **HAUTE** - Gestion intelligente des permissions
**Prochaine étape** : 🧪 **Tests complets et validation des cas limites**

