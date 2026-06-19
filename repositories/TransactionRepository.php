<?php
class TransactionRepository {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function create($walletId, $code, $montant, $type) {
        $sql = "INSERT INTO transactions (wallet_id, code, montant, type) VALUES (?, ?, ?, ?)";
        return $this->db->prepare($sql)->execute([$walletId, $code, $montant, $type]);
    }

    public function findAll() {
        return $this->db->query("SELECT t.*, w.nom, w.prenom FROM transactions t JOIN wallets w ON t.wallet_id = w.id ORDER BY t.date_heure DESC")->fetchAll();
    }
}