<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 2 - Profil</title>
    <style>
        body { font-family: monospace; background: #5c94fc; padding: 30px; }
        .box { max-width: 500px; margin: auto; background: #fff8e7; border: 4px solid #000; padding: 24px; box-shadow: 8px 8px 0 #000; }
        h1 { color: #00a800; margin-top: 0; }
        pre { background: #141424; color: #58d854; padding: 12px; border: 3px solid #000; }
        a { display: inline-block; padding: 10px 18px; background: #e52521; color: #fff; text-decoration: none; border: 3px solid #000; }
    </style>
</head>
<body>
<div class="box">
    <h1>Bonjour <?php echo $_SESSION["user"]; ?> !</h1>
    <p>Couleur favorite : <?php echo $_SESSION["favcolor"]; ?></p>
    <pre><?php print_r($_SESSION); ?></pre>
    <a href="logout.php">Se déconnecter</a>
</div>
</body>
</html>
