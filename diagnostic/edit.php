<!-- À faire : L’adresse edit.php?id=4 ouvre un formulaire avec le prix du vélo 4. L’envoi enregistre le nouveau prix dans la base. -->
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
    exit('Connection à la base de données impossible.');
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
} else {
    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
}

if (!$id || $id <= 0) {
    exit("ID invalide.");
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nouveauPrix = $_POST["prix"];
    $id = (int) $_POST["id"];

    if (is_numeric($nouveauPrix) && $nouveauPrix > 0) {

        $stmt = $pdo->prepare(
            "UPDATE velos SET prix_jour = ? WHERE id = ?"
        );

        $stmt->execute([$nouveauPrix, $id]);

        header("Location: edit.php?id=" . $id);
        exit;

    } else {
        exit("Prix invalide.");
    }
}
$stmt = $pdo->prepare("SELECT * FROM velos WHERE id = ?");
$stmt->execute([$id]);
$velo = $stmt->fetch();
if (!$velo) {
    exit("Vélo introuvable.");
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
    <form action="edit.php" method= "POST">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="number" name="prix" value="<?= htmlspecialchars($velo["prix_jour"]) ?>" >
    <button type="submit">Enregistrer</button>
    </form>
</body>
</html>