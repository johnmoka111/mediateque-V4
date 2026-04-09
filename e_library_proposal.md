### D. Profil Membre Personnalisé
*   **Autonomie** : Chaque membre dispose d'un espace profil où il peut mettre à jour ses informations de contact et sa photo.
*   **Supervision** : Toutes les modifications sont visibles en temps réel par le SuperAdmin et le Responsable pour éviter tout abus.

### E. Suivi de Présence Numérique (Qui est en ligne ?)
*   **Visibilité Partagée** : Le SuperAdmin et le Responsable Médiathèque voient tous deux en temps réel qui est connecté.
*   **Indicateur "Live"** : Une section dédiée affichant les membres actuellement connectés à la plateforme numérique.
*   **Statistiques d'Usage** : Permet de voir quels livres sont les plus consultés en direct.

### F. Journal d'Audit (Traçabilité Totale)
*   **Transparence** : Implémentation d'un module "Audit" dans l'interface Admin.
*   **Contenu** : Enregistrement de chaque action critique (ajouts de livres, suppressions, modifications de membres, accès aux fichiers sensibles) avec auteur, date et adresse IP.

### A. Portail de Connexion Unifié & Filtrage d'Accès
*   **Interface Unique** : Une seule porte d'entrée pour tous. Le système détecte automatiquement le rôle.
*   **Critères d'Éligibilité** : L'accès à la Médiathèque Numérique est **strictement réservé** aux catégories suivantes :
    *   **Étudiants**, **Chercheurs**, **Scientifiques**.
*   **Restrictions** : Les **Artistes** et les abonnés au tarif standard (**5 USD - Ordinateur & Internet**) n'ont pas accès à la plateforme de lecture à distance. Ils conservent leur accès physique prioritaire sur site.
*   **Identifiant Lecteur** : `ID Universel`.
*   **Mot de passe initial** : Numéro de téléphone.

### G. Architecture Modulaire (Prêt pour la Vente)
*   **Isolation Logicielle** : Le code de la E-Library sera regroupé dans un dossier dédié (`app/Modules/ELibrary`). Cela permet de maintenir, de mettre à jour ou de **vendre ce module séparément** à d'autres clients.
*   **Base de Données Partagée** : Bien que le code soit séparé, il utilise la même base de données pour une synchronisation parfaite en temps réel.

## 3. Avantages Stratégiques
1.  **Vente Séparée (Monétisation B2B)** : Vous pouvez revendre ce module précis à d'autres médiathèques.
2.  **Protection des auteurs** : Le mode "Lecture seule" sans téléchargement protège vos ressources.
3.  **Audit & Sécurité** : Une traçabilité complète pour le SuperAdmin.
4.  **Scalabilité** : Supporte des milliers d'abonnés distants sans impact sur le matériel physique.

## 4. Prochaines Étapes Suggérées (Planning)
1.  **Migration DB Evolutive** : Ajout de `password` et `last_activity` (membres) + table `audit_logs`.
2.  **Création de l'Espace Modulaire** : Préparation du dossier `ELibrary`.
3.  **Portail Unique & Audit** : Fusion du login et activation du journal d'audit.

> [!IMPORTANT]
> **Modularité** : Cette organisation garantit qu'aucun bug dans la gestion des lecteurs n'affectera la gestion des machines physiques, et vice versa. C'est le standard professionnel pour les logiciels évolutifs.

---
*Document mis à jour par Antigravity pour ECKA Médiathèque.*
