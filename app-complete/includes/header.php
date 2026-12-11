<?php
$playerName = "INVITE";
if (isset($_SESSION["mario_user"])) {
    $playerName = $_SESSION["mario_user"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>/assets/mario.css">
</head>
<body>

<header class="mario-hud">
    <div class="hud-inner">
        <a class="hud-brand" href="<?php echo $basePath; ?>/index.php">SUPER PHP WORLD</a>
        <div class="hud-stats">
            <div class="hud-item">
                <span>JOUEUR</span>
                <strong><?php echo strtoupper($playerName); ?></strong>
            </div>
            <div class="hud-item">
                <span>NIVEAU</span>
                <strong><?php echo $worldCode; ?></strong>
            </div>
            <div class="hud-item">
                <span>ETUDIANT</span>
                <strong>ER-RAFIY TAHA AMINE</strong>
            </div>
        </div>
        <nav class="hud-nav">
            <a class="hud-link" href="<?php echo $basePath; ?>/index.php">MAP</a>
            <a class="hud-link" href="<?php echo $basePath; ?>/levels/level1_formulaire.php">1-1</a>
            <a class="hud-link" href="<?php echo $basePath; ?>/levels/level2_session.php">1-2</a>
            <a class="hud-link" href="<?php echo $basePath; ?>/levels/level3_upload.php">1-3</a>
            <a class="hud-link" href="<?php echo $basePath; ?>/levels/level4_captcha.php">1-4</a>
            <a class="hud-link" href="<?php echo $basePath; ?>/levels/level5_messages.php">1-5</a>
            <a class="hud-link" href="<?php echo $basePath; ?>/levels/level6_crud.php">1-6</a>
        </nav>
    </div>
</header>

<main class="world-container">
