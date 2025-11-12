<?php
// -------------------------
// Caisse enregistreuse simple
// -------------------------


$denominations = [500, 200, 100, 50, 20, 10, 5, 2, 1, 0.5, 0.2, 0.1, 0.05, 0.02, 0.01];


$montant_total = 33.40;
$montant_donne = 50.00;


$reste = $montant_donne - $montant_total;

echo "Montant total : " . number_format($montant_total, 2, ',', ' ') . " €\n";
echo "Montant donné : " . number_format($montant_donne, 2, ',', ' ') . " €\n";
echo "À rendre : " . number_format($reste, 2, ',', ' ') . " €\n\n";

$reste_centimes = round($reste * 100);

$rendu = [];

foreach ($denominations as $valeur) {
    $val_centimes = round($valeur * 100);
    $nb = intdiv($reste_centimes, $val_centimes);
    if ($nb > 0) {
        $rendu[number_format($valeur, 2, ',', '')] = $nb;
        $reste_centimes -= $nb * $val_centimes;
    }
}

echo "Rückgeld:\n";
foreach ($rendu as $valeur => $quantite) {
    echo " - $quantite × $valeur €\n";
}
?>
