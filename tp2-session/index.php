<?php
session_start();

if (isset($_SESSION["user"])) {
    header("Location: profil.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = htmlspecialchars($_POST["user"]);
    $color = htmlspecialchars($_POST["color"]);

    if (!empty($user)) {
        $_SESSION["user"] = $user;
        $_SESSION["favcolor"] = $color;

        if (isset($_POST["remember"])) {
            setcookie("tp_user", $user, time() + (86400 * 30), "/");
        }
        header("Location: profil.php");
        exit;
    }
}

$savedUser = "";
if (isset($_COOKIE["tp_user"])) {
    $savedUser = $_COOKIE["tp_user"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 2 - Session</title>
    <style>
        body { font-family: monospace; background: #5c94fc; padding: 30px; }
        .box { max-width: 500px; margin: auto; background: #fff8e7; border: 4px solid #000; padding: 24px; box-shadow: 8px 8px 0 #000; }
        h1 { color: #e52521; margin-top: 0; }
        input[type=text], select { width: 100%; padding: 8px; border: 3px solid #000; box-sizing: border-box; margin-bottom: 12px; }
        button { padding: 10px 18px; background: #00a800; color: #fff; border: 3px solid #000; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h1>TP 2 : Connexion Session</h1>
    <p><strong>ER-RAFIY TAHA AMINE</strong></p>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Nom : <input type="text" name="user" value="<?php echo $savedUser; ?>" required>
        Couleur :
        <select name="color">
            <option value="Rouge">Rouge</option>
            <option value="Vert">Vert</option>
            <option value="Jaune">Jaune</option>
        </select>
        <input type="checkbox" name="remember" value="1"> Se souvenir de moi (Cookie)<br><br>
        <button type="submit">Se connecter</button>
    </form>
</div>
</body>
</html>
