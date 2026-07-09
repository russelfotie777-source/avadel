<?php

class BlockchainSimulator
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function computeHash(array $payload): string
    {
        $data = json_encode($payload, JSON_UNESCAPED_UNICODE) . CHAIN_SECRET_SALT . microtime();
        return hash('sha256', $data);
    }

    public function fakeTxHash(): string
    {
        return '0x' . bin2hex(random_bytes(32));
    }

    public function nextBlockNumber(): int
    {
        $stmt = $this->db->query("SELECT MAX(block_number) as maxb FROM certifications");
        $row = $stmt->fetch();
        $base = 18450000 + (int)($row['maxb'] ?? 0);
        return $base + rand(1, 3);
    }

    public function submit(int $diplomaId, array $diplomaPayload, ?string $pdfPath = null): array
    {
        $hash = $this->computeHash($diplomaPayload + ['diploma_id' => $diplomaId]);
        $txHash = $this->fakeTxHash();
        $qrFilename = 'qr_' . $hash . '.png';

        $stmt = $this->db->prepare("INSERT INTO certifications
            (diploma_id, hash, qr_code_path, pdf_path, blockchain_tx_hash, block_number, gas_used, smart_contract_address, network_chain, blockchain_status, certified_at, created_at)
            VALUES (?,?,?,?,?,NULL,?,?,?, 'pending', NULL, NOW())");
        $stmt->execute([
            $diplomaId,
            $hash,
            'uploads/qr_codes/' . $qrFilename,
            $pdfPath,
            $txHash,
            21000 + rand(0, 4000),
            APP_SMART_CONTRACT,
            APP_NETWORK,
        ]);

        return [
            'certification_id' => (int)$this->db->lastInsertId(),
            'hash' => $hash,
            'tx_hash' => $txHash,
            'qr_filename' => $qrFilename,
        ];
    }

    public function confirm(int $certificationId): bool
    {
        $blockNumber = $this->nextBlockNumber();
        $stmt = $this->db->prepare("UPDATE certifications
            SET blockchain_status = 'confirmed', block_number = ?, certified_at = NOW()
            WHERE id = ?");
        return $stmt->execute([$blockNumber, $certificationId]);
    }

    public function markFailed(int $certificationId): bool
    {
        $stmt = $this->db->prepare("UPDATE certifications SET blockchain_status='failed' WHERE id=?");
        return $stmt->execute([$certificationId]);
    }

    public function verify(string $hash): ?array
    {
        $stmt = $this->db->prepare("
            SELECT c.*, d.*, s.nom, s.prenom, s.matricule, s.photo
            FROM certifications c
            JOIN diplomas d ON d.id = c.diploma_id
            JOIN students s ON s.id = d.student_id
            WHERE c.hash = ?
            LIMIT 1
        ");
        $stmt->execute([$hash]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function logVerification(int $certificationId, string $result): void
    {
        $stmt = $this->db->prepare("INSERT INTO verifications (certification_id, verifier_ip, verifier_user_agent, result, verified_at) VALUES (?,?,?,?,NOW())");
        $stmt->execute([
            $certificationId,
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250),
            $result,
        ]);
    }

    public function networkStats(): array
    {
        $total = (int)$this->db->query("SELECT COUNT(*) c FROM certifications WHERE blockchain_status='confirmed'")->fetch()['c'];
        $pending = (int)$this->db->query("SELECT COUNT(*) c FROM certifications WHERE blockchain_status='pending'")->fetch()['c'];
        $lastBlock = $this->db->query("SELECT MAX(block_number) b FROM certifications")->fetch()['b'];
        return [
            'total_confirmed' => $total,
            'total_pending'   => $pending,
            'last_block'      => $lastBlock ?: 18450000,
            'network'         => APP_NETWORK,
            'contract'        => APP_SMART_CONTRACT,
            'avg_block_time'  => rand(2, 4) . '.' . rand(1,9) . 's',
        ];
    }

    public function submitAttestation(int $attestationId, array $payload): array
    {
        $hash = $this->computeHash($payload + ['attestation_id' => $attestationId]);
        $txHash = $this->fakeTxHash();
        $qrFilename = 'qr_att_' . $hash . '.png';

        $stmt = $this->db->prepare("UPDATE attestations SET hash=?, qr_code_path=?, blockchain_tx_hash=?, blockchain_status='pending' WHERE id=?");
        $stmt->execute([$hash, 'uploads/qr_codes/' . $qrFilename, $txHash, $attestationId]);

        return ['hash' => $hash, 'tx_hash' => $txHash, 'qr_filename' => $qrFilename];
    }

    public function confirmAttestation(int $attestationId): bool
    {
        $blockNumber = $this->nextAttestationBlockNumber();
        $stmt = $this->db->prepare("UPDATE attestations SET blockchain_status='confirmed', block_number=? WHERE id=?");
        return $stmt->execute([$blockNumber, $attestationId]);
    }

    private function nextAttestationBlockNumber(): int
    {
        $row = $this->db->query("SELECT MAX(block_number) as maxb FROM attestations")->fetch();
        $base = 18460000 + (int)($row['maxb'] ?? 0);
        return $base + rand(1, 3);
    }

    public function anchorOnRealChain(string $hash): array
    {

        return ['enabled' => false];
    }
}
