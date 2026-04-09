# 📚 Médiathèque ECKA — Système de Gestion E-Library

> Plateforme intégrée de gestion de médiathèque avec module E-Library sécurisé, développée en PHP natif (MVC).

---

## 🌐 Vue d'Ensemble

Le système **Médiathèque ECKA** est une application web complète permettant à une médiathèque physique de gérer ses membres, ses machines, ses agents et sa bibliothèque numérique à distance. Il combine un système de gestion administrative robuste avec un portail de lecture en ligne sécurisé.

---

## ✨ Fonctionnalités Principales

### 🔐 1. Portail d'Accès Unifié
- **Connexion unique** pour tous les rôles : SuperAdmin, Responsable, Agent, Membre/Lecteur.
- Le système **détecte automatiquement le rôle** et redirige vers le bon tableau de bord.
- **Identifiant** : ID Universel du membre.
- **Mot de passe initial** : Numéro de téléphone.
- **Restriction d'accès** : La E-Library est réservée aux Étudiants, Chercheurs et Scientifiques. Les artistes et abonnés standard (5 USD – Ordinateur & Internet) conservent uniquement l'accès physique sur site.

### 📖 2. Visionneuse PDF Sécurisée (E-Library)
- Lecture de livres numériques en **mode lecture seule** (aucun téléchargement possible).
- Rendu **haute définition** avec support du **zoom**.
- Navigation page par page avec contrôles intégrés.
- Système de **prêt numérique** : durée limitée, suivi des emprunts par membre.
- **Filigrane dynamique** (watermark) injecté à la volée sur chaque page lue.

### 📋 3. Gestion des Livres (CRUD Complet)
- Ajout, modification et suppression de livres.
- Upload de **couvertures** (image) et de **fichiers PDF**.
- Catégorisation, recherche et filtrage avancé.
- Impression de la liste des livres.
- Gestion des **prêts** avec reçus imprimables.

### 👤 4. Gestion des Membres
- Inscription, modification et résiliation de membres.
- Génération de **cartes de membre** imprimables avec QR Code.
- Profil self-service : chaque membre peut mettre à jour sa photo et ses infos de contact.
- Suivi des abonnements et des catégories (Étudiant, Chercheur, Artiste…).

### 💻 5. Gestion des Machines & Agents
- Inventaire complet des postes informatiques (machines).
- Attribution des machines aux agents.
- Génération de **QR Codes individuels** par machine.
- Suivi des sessions d'utilisation par machine.

### 📡 6. Présence en Temps Réel (Qui est en ligne ?)
- Tableau de bord affichant les **membres actuellement connectés**.
- Indicateur **LIVE** avec horodatage de dernière activité.
- Statistiques d'usage en direct (livres consultés, machines utilisées).

### 🛡️ 7. Journal d'Audit (Traçabilité Totale)
- Enregistrement de toutes les actions critiques : ajouts, suppressions, modifications.
- Chaque entrée contient : **auteur, action, date/heure, adresse IP**.
- Accessible uniquement au SuperAdmin.

### 📊 8. Rapports & Statistiques
- Rapports d'utilisation par période.
- Export et impression des rapports.
- Vue consolidée des activités de la médiathèque.

---

## 🏗️ Architecture Technique

```
mediateque-elibrary/
│
├── app/
│   ├── Controllers/          # Logique métier (MVC)
│   │   ├── AdminController.php
│   │   ├── BookController.php
│   │   ├── LoginController.php
│   │   ├── MemberController.php
│   │   ├── AgentController.php
│   │   ├── MachineController.php
│   │   └── ScanController.php
│   │
│   ├── Models/               # Accès base de données
│   │   ├── Book.php
│   │   ├── Member.php
│   │   ├── User.php
│   │   └── Session.php
│   │
│   ├── Views/                # Interfaces HTML/PHP
│   │   ├── dashboard.php
│   │   ├── library.php           # E-Library principale
│   │   ├── read_book.php         # Visionneuse PDF
│   │   ├── reader_dashboard.php  # Espace lecteur
│   │   ├── member_profile.php    # Profil self-service
│   │   ├── admin_audit.php       # Journal d'audit
│   │   ├── reports.php
│   │   └── ...
│   │
│   └── Core/
│       ├── Auth.php          # Authentification & sessions
│       └── Audit.php         # Journalisation des actions
│
├── database/
│   ├── schema.sql            # Structure complète de la BDD
│   └── migration1.sql        # Migrations évolutives
│
├── uploads/
│   ├── books/                # Fichiers PDF des livres
│   └── ...                   # Couvertures, photos membres
│
├── assets/                   # CSS, JS, images statiques
├── vendor/                   # Dépendances (Composer)
├── index.php                 # Point d'entrée unique (router)
└── .htaccess                 # Réécriture d'URL
```

### Stack Technologique
| Composant | Technologie |
|---|---|
| Backend | PHP 8+ (MVC natif, sans framework) |
| Base de données | MySQL / MariaDB |
| Frontend | HTML5, CSS3, JavaScript vanilla |
| PDF Viewer | PDF.js (Mozilla) |
| QR Code | Intégré côté serveur |
| Serveur | Apache (XAMPP compatible) |

---

## 🔑 Rôles & Permissions

| Rôle | Dashboard | Livres | Membres | Machines | Audit | E-Library |
|---|---|---|---|---|---|---|
| **SuperAdmin** | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Responsable** | ✅ | ✅ | ✅ | ✅ | 👁️ | ✅ |
| **Agent** | Partiel | ➕ Scan | Scan | Scan | ❌ | ❌ |
| **Membre (Lecteur)** | ❌ | Lecture seule | Son profil | ❌ | ❌ | ✅* |

> *Uniquement pour les membres de catégorie Étudiant, Chercheur ou Scientifique.

---

## 🚀 Installation

### Prérequis
- PHP 8.0 ou supérieur
- MySQL 5.7+ / MariaDB 10+
- Apache avec `mod_rewrite` activé
- Composer

### Étapes

```bash
# 1. Cloner le dépôt
git clone https://github.com/johnmoka111/mediateque-elibrary.git
cd mediateque-elibrary

# 2. Installer les dépendances PHP
composer install

# 3. Créer la base de données
# Importer database/schema.sql dans votre serveur MySQL
mysql -u root -p votre_base < database/schema.sql
mysql -u root -p votre_base < database/migration1.sql

# 4. Configurer la connexion BDD
# Éditer le fichier de configuration (app/Core/ ou config/)
# Renseigner : DB_HOST, DB_NAME, DB_USER, DB_PASS

# 5. Configurer Apache
# Pointer le VirtualHost vers le dossier du projet
# S'assurer que mod_rewrite est activé

# 6. Permissions
chmod -R 755 uploads/
```

### Configuration XAMPP (développement local)
1. Copier le dossier dans `C:\xampp\htdocs\`
2. Importer le fichier SQL via **phpMyAdmin**
3. Accéder via `http://localhost/mediateque-elibrary/`

---

## 📐 Avantages Stratégiques

1. **🏪 Vente Séparée (B2B)** — Le module E-Library est isolé et peut être revendu à d'autres médiathèques.
2. **🔒 Protection des auteurs** — Mode lecture seule + filigrane : aucun téléchargement non autorisé.
3. **📜 Audit & Conformité** — Traçabilité complète de toutes les actions sensibles.
4. **📈 Scalabilité** — Supporte des milliers de lecteurs distants sans impact sur l'infrastructure physique.
5. **🧩 Modularité** — Architecture permettant d'ajouter ou retirer des modules sans casser l'existant.

---

## 📄 Licence

Ce projet est propriétaire. Tous droits réservés © ECKA Médiathèque.

---

*Développé par **johnmoka111** — Système propulsé par Antigravity AI.*
