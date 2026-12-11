<?php
session_start();

$resultat = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $saisie = strtoupper(trim($_POST["code"]));
    if (isset($_SESSION["captcha"]) && $saisie == $_SESSION["captcha"]) {
        $resultat = "Code CAPTCHA valide !";
        unset($_SESSION["captcha"]);
    } else {
        $resultat = "Code incorrect !";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 4 - CAPTCHA</title>
    <style>
        body { font-family: monospace; background: #5c94fc; padding: 30px; }
        .box { max-width: 500px; margin: auto; background: #fff8e7; border: 4px solid #000; padding: 24px; box-shadow: 8px 8px 0 #000; }
        h1 { color: #e52521; margin-top: 0; }
        input[type=text] { width: 100%; padding: 8px; border: 3px solid #000; box-sizing: border-box; margin: 10px 0; }
        button { padding: 10px 18px; background: #00a800; color: #fff; border: 3px solid #000; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h1>TP 4 : CAPTCHA PHP</h1>
    <p><strong>ER-RAFIY TAHA AMINE</strong></p>
    <p><strong><?php echo $resultat; ?></strong></p>
    <p><img src="captcha_image.php" alt="CAPTCHA" style="border:3px solid #000;"></p>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Recopiez le code : <input type="text" name="code" required>
        <button type="submit">Vérifier</button>
    </form>
</div>
</body>
</html>
