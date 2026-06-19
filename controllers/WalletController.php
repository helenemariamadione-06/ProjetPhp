<?php
class WalletController {
    private $service;
    public function __construct($service) { $this->service = $service; }

    public function handleRequest() {
        $action = $_GET['action'] ?? 'index';
        $msg = $err = "";
        try {
            if ($action == 'create') { $this->service->createWallet($_POST); $msg = "Wallet créé !"; }
            elseif ($action == 'deposit') { $this->service->makeDeposit($_POST['telephone'], $_POST['montant']); $msg = "Dépôt réussi !"; }
            elseif ($action == 'withdraw') { $this->service->makeWithdrawal($_POST['telephone'], $_POST['montant']); $msg = "Retrait réussi !"; }
        } catch (Exception $e) { $err = $e->getMessage(); }
        $transactions = $this->service->getAllTransactions();
        require_once 'views/layout.php';
    }
}