<!-- À faire : Crée une page avec un champ nom et un bouton. Quand on envoie Sara en POST, la même page affiche « Bonjour Sara ». -->
<?php

if ( $_SERVER['REQUEST_METHOD'] == 'POST'){
$nom = $_POST['nom'];
    echo "Bonjour ".$nom;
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
    <form action="3.php" method = "POST">
    <h2>nom</h2>
    <input name="nom" type="text">
    <button type="submit" id="entrer" >entrer</button>
    </form>
</body>
</html>