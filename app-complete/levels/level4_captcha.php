<?php
session_start();
include "../includes/helpers.php";

$pageTitle = "World 1-4 : CAPTCHA";
$worldCode = "WORLD 1-4";
$basePath = "..";

$message = "";
$type = "info";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $saisie = strtoupper(test_input($_POST["code"]));

    if (isset($_SESSION["captcha"]) && $saisie == $_SESSION["captcha"]) {
        $message = "Bravo ! Le code CAPTCHA est correct.";
        $type = "success";
        unset($_SESSION["captcha"]);
    } else {
        $message = "Code incorrect ! Veuillez réessayer.";
        $type = "error";
    }
}

include "../includes/header.php";
?>

<section class="pixel-box">
    <h1 class="pixel-title">WORLD 1-4 : TP CAPTCHA</h1>
    <p class="pixel-subtitle">Génération d'un code aléatoire en session + image PHP</p>

    <?php if ($message != "") { ?>
        <div class="alert alert-<?php echo $type; ?>"><?php echo $message; ?></div>
    <?php } ?>

    <p><img src="captcha_image.php" alt="CAPTCHA" style="border: 4px solid #000;"></p>

    <form class="mario-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label>Recopiez le code :</label>
        <input type="text" name="code" required>
        <button type="submit" class="btn-mario btn-pipe">VERIFIER</button>
        <a class="btn-mario btn-gold" href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">NOUVEAU CODE</a>
    </form>
</section>

<?php include "../includes/footer.php"; ?>
