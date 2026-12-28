<!-- À faire : Écris la fonction formatPrix($centimes) : elle reçoit un prix en centimes et retourne ce prix en MAD. Affiche formatPrix(8000). -->
 <?php
 function formatPrix($centimes){
    $mad = $centimes / 100 ;
    echo $mad. " mad"; 
 }
 formatPrix(8000);
 ?>