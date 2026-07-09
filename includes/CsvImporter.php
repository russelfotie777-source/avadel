<?php

class CsvImporter
{
    public function __construct(private PDO $db) {}

    public function import(string $filePath): array
    {
        $inserted = 0; $skipped = 0; $errors = [];
        if (!file_exists($filePath)) {
            return ['ok' => false, 'error' => 'Fichier introuvable.'];
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) return ['ok' => false, 'error' => 'Impossible de lire le fichier.'];

        $header = fgetcsv($handle);
        if (!$header) return ['ok' => false, 'error' => 'Fichier CSV vide.'];

        $header = array_map(function ($h) {
            $h = preg_replace('/^\xEF\xBB\xBF/', '', $h);
            return mb_strtoupper(trim($h));
        }, $header);

        $map = $this->detectFormat($header);
        if (!$map) {
            return ['ok' => false, 'error' => 'Format de colonnes CSV non reconnu.'];
        }

        $stmtCheck = $this->db->prepare("SELECT id FROM students WHERE matricule = ?");
        $stmtInsert = $this->db->prepare("INSERT INTO students (matricule, nom, prenom, email, telephone, created_at) VALUES (?,?,?,?,?,NOW())");

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 2 || trim(implode('', $row)) === '') continue;

            $matricule = trim($row[$map['matricule']] ?? '');
            if ($matricule === '') { $skipped++; continue; }

            if (isset($map['nom_complet'])) {
                [$nom, $prenom] = split_full_name($row[$map['nom_complet']] ?? '');
            } else {
                $nom = mb_strtoupper(trim($row[$map['nom']] ?? ''));
                $prenom = trim($row[$map['prenom']] ?? '');
            }

            if ($nom === '') { $skipped++; continue; }

            $email = isset($map['email']) ? trim($row[$map['email']] ?? '') : null;
            $tel = isset($map['telephone']) ? trim($row[$map['telephone']] ?? '') : null;

            $stmtCheck->execute([$matricule]);
            if ($stmtCheck->fetch()) { $skipped++; continue; }

            try {
                $stmtInsert->execute([$matricule, $nom, $prenom, $email ?: null, $tel ?: null]);
                $inserted++;
            } catch (Exception $e) {
                $errors[] = "Ligne matricule $matricule : " . $e->getMessage();
                $skipped++;
            }
        }
        fclose($handle);

        return [
            'ok' => true,
            'inserted' => $inserted,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    private function detectFormat(array $header): ?array
    {
        $find = function ($needles) use ($header) {
            foreach ($needles as $n) {
                $idx = array_search($n, $header);
                if ($idx !== false) return $idx;
            }
            return null;
        };

        $matricule = $find(['MATRICULE', 'MATRICULE ETUDIANT', 'MATRICULE_ETUDIANT']);
        if ($matricule === null) return null;

        $map = ['matricule' => $matricule];

        $nomComplet = $find(['NOMS ET PRENOMS', 'NOM ET PRENOM', 'NOM COMPLET', 'NOMS ET PRÉNOMS']);
        if ($nomComplet !== null) {
            $map['nom_complet'] = $nomComplet;
        } else {
            $nom = $find(['NOM']);
            $prenom = $find(['PRENOM', 'PRÉNOM', 'PRENOMS', 'PRÉNOMS']);
            if ($nom === null) return null;
            $map['nom'] = $nom;
            $map['prenom'] = $prenom ?? $nom;
        }

        $email = $find(['EMAIL', 'MAIL', 'E-MAIL']);
        if ($email !== null) $map['email'] = $email;

        $tel = $find(['TELEPHONE', 'TÉLÉPHONE', 'TEL', 'PHONE']);
        if ($tel !== null) $map['telephone'] = $tel;

        return $map;
    }
}
