<?php
session_start();

$fichier = "messages.txt";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pseudo = htmlspecialchars(trim($_POST["pseudo"]));
    $msg = htmlspecialchars(trim($_POST["message"]));

    if (!empty($pseudo) && !empty($msg)) {
        $_SESSION["chat_pseudo"] = $pseudo;
        $fh = fopen($fichier, "a");
        fwrite($fh, "[" . date("H:i") . "] " . $pseudo . " : " . $msg . "\n");
        fclose($fh);
    }
}

$lignes = file($fichier);
$pseudoActuel = "";
if (isset($_SESSION["chat_pseudo"])) {
    $pseudoActuel = $_SESSION["chat_pseudo"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 5 - Chat</title>
    <style>
        body { font-family: monospace; background: #5c94fc; padding: 30px; }
        .box { max-width: 650px; margin: auto; background: #fff8e7; border: 4px solid #000; padding: 24px; box-shadow: 8px 8px 0 #000; }
        h1 { color: #e52521; margin-top: 0; }
        .chat { background: #141424; color: #f8f8f2; padding: 14px; border: 3px solid #000; max-height: 260px; overflow-y: auto; margin-bottom: 14px; }
        input[type=text] { width: 100%; padding: 8px; border: 3px solid #000; box-sizing: border-box; margin-bottom: 10px; }
        button { padding: 10px 18px; background: #00a800; color: #fff; border: 3px solid #000; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h1>TP 5 : Mini Chat PHP</h1>
    <p><strong>ER-RAFIY TAHA AMINE</strong></p>
    <div class="chat">
        <?php foreach ($lignes as $l) { ?>
            <div><?php echo $l; ?></div>
        <?php } ?>
    </div>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="text" name="pseudo" value="<?php echo $pseudoActuel; ?>" placeholder="Pseudo" required>
        <input type="text" name="message" placeholder="Message" required>
        <button type="submit">Envoyer</button>
    </form>
</div>
</body>
</html>
