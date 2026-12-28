<!-- À faire : Crée un formulaire (modèle, référence, prix) qui enregistre un nouveau vélo dans la base, puis revient à la liste du test 5. -->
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
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $modele = $_POST['modele'];
    $reference = $_POST['reference'];
    $prix = $_POST['prix'];
$resultat = $pdo->prepare("INSERT INTO velos (modele, reference, prix_jour) values (?, ?, ?)");
$resultat->execute([$modele, $reference, $prix]);
header("location:6.php");
exit;

 }
 $velos = $pdo->query("SELECT * FROM velos")->fetchAll();
 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <form action="6.php" method= "POST">
        <h2>Ajouter un vélo</h2>
        <input name="modele" placeholder="modele" type="text">
        <input name="reference" placeholder="reference" type="text">
        <input name="prix" placeholder="prix" type="number">
        <button type="submit" >Ajouter</button>
    </form>
        <table>
        <thead>
            <tr>
                <th>Modéle</th>
                <th>Prix_jour</th>
            </tr>
        </thead>
            <tbody>
                <?php foreach ($velos as $velo) :?>
                    <tr>
                        <td>
                            <?= $velo["modele"] ?>
                        </td>
                        <td>
                            <?= $velo["prix_jour"] ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>

    </table>
 </body>
 </html>