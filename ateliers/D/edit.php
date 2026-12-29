<!-- Lis l’id dans $_GET et vérifie que c’est un nombre entier.
Récupère ce vélo avec une requête préparée et fetch().
Remplis les 3 champs avec ses valeurs. N’écris pas d’attribut action dans le formulaire : l’id reste ainsi dans l’adresse à l’envoi.
Si aucun vélo n’a cet id, affiche « Vélo introuvable » à la place du formulaire. -->
<!-- À l’envoi, modifie le vélo avec UPDATE velos SET … WHERE id = :id. -->
<!-- Redirige vers liste.php. -->

<?php
$dsn = 'mysql:host=127.0.0.1;port=3306;dbname=velo_nador;charset=utf8mb4';
$user = 'root';
$password = 'MySqL2026MySqL';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    ];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e){
    error_log($e->getMessage());
    http_response_code(500);
    exit('Connexion à la base de données impossible.');
}
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

$velo = false;
if ($id && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM velos WHERE id = ?");
    $stmt->execute([$id]);
    $velo = $stmt->fetch();
}

if ($velo && $_SERVER["REQUEST_METHOD"] === "POST") {
    $newprice = $_POST["price"] ?? '';

    if (is_numeric($newprice) && $newprice > 0) {
        $stmt = $pdo->prepare("UPDATE velos SET prix_jour = :price WHERE id = :id");
        $stmt->execute([':price' => $newprice, ':id' => $id]);

        header("Location: edit.php?id=" . $id);
        exit;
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
    <?php if(!$velo): ?>
        <p>Velo introuvable</p>
        <?php else: ?>
    <form method="POST">
    <input name="price" type="number" value="<?= htmlspecialchars((string) $velo["prix_jour"]) ?>"> 
    <button type="submit">Entrer</button>  
    </form> 
    <?php endif; ?>
</body>
</html>