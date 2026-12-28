<!-- À faire : Mets les prix 8000, 5000, 15000, 3000, 12000 dans un tableau. Avec une boucle, affiche leur total, puis combien de prix dépassent 7000. -->
<?php
$prix = [8000, 5000, 15000, 3000, 12000];
 $compteur = 0;
 $totale = 0;
foreach($prix as $price){
    $totale = $totale + $price;
    if ($price > 7000){
        $compteur ++;}
};
 echo "le totale est: ". $totale . " et le nombre de prix depassent 7000 est: " . $compteur;
 ?>