<?php
class WalletService {
    private $walletRepo;
    private $transactionRepo;

    public function __construct($walletRepo, $transactionRepo) {
        $this->walletRepo = $walletRepo;
        $this->transactionRepo = $transactionRepo;
    }

    public function createWallet($data) {
        if (empty($data['telephone']) || empty($data['nom']) || empty($data['prenom']) || empty($data['code'])) {
            throw new Exception("Champs obligatoires manquants.");
        }
        return $this->walletRepo->create($data['nom'], $data['prenom'], $data['telephone'], $data['code'], $data['solde'] ?? 0);
    }

    public function makeDeposit($tel, $montant) {
        $wallet = $this->walletRepo->findByTelephone($tel);
        if (!$wallet) throw new Exception("Le numéro n'existe pas.");
        if ($montant <= 0) throw new Exception("Le montant doit être positif.");

        $this->walletRepo->updateSolde($wallet['id'], $wallet['solde'] + $montant);
        return $this->transactionRepo->create($wallet['id'], "DEP-".uniqid(), $montant, 'depot');
    }

    public function makeWithdrawal($tel, $montant) {
        $wallet = $this->walletRepo->findByTelephone($tel);
        if (!$wallet) throw new Exception("Le numéro n'existe pas.");
        
        $frais = min($montant * 0.01, 5000); // 1% plafonné à 5000
        $total = $montant + $frais;

        if ($wallet['solde'] < $total) throw new Exception("Solde insuffisant.");

        $this->walletRepo->updateSolde($wallet['id'], $wallet['solde'] - $total);
        return $this->transactionRepo->create($wallet['id'], "RET-".uniqid(), $montant, 'retrait');
    }

    public function getAllTransactions() { return $this->transactionRepo->findAll(); }
}