<?php
require_once 'function.php';
$Parfums = [
    "Vanille"   => 4,
    "Chocolat"  => 5,
    "Fraise"    => 6,
    "Pistache"  => 7,
    "Menthe"    => 8
];
$cornets = [
    "Pot"           => 1,
    "cornet simple" => 2,
    "cornet double" => 3
];
$supplements = [
    "Chantilly"           => 1,
    "Pépites de chocolat" => 2,
    "Noix de coco râpée"  => 3,
    "Vermicelles colorés" => 4
];

$ingredients = [];
$total = 0;

if (isset($_GET['parfum'])) {
    foreach ($_GET['parfum'] as $parfum) {
        $ingredients[] = $parfum;
        $total += $Parfums[$parfum];
    }
}
if (isset($_GET['cornet'])) {
    $ingredients[] = $_GET['cornet'];
    $total += $cornets[$_GET['cornet']];
}
if (isset($_GET['supplement'])) {
    foreach ($_GET['supplement'] as $supplement) {
        $ingredients[] = $supplement;
        $total += $supplements[$supplement];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Glace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Composer votre glace</h1>

    <div class="wrapper">

        <!-- ── Formulaire ── -->
        <form class="card form-card" action="index.php" method="GET">

            <h2 class="parfum">Choisissez vos parfums</h2>
            <div class="choice-group">
                <?php foreach ($Parfums as $parfum => $prix): ?>
                    <label class="choice-label">
                        <?= checkbox('parfum', $parfum, $_GET) ?>
                        <?= htmlspecialchars($parfum) ?>
                        <span class="price-badge"><?= $prix ?>€</span>
                    </label>
                <?php endforeach; ?>
            </div>

            <h2 class="cornet">Choisissez votre cornet</h2>
            <div class="choice-group">
                <?php foreach ($cornets as $cornet => $prix): ?>
                    <label class="choice-label">
                        <?= radio('cornet', $cornet, $_GET) ?>
                        <?= htmlspecialchars($cornet) ?>
                        <span class="price-badge"><?= $prix ?>€</span>
                    </label>
                <?php endforeach; ?>
            </div>

            <h2 class="supplement">Choisissez vos suppléments</h2>
            <div class="choice-group">
                <?php foreach ($supplements as $supplement => $prix): ?>
                    <label class="choice-label">
                        <?= checkbox('supplement', $supplement, $_GET) ?>
                        <?= htmlspecialchars($supplement) ?>
                        <span class="price-badge"><?= $prix ?>€</span>
                    </label>
                <?php endforeach; ?>
            </div>

            <button class="btn-submit" type="submit">Composer ma glace 🍦</button>
        </form>

        <!-- ── Récapitulatif ── -->
        <div class="card recap-card">
            <h2>Votre glace</h2>
            <ul class="ingredients-list">
                <?php foreach ($ingredients as $ingredient): ?>
                    <li><?= htmlspecialchars($ingredient) ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="total-price">Total : <?= $total ?>€</div>
        </div>

    </div>

</body>
</html>
