<!-- À faire : Connecte-toi à la base velo_nador et affiche tous les vélos (modèle et prix) dans un tableau HTML. -->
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
$velo =$pdo->query("SELECT modele, prix_jour FROM velos");
$velos = $velo->fetchAll();
 ?>


 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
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