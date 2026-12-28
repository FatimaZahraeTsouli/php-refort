<!-- À faire : Crée une page avec un champ prix en type="text". À l’envoi, accepte seulement un nombre entier entre 1000 et 50000. Sinon, affiche un message d’erreur. -->

<?php
if ($_SERVER['REQUEST_METHOD']=== 'POST'){
$prix = $_POST['prix'];
     if ($prix >50000 || $prix < 1000){
    echo "le montant n'est pas valide!!!";
}
else {
    echo $prix;
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="4.php" method="POST">
    <h2>Prix</h2>
    <input name= "prix" type="text">
    </form>
</body>
</html>