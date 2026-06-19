<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Wallet Wamp</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
    <div class="row">
        <div class="col-md-6 border p-3">
            <h4>Créer une Wallet (Feat 1)</h4>
            <form action="index.php?action=create" method="POST">
                <input name="nom" placeholder="Nom" class="form-control mb-2" required>
                <input name="prenom" placeholder="Prénom" class="form-control mb-2" required>
                <input name="telephone" placeholder="Téléphone" class="form-control mb-2" required>
                <input name="code" placeholder="Code unique" class="form-control mb-2" required>
                <input type="number" name="solde" placeholder="Solde initial" class="form-control mb-2" min="0">
                <button class="btn btn-primary w-100">Enregistrer</button>
            </form>
        </div>
        <div class="col-md-6 border p-3">
            <h4>Dépôt / Retrait (Feat 2 & 3)</h4>
            <form method="POST">
                <input name="telephone" placeholder="Téléphone" class="form-control mb-2" required>
                <input type="number" name="montant" placeholder="Montant" class="form-control mb-2" required>
                <div class="d-flex gap-2">
                    <button formaction="index.php?action=deposit" class="btn btn-success flex-grow-1">Dépôt</button>
                    <button formaction="index.php?action=withdraw" class="btn btn-warning flex-grow-1">Retrait</button>
                </div>
            </form>
        </div>
    </div>
    <h4 class="mt-4">Transactions (Feat 4)</h4>
    <table class="table table-striped">
        <thead><tr><th>Code</th><th>Titulaire</th><th>Montant</th><th>Type</th><th>Date</th></tr></thead>
        <tbody>
            <?php foreach($transactions as $t): ?>
                <tr><td><?= $t['code'] ?></td><td><?= $t['nom']." ".$t['prenom'] ?></td><td><?= $t['montant'] ?> CFA</td>
                <td><span class="badge <?= $t['type']=='depot'?'bg-success':'bg-danger'?>"><?= $t['type'] ?></span></td>
                <td><?= $t['date_heure'] ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

