# 🚀 Guide de Publication sur GitHub

## Étapes pour publier l'API sur GitHub

### 1. Initialiser le Repository Git

```bash
# Dans le dossier du projet
git init

# Ajouter tous les fichiers
git add .

# Premier commit
git commit -m "Initial commit: API PHP Pure pour Sous-Actions Stratelia"

# Ajouter le remote GitHub (remplacez par votre URL)
git remote add origin https://github.com/votre-username/stratelia-api-php-pure.git

# Pousser vers GitHub
git branch -M main
git push -u origin main
```

### 2. Créer le Repository sur GitHub

1. Allez sur [GitHub.com](https://github.com)
2. Cliquez sur "New repository"
3. Nom : `stratelia-api-php-pure`
4. Description : `API PHP Pure pour récupérer les informations hiérarchiques des sous-actions Stratelia`
5. Public ou Privé (selon vos préférences)
6. Ne pas initialiser avec README (on en a déjà un)
7. Cliquez sur "Create repository"

### 3. Commandes Git Complètes

```bash
# Vérifier le statut
git status

# Ajouter les fichiers
git add .

# Commit avec message descriptif
git commit -m "feat: API PHP Pure complète avec hiérarchie des sous-actions

- Endpoint pour liste paginée des sous-actions
- Endpoint pour hiérarchie complète par code/ID
- Configuration de base de données sécurisée
- Interface de test HTML
- Documentation complète
- Support CORS
- Gestion d'erreurs robuste"

# Ajouter le remote (remplacez par votre URL)
git remote add origin https://github.com/votre-username/stratelia-api-php-pure.git

# Pousser vers GitHub
git push -u origin main
```

### 4. Configuration des Secrets (Optionnel)

Si vous voulez utiliser GitHub Actions pour le déploiement automatique :

1. Allez dans Settings > Secrets and variables > Actions
2. Ajoutez les secrets nécessaires :
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASSWORD`

### 5. Tags et Releases

```bash
# Créer un tag pour la version
git tag -a v1.0.0 -m "Version 1.0.0 - API PHP Pure initiale"

# Pousser le tag
git push origin v1.0.0
```

### 6. Configuration du Repository

#### Badges à ajouter dans le README (optionnel)

```markdown
![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue)
![License](https://img.shields.io/badge/License-MIT-green)
![API](https://img.shields.io/badge/API-REST-orange)
```

#### Topics/Tags GitHub
Ajoutez ces tags dans les paramètres du repository :
- `php`
- `api`
- `pdo`
- `mysql`
- `stratelia`
- `sous-actions`
- `hierarchy`
- `rest-api`
- `json`
- `cors`

### 7. Structure Finale du Repository

```
stratelia-api-php-pure/
├── api/
│   ├── index.php
│   ├── sous-actions.php
│   └── .htaccess
├── config/
│   ├── database.example.php
│   └── database.php (ignoré par git)
├── includes/
│   └── Database.php
├── test_api_php_pure.html
├── README.md
├── LICENSE
├── .gitignore
└── deploy_to_github.md
```

### 8. Vérifications Avant Publication

- [ ] Tous les fichiers sont ajoutés
- [ ] Le fichier `config/database.php` est dans `.gitignore`
- [ ] Le README est complet et informatif
- [ ] La licence est définie
- [ ] Les exemples de code fonctionnent
- [ ] L'interface de test est prête

### 9. Commandes de Vérification

```bash
# Vérifier les fichiers qui seront commités
git status

# Vérifier le contenu du commit
git diff --cached

# Vérifier l'historique
git log --oneline
```

### 10. Publication Finale

```bash
# Push final
git push origin main

# Vérifier que tout est bien uploadé
git remote -v
git branch -a
```

## 🎉 Félicitations !

Votre API PHP Pure est maintenant publiée sur GitHub ! 

### Prochaines Étapes

1. **Partagez le lien** : `https://github.com/votre-username/stratelia-api-php-pure`
2. **Documentez les issues** connues
3. **Créez des releases** pour les versions
4. **Ajoutez des exemples** d'utilisation
5. **Configurez GitHub Pages** si nécessaire

### Liens Utiles

- [Guide Git GitHub](https://docs.github.com/en/get-started/quickstart)
- [Markdown GitHub](https://guides.github.com/features/mastering-markdown/)
- [GitHub Actions](https://docs.github.com/en/actions)
