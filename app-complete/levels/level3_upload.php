<?php
session_start();

$pageTitle = "World 1-3 : Upload";
$worldCode = "WORLD 1-3";
$basePath = "..";

$uploaddir = "../uploads/";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["userfile"])) {
    if ($_FILES["userfile"]["error"] == 0) {
        $nom = basename($_FILES["userfile"]["name"]);
        $uploadfile = $uploaddir . $nom;

        if (move_uploaded_file($_FILES["userfile"]["tmp_name"], $uploadfile)) {
            $message = "Le fichier " . htmlspecialchars($nom) . " a été téléchargé avec succès.";
        } else {
            $message = "Erreur lors du téléchargement du fichier.";
        }
    } else {
        $message = "Erreur : code " . $_FILES["userfile"]["error"];
    }
}

$fichiers = scandir($uploaddir);

include "../includes/header.php";
?>

<section class="pixel-box">
    <h1 class="pixel-title">WORLD 1-3 : TP UPLOAD</h1>
    <p class="pixel-subtitle">Téléchargement de fichiers en PHP</p>

    <?php if ($message != "") { ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php } ?>

    <form class="mario-form" enctype="multipart/form-data" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="MAX_FILE_SIZE" value="2000000">
        <label>Envoyez un fichier :</label>
        <input type="file" name="userfile" required>
        <button type="submit" class="btn-mario btn-pipe">ENVOYER LE FICHIER</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["userfile"])) { ?>
        <p><strong>Informations $_FILES :</strong></p>
        <pre style="background:#141424;color:#58d854;padding:12px;border:3px solid #000;"><?php print_r($_FILES); ?></pre>
    <?php } ?>
</section>

<section class="pixel-box">
    <h2 class="pixel-subtitle">FICHIERS DANS LE DOSSIER UPLOADS</h2>
    <ul>
        <?php
        foreach ($fichiers as $f) {
            if ($f != "." && $f != ".." && $f != ".gitkeep") {
                echo '<li><a href="../uploads/' . htmlspecialchars($f) . '" target="_blank">' . htmlspecialchars($f) . '</a></li>';
            }
        }
        ?>
    </ul>
</section>

<?php include "../includes/footer.php"; ?>
