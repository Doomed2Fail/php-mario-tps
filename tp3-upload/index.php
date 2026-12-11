<?php
$uploaddir = "uploads/";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["userfile"])) {
    $uploadfile = $uploaddir . basename($_FILES["userfile"]["name"]);
    if (move_uploaded_file($_FILES["userfile"]["tmp_name"], $uploadfile)) {
        $message = "Le fichier est valide et a été téléchargé avec succès.";
    } else {
        $message = "Erreur lors du téléchargement du fichier.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 3 - Upload</title>
    <style>
        body { font-family: monospace; background: #5c94fc; padding: 30px; }
        .box { max-width: 600px; margin: auto; background: #fff8e7; border: 4px solid #000; padding: 24px; box-shadow: 8px 8px 0 #000; }
        h1 { color: #e52521; margin-top: 0; }
        input[type=submit] { margin-top: 12px; padding: 10px 18px; background: #00a800; color: #fff; border: 3px solid #000; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h1>TP 3 : Upload de fichiers</h1>
    <p><strong>ER-RAFIY TAHA AMINE</strong></p>
    <p><?php echo $message; ?></p>

    <form enctype="multipart/form-data" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="MAX_FILE_SIZE" value="2000000">
        Envoyez ce fichier : <input name="userfile" type="file" required><br>
        <input type="submit" value="Envoyer le fichier">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["userfile"])) {
        echo "<pre>";
        print_r($_FILES);
        echo "</pre>";
    }
    ?>
</div>
</body>
</html>
