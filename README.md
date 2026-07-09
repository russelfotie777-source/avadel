# 🎓 Avadel — Certification de diplômes & attestations par Blockchain simulée + IA

**Avadel** est une PWA (Progressive Web App) complète permettant :

1. **Aux universités / instituts** de faire certifier les diplômes de leurs étudiants avec une preuve
   d'authenticité inviolable (hash cryptographique, QR code, page de vérification publique façon
   "block explorer"). **Avadel ne délivre jamais de diplôme** — cette prérogative reste au ministère
   et à l'établissement. Avadel n'ajoute que la couche de certification.
2. **Aux académies et instituts privés** de créer leurs propres modèles d'attestations et de générer
   des certificats personnalisés par un moteur d'intelligence artificielle (texte, mention, mise en
   forme), avec la même certification blockchain simulée et QR code de vérification.

> ⚠️ **Important — Nature de la "blockchain"** : pour des raisons pédagogiques, de coût et de
> simplicité de déploiement, Avadel **simule** le comportement d'une blockchain (hash, transaction,
> numéro de bloc, "minage", confirmation) tout en stockant l'intégralité des données dans une base
> MySQL locale. L'expérience utilisateur est strictement identique à une véritable intégration Web3.
> Le code est architecturé pour qu'un vrai raccordement (Polygon, Ethereum...) puisse être branché
> plus tard sans rien changer au reste de l'application — voir `includes/BlockchainSimulator.php`,
> méthode `anchorOnRealChain()`.

---

## ✨ Fonctionnalités

### Espace public
- Landing page complète (hero animé, présentation des deux offres, ticker de blocs, CTA)
- Page de vérification publique façon *block explorer* (`/public/verify.php?code=HASH`)
- PWA installable (manifest, service worker, mode hors-ligne)

### Espace étudiant (`matricule` + `nom`)
- Tableau de bord personnel
- Dépôt du PDF du diplôme officiel
- Demande de certification en un clic (simulation blockchain complète avec animation de minage)
- Téléchargement du diplôme certifié (PDF généré côté client, avec QR code réel)
- Consultation et téléchargement des attestations reçues
- Notifications, gestion du profil

### Espace administration (`admin / avadel2026`)
- Tableau de bord avec statistiques, graphiques (Chart.js) et état du réseau "blockchain"
- **Étudiants** : liste, ajout manuel, **import CSV en masse** (compatible format IUT et format libre)
- **Diplômes** : ajout, suivi du statut, certification manuelle (au nom de l'étudiant si besoin)
- **Attestations** :
  - Création de modèles personnalisés (couleurs, police, style, logo, signature)
  - Génération assistée par IA : bouton **"✨ Personnaliser avec l'IA"** qui rédige un paragraphe
    unique adapté au bénéficiaire, à la formation et au score, avec aperçu live du certificat
  - Certification blockchain + QR code + export PDF
- Journal d'activité complet + historique des vérifications publiques
- Paramètres (tarifs indicatifs, clé API IA externe optionnelle, mot de passe)

---

## 🧱 Stack technique

- **Backend** : PHP 8+ natif (PDO / MySQL), architecture MVC légère sans framework
- **Base de données** : MySQL / MariaDB (voir `sql/avadel.sql`)
- **Frontend** : Tailwind CSS **compilé et auto-hébergé** (aucun CDN), JavaScript vanilla
- **Toutes les ressources sont servies localement, sans aucune dépendance à Internet** :
  - `assets/css/tailwind.css` — build Tailwind compilé (voir `build/` pour le recompiler)
  - `assets/css/fonts.css` + `assets/fonts/` — polices Fraunces, Inter, IBM Plex Mono, Poppins auto-hébergées (`.woff2`)
  - `assets/vendor/` — QRCode.js, html2pdf.js (jsPDF + html2canvas), Chart.js, SweetAlert2, tous embarqués en local
- **PWA** : `manifest.json`, `sw.js` (service worker), `offline.html`, bannière d'installation personnalisée

> ⚠️ Cette architecture 100% auto-hébergée est volontaire : elle garantit que l'application
> s'affiche et fonctionne correctement même sur un poste sans accès Internet (salle de TP,
> réseau d'établissement filtré, soutenance hors-ligne...). Aucun CDN externe (Tailwind Play,
> Google Fonts, cdnjs...) n'est utilisé en production.

### Recompiler le CSS (si vous ajoutez de nouvelles classes Tailwind)

Le dossier `build/` contient la configuration nécessaire pour régénérer `assets/css/tailwind.css`
si vous modifiez les fichiers PHP et utilisez de nouvelles classes Tailwind :

```bash
cd build
npm install
npm run build:css
```

Cela nécessite Node.js — uniquement pour le développement, jamais en production.



---

## 🚀 Installation

### 1. Prérequis
- PHP **8.0+** avec les extensions : `pdo_mysql`, `mbstring`, `curl`, `gd`
- MySQL ou MariaDB
- Un serveur web (Apache recommandé — un `.htaccess` est fourni) ou le serveur intégré de PHP

### 2. Base de données
Importez le fichier `sql/avadel.sql` (il crée la base `diploma_certification`, toutes les tables,
un compte administrateur par défaut et quelques données de démonstration) :

```bash
mysql -u root -p < sql/avadel.sql
```

Ou via phpMyAdmin : *Importer* → sélectionner `sql/avadel.sql`.

### 3. Configuration
Ouvrez `config/database.php` et ajustez si besoin :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'diploma_certification');
define('DB_USER', 'root');
define('DB_PASS', '');
```

L'URL de base de l'application est **détectée automatiquement** (`config/config.php`), quel que
soit le sous-dossier d'installation — aucune configuration d'URL n'est nécessaire.

### 4. Droits d'écriture
Assurez-vous que le dossier `uploads/` (et ses sous-dossiers) est accessible en écriture par le
serveur web :

```bash
chmod -R 775 uploads/
```

### 5. Lancer le projet
- **Avec Apache/XAMPP/WAMP** : placez le dossier dans `htdocs/` (ou `www/`) et ouvrez
  `http://localhost/avadel/` (ou `http://localhost/avadel/public/index.php`).
- **Avec le serveur intégré PHP** (démo rapide) :
  ```bash
  php -S localhost:8000
  ```
  puis ouvrez `http://localhost:8000/public/index.php`.

### 6. Comptes de démonstration
| Rôle           | Identifiant                  | Mot de passe / Nom |
|----------------|-------------------------------|---------------------|
| Administrateur | `admin`                       | `avadel2026`         |
| Étudiant       | Matricule `23A001`             | Nom `KAMGUE`         |
| Étudiant       | Matricule `23C003`             | Nom `TCHINDA`        |

---

## 📁 Structure du projet

```
avadel/
├── admin/                  Espace administration (étudiants, diplômes, attestations, logs...)
├── api/                    Endpoints AJAX (JSON) : certification, IA, QR, PDF
├── assets/                 CSS, JS, images, icônes PWA
├── config/                 Configuration (URL, base de données)
├── includes/               Classes métier + partiels HTML réutilisables
│   ├── BlockchainSimulator.php   Simulation blockchain (hash, bloc, confirmation)
│   ├── AIPersonalizer.php        Moteur de génération de texte IA (local + hook API externe)
│   ├── CsvImporter.php           Import CSV des étudiants
│   ├── auth.php                  Authentification étudiant / admin
│   └── templates/                Partiels (head, sidebars, topbar, footer)
├── public/                 Pages publiques (landing, connexions, vérification)
├── student/                Espace étudiant
├── sql/avadel.sql          Schéma complet + données de démonstration
├── uploads/                Fichiers déposés (diplômes, QR codes, certificats, logos)
├── manifest.json / sw.js   PWA
└── index.php               Redirection vers la landing page
```

---

## 🔐 Sécurité

- Mots de passe administrateurs hashés (`password_hash` / bcrypt)
- Jetons CSRF sur tous les formulaires sensibles
- Exécution de scripts PHP désactivée dans `uploads/` (`.htaccess`)
- Requêtes préparées (PDO) partout — aucune concaténation SQL directe
- Vérification systématique de propriété (un étudiant ne peut agir que sur ses propres diplômes)

---

## 🧠 Sur la personnalisation IA

Le moteur `includes/AIPersonalizer.php` fonctionne **sans aucune clé API** par défaut : il compose
un texte unique à chaque génération à partir de banques de variantes linguistiques adaptées au score
et au profil du bénéficiaire (registre, éloges, formulations). Si vous souhaitez brancher un vrai
modèle de langage (Anthropic), renseignez une clé dans **Admin → Paramètres** : la méthode
`generateWithExternalAPI()` est prête à l'emploi.

---

## 💡 Pistes d'évolution

- Connexion à une vraie blockchain publique (Polygon/Ethereum) via `anchorOnRealChain()`
- Signature électronique qualifiée des diplômes (eIDAS)
- API publique de vérification (webhooks pour recruteurs)
- Application mobile native (le projet est déjà 100% PWA installable)
- Multi-langue (EN/FR)

---

## 📄 Licence & propriété

Avadel n'émet ni ne revendique aucun droit sur les diplômes affichés : ceux-ci restent la propriété
exclusive des établissements qui les délivrent. Le logo fourni (`assets/img/logo.jpg`) est utilisé
tel que remis pour ce projet.
