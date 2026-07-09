<?php

class AIPersonalizer
{
    private array $eloges = [
        'excellent' => ['remarquable', 'exceptionnel', 'brillant', 'exemplaire', 'hors du commun'],
        'bien'      => ['solide', 'sérieux', 'appliqué', 'convaincant', 'rigoureux'],
        'moyen'     => ['satisfaisant', 'régulier', 'consciencieux', 'méritoire'],
    ];

    private array $ouvertures = [
        "Il est certifié par la présente que",
        "Nous attestons solennellement que",
        "La présente attestation confirme que",
        "Il est reconnu et affirmé par ce document que",
    ];

    private array $cloturesParScore = [
        'excellent' => [
            "témoignant d'une maîtrise remarquable du domaine concerné et d'un engagement constant tout au long de la formation.",
            "démontrant des aptitudes exceptionnelles ainsi qu'une capacité d'analyse et de mise en pratique de tout premier ordre.",
            "confirmant un niveau d'excellence qui l'honore et augure des perspectives professionnelles particulièrement prometteuses.",
        ],
        'bien' => [
            "démontrant une bonne maîtrise des compétences visées et une réelle capacité d'application pratique.",
            "attestant d'un travail sérieux et d'une progression continue tout au long du parcours de formation.",
            "confirmant l'acquisition solide des compétences fondamentales requises dans ce domaine.",
        ],
        'moyen' => [
            "attestant de l'acquisition des compétences essentielles requises pour ce parcours.",
            "confirmant un niveau satisfaisant de compréhension et d'application des notions enseignées.",
            "témoignant d'un investissement réel dans l'acquisition des compétences visées.",
        ],
    ];

    public function __construct(private ?PDO $db = null) {}

    private function niveauFromScore(?float $score): string
    {
        if ($score === null) return 'bien';
        if ($score >= 16) return 'excellent';
        if ($score >= 12) return 'bien';
        return 'moyen';
    }

    public function generateDescription(array $ctx): string
    {

        $niveau = $this->niveauFromScore($ctx['score'] ?? null);
        $ouverture = $this->ouvertures[array_rand($this->ouvertures)];
        $eloge = $this->eloges[$niveau][array_rand($this->eloges[$niveau])];
        $cloture = $this->cloturesParScore[$niveau][array_rand($this->cloturesParScore[$niveau])];

        $genre = $this->guessGenre($ctx['prenom'] ?? '');
        $determinant = $genre === 'f' ? 'la candidate' : 'le candidat';

        $competencesTxt = '';
        if (!empty($ctx['competences'])) {
            $liste = is_array($ctx['competences']) ? $ctx['competences'] : array_map('trim', explode(',', $ctx['competences']));
            $liste = array_filter($liste);
            if (count($liste) > 0) {
                $last = array_pop($liste);
                $competencesTxt = count($liste) > 0
                    ? ' notamment en ' . implode(', ', $liste) . ' et ' . $last
                    : ' notamment en ' . $last;
            }
        }

        $nomComplet = trim(($ctx['prenom'] ?? '') . ' ' . ($ctx['nom'] ?? ''));
        $institution = $ctx['institution'] ?? 'l\'organisme certificateur';
        $intitule = $ctx['intitule'] ?? 'la formation suivie';

        $texte = sprintf(
            "%s %s, %s, a suivi avec un niveau %s %s dispensé par %s%s, %s",
            $ouverture,
            $nomComplet,
            $determinant,
            $eloge,
            $intitule,
            $institution,
            $competencesTxt,
            $cloture
        );

        return $this->cleanupSentence($texte);
    }

    public function suggestMention(?float $score): string
    {
        if ($score === null) return 'Participation validée';
        if ($score >= 17) return 'Excellent';
        if ($score >= 15) return 'Très Bien';
        if ($score >= 13) return 'Bien';
        if ($score >= 11) return 'Assez Bien';
        return 'Passable';
    }

    public function suggestPalette(string $style = 'prestige'): array
    {
        $palettes = [
            'prestige' => ['primary' => '#0A1F44', 'secondary' => '#C9A227', 'accent' => '#F5E7C4'],
            'moderne'  => ['primary' => '#0F172A', 'secondary' => '#06B6D4', 'accent' => '#E0F2FE'],
            'academique' => ['primary' => '#0A1F44', 'secondary' => '#7C1D2C', 'accent' => '#F1E4C3'],
            'elegant'  => ['primary' => '#1B1B3A', 'secondary' => '#D4AF37', 'accent' => '#FAF3E0'],
        ];
        return $palettes[$style] ?? $palettes['prestige'];
    }

    private function guessGenre(string $prenom): string
    {
        $prenom = mb_strtolower(trim(explode(' ', $prenom)[0] ?? ''));
        $terminaisonsF = ['a','e','ine','elle','ette','ie','ia','ya','iah'];
        foreach ($terminaisonsF as $t) {
            if (mb_substr($prenom, -mb_strlen($t)) === $t) return 'f';
        }
        return 'm';
    }

    private function cleanupSentence(string $s): string
    {
        $s = preg_replace('/\s+/', ' ', $s);
        $s = trim($s);
        return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);
    }

    public function generateWithExternalAPI(array $ctx, string $apiKey): ?string
    {
        $prompt = "Rédige, en français, un paragraphe officiel et élégant (3 phrases maximum) "
            . "pour une attestation de réussite, sans guillemets ni markdown, pour : "
            . json_encode($ctx, JSON_UNESCAPED_UNICODE);

        $payload = json_encode([
            'model' => 'claude-sonnet-4-6',
            'max_tokens' => 300,
            'messages' => [['role' => 'user', 'content' => $prompt]],
        ]);

        $ch = curl_init('https://api.anthropic.com/v1/messages');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-api-key: ' . $apiKey,
                'anthropic-version: 2023-06-01',
            ],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 20,
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        if (!$res) return null;
        $data = json_decode($res, true);
        return $data['content'][0]['text'] ?? null;
    }
}
