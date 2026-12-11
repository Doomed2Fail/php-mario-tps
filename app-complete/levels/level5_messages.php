<?php
session_start();
include "../includes/helpers.php";

$pageTitle = "World 1-5 : Mini Chat";
$worldCode = "WORLD 1-5";
$basePath = "..";

$fichier = "../data/messages.txt";

if (!file_exists($fichier)) {
    $fh = fopen($fichier, "w");
    fwrite($fh, "[" . date("H:i") . "] Toad : Bienvenue dans le chat !\n");
    fclose($fh);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["vider"])) {
        $fh = fopen($fichier, "w");
        fwrite($fh, "[" . date("H:i") . "] Toad : Chat vidé.\n");
        fclose($fh);
    } else {
        $pseudo = test_input($_POST["pseudo"]);
        $msg = test_input($_POST["message"]);

        if (!empty($pseudo) && !empty($msg)) {
            $_SESSION["mario_user"] = $pseudo;
            $ligne = "[" . date("H:i") . "] " . $pseudo . " : " . $msg . "\n";

            $fh = fopen($fichier, "a");
            fwrite($fh, $ligne);
            fclose($fh);
        }
    }
}

$lignes = file($fichier);
$pseudoActuel = "";
if (isset($_SESSION["mario_user"])) {
    $pseudoActuel = $_SESSION["mario_user"];
}

include "../includes/header.php";
?>

<section class="pixel-box">
    <h1 class="pixel-title">WORLD 1-5 : TP MINI CHAT</h1>
    <p class="pixel-subtitle">Lecture et écriture dans un fichier texte</p>

    <div class="chat-box">
        <?php foreach ($lignes as $ligne) { ?>
            <div class="chat-msg"><?php echo $ligne; ?></div>
        <?php } ?>
    </div>

    <form class="mario-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label>Pseudo *</label>
        <input type="text" name="pseudo" value="<?php echo $pseudoActuel; ?>" required>

        <label>Message *</label>
        <input type="text" name="message" required>

        <button type="submit" class="btn-mario btn-pipe">ENVOYER</button>
    </form>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <button type="submit" name="vider" class="btn-mario btn-small">VIDER LE CHAT</button>
    </form>
</section>

<?php include "../includes/footer.php"; ?>
