# API Sous-Actions - Stratelia

## Description
API simple pour récupérer les informations hiérarchiques des sous-actions dans le système Stratelia.

## Endpoints Disponibles

### 1. Liste des Sous-Actions
**GET** `/api/sous-actions`

Récupère la liste paginée de toutes les sous-actions.

#### Paramètres de requête (optionnels)
- `per_page` (int) : Nombre d'éléments par page (défaut: 15)
- `page` (int) : Numéro de page (défaut: 1)

#### Exemple de requête
```
GET /api/sous-actions?per_page=10&page=1
```

#### Exemple de réponse
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "code": "SA001",
      "libelle": "Sous-action exemple",
      "description": "Description de la sous-action",
      "type": "normal",
      "taux_avancement": 75.5,
      "date_echeance": "2024-12-31",
      "date_realisation": null,
      "action_id": 1,
      "owner_id": 1,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "pagination": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 10,
    "total": 50
  }
}
```

### 2. Hiérarchie d'une Sous-Action
**GET** `/api/sous-actions/hierarchy`

Récupère les informations hiérarchiques complètes d'une sous-action spécifique.

#### Paramètres de requête (obligatoire - un des deux)
- `code` (string) : Code de la sous-action
- `id` (int) : ID de la sous-action

#### Exemple de requête
```
GET /api/sous-actions/hierarchy?code=SA001
GET /api/sous-actions/hierarchy?id=1
```

#### Exemple de réponse
```json
{
  "success": true,
  "data": {
    "sous_action": {
      "id": 1,
      "code": "SA001",
      "libelle": "Sous-action exemple",
      "description": "Description de la sous-action",
      "type": "normal",
      "taux_avancement": 75.5,
      "date_echeance": "2024-12-31",
      "date_realisation": null,
      "owner_id": 1,
      "owner_name": "John Doe",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    "action_parente": {
      "id": 1,
      "code": "A001",
      "libelle": "Action parente",
      "description": "Description de l'action",
      "owner_id": 2,
      "owner_name": "Jane Smith",
      "taux_avancement": 60.0
    },
    "objectif_specifique_parent": {
      "id": 1,
      "code": "OSP001",
      "libelle": "Objectif spécifique",
      "description": "Description de l'objectif spécifique",
      "owner_id": 3,
      "owner_name": "Bob Johnson",
      "taux_avancement": 45.0
    },
    "objectif_strategique_parent": {
      "id": 1,
      "code": "OS001",
      "libelle": "Objectif stratégique",
      "description": "Description de l'objectif stratégique",
      "owner_id": 4,
      "owner_name": "Alice Brown",
      "taux_avancement": 30.0
    },
    "pilier_parent": {
      "id": 1,
      "code": "P001",
      "libelle": "Pilier stratégique",
      "description": "Description du pilier",
      "owner_id": 5,
      "owner_name": "Charlie Wilson",
      "color": "#3498db",
      "taux_avancement": 25.0
    }
  }
}
```

## Codes de Statut HTTP

- `200` : Succès
- `400` : Requête invalide (paramètres manquants)
- `404` : Sous-action non trouvée
- `500` : Erreur serveur

## Gestion des Erreurs

En cas d'erreur, l'API retourne une réponse JSON avec les informations suivantes :

```json
{
  "success": false,
  "message": "Description de l'erreur",
  "error": "Détails techniques (en mode développement)"
}
```

## Exemples d'Utilisation

### cURL
```bash
# Récupérer la hiérarchie par code
curl -X GET "http://votre-domaine.com/api/sous-actions/hierarchy?code=SA001"

# Récupérer la hiérarchie par ID
curl -X GET "http://votre-domaine.com/api/sous-actions/hierarchy?id=1"

# Lister les sous-actions
curl -X GET "http://votre-domaine.com/api/sous-actions?per_page=20&page=1"
```

### JavaScript (Fetch)
```javascript
// Récupérer la hiérarchie
async function getSousActionHierarchy(code) {
  try {
    const response = await fetch(`/api/sous-actions/hierarchy?code=${code}`);
    const data = await response.json();
    
    if (data.success) {
      console.log('Hiérarchie:', data.data);
    } else {
      console.error('Erreur:', data.message);
    }
  } catch (error) {
    console.error('Erreur de connexion:', error);
  }
}

// Utilisation
getSousActionHierarchy('SA001');
```

### PHP (Guzzle)
```php
<?php
use GuzzleHttp\Client;

$client = new Client(['base_uri' => 'http://votre-domaine.com/api/']);

// Récupérer la hiérarchie
$response = $client->get('sous-actions/hierarchy', [
    'query' => ['code' => 'SA001']
]);

$data = json_decode($response->getBody(), true);
if ($data['success']) {
    echo "Hiérarchie récupérée avec succès";
    print_r($data['data']);
}
?>
```

## Test de l'API

Un fichier de test HTML est disponible : `test_api_sous_actions.html`

Pour tester l'API :
1. Ouvrez le fichier `test_api_sous_actions.html` dans un navigateur
2. Utilisez l'interface pour tester les différents endpoints
3. Vérifiez les réponses JSON

## Structure de la Hiérarchie

L'API retourne la hiérarchie complète suivante :
```
Pilier (owner_id)
└── Objectif Stratégique (owner_id)
    └── Objectif Spécifique (owner_id)
        └── Action (owner_id)
            └── Sous-Action (owner_id) ← Point de départ
```

Chaque niveau contient :
- ID et code
- Libellé et description
- Owner ID et nom du propriétaire
- Taux d'avancement (calculé en temps réel)

## Notes Techniques

- L'API utilise les relations Eloquent de Laravel
- Les taux d'avancement sont calculés en temps réel
- Aucune authentification requise (API publique)
- Format de date : ISO 8601
- Encodage : UTF-8
