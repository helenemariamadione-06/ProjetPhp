<?php
require_once 'config/database.php';
require_once 'repositories/WalletRepository.php';
require_once 'repositories/TransactionRepository.php';
require_once 'services/WalletService.php';
require_once 'controllers/WalletController.php';

$walletService = new WalletService(new WalletRepository($pdo), new TransactionRepository($pdo));
$controller = new WalletController($walletService);
$controller->handleRequest();