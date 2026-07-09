# 💰 Modèle économique — éléments de réflexion pour le pitch

Cette note n'est **pas** un business plan validé, mais un point de départ factuel pour construire
l'argumentaire économique du projet lors de sa présentation.

## Sources de revenus envisageables

| Offre | Cible | Mécanique tarifaire |
|---|---|---|
| **Certification de diplôme** | Étudiants (souvent via l'établissement) | Prix unitaire par diplôme certifié, ou forfait annuel par établissement |
| **Génération d'attestations** | Académies / instituts privés | Abonnement mensuel (nombre d'attestations inclus) + prix unitaire au-delà |
| **Marque blanche** | Grandes écoles, ministères | Licence annuelle avec logo et sous-domaine dédiés |
| **API de vérification** | Recruteurs, plateformes RH | Accès API payant pour vérifier des lots de certificats |
| **Modèles premium d'attestations** | Académies | Modèles graphiques avancés vendus à l'unité |

## Paramètres déjà présents dans l'application

Le fichier `sql/avadel.sql` initialise une table `settings` avec des valeurs indicatives
modifiables depuis **Admin → Paramètres** :
- `prix_certification_diplome` (2 500 FCFA par défaut)
- `prix_attestation` (1 500 FCFA par défaut)
- `devise` (FCFA par défaut)

## Exemple de projection simplifiée

Ces chiffres sont purement illustratifs et doivent être ajustés avec de vraies données de marché
avant toute utilisation en soutenance ou en présentation à des investisseurs :

- 50 établissements partenaires × 500 diplômes/an × 2 500 FCFA ≈ **62,5 M FCFA/an** (diplômes seuls)
- 200 académies privées × 30 attestations/mois × 1 500 FCFA × 12 mois ≈ **108 M FCFA/an**

⚠️ Il s'agit d'hypothèses de volume, pas de prévisions garanties. Toute communication chiffrée
publique (objectif de revenu, taille de marché, etc.) devrait être étayée par une étude de marché
réelle avant d'être présentée comme un engagement.
