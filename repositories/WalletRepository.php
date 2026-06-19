<?php
class WalletRepository {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function create($nom, $prenom, $tel, $code, $solde) {
        $sql = "INSERT INTO wallets (nom, prenom, telephone, code, solde) VALUES (?, ?, ?, ?, ?)";
        return $this->db->prepare($sql)->execute([$nom, $prenom, $tel, $code, $solde]);
    }

    public function findByTelephone($tel) {
        $stmt = $this->db->prepare("SELECT * FROM wallets WHERE telephone = ?");
        $stmt->execute([$tel]);
        return $stmt->fetch();
    }

    public function updateSolde($id, $nouveauSolde) {
        return $this->db->prepare("UPDATE wallets SET solde = ? WHERE id = ?")->execute([$nouveauSolde, $id]);
    }
}