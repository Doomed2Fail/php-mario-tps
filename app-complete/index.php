<?php
session_start();

$pageTitle = "Super PHP World - Menu des TPs";
$worldCode = "WORLD MAP";
$basePath = ".";

include "includes/header.php";

$niveaux = array(
    array("code" => "WORLD 1-1", "titre" => "FORMULAIRE", "desc" => "Validation de formulaire avec POST, regex et filtres.", "lien" => "levels/level1_formulaire.php", "icone" => "?"),
    array("code" => "WORLD 1-2", "titre" => "SESSION", "desc" => "Connexion, variables de session et cookies.", "lien" => "levels/level2_session.php", "icone" => "*"),
    array("code" => "WORLD 1-3", "titre" => "UPLOAD", "desc" => "Téléchargement de fichiers avec \$_FILES.", "lien" => "levels/level3_upload.php", "icone" => "^"),
    array("code" => "WORLD 1-4", "titre" => "CAPTCHA", "desc" => "Code aléatoire en session affiché en image.", "lien" => "levels/level4_captcha.php", "icone" => "#"),
    array("code" => "WORLD 1-5", "titre" => "CHAT", "desc" => "Mini chat stocké dans un fichier texte.", "lien" => "levels/level5_messages.php", "icone" => "!"),
    array("code" => "WORLD 1-6", "titre" => "CRUD", "desc" => "Ajouter, afficher, modifier et supprimer avec PDO.", "lien" => "levels/level6_crud.php", "icone" => "$")
);
?>

<section class="pixel-box">
    <h1 class="pixel-title">BIENVENUE DANS SUPER PHP WORLD !</h1>
    <p class="pixel-subtitle">Réalisé par ER-RAFIY TAHA AMINE - Choisis un niveau</p>
    <p>
        <span class="tag">DATE : <?php echo date("j/m/Y"); ?></span>
        <span class="tag">HEURE : <?php echo date("H:i"); ?></span>
    </p>
</section>

<section class="levels-grid">
    <?php foreach ($niveaux as $niv) { ?>
        <a class="level-card" href="<?php echo $niv["lien"]; ?>">
            <div class="level-banner">
                <span class="level-badge"><?php echo $niv["code"]; ?></span>
                <span class="qblock"><?php echo $niv["icone"]; ?></span>
            </div>
            <div class="level-body">
                <h3><?php echo $niv["titre"]; ?></h3>
                <p><?php echo $niv["desc"]; ?></p>
            </div>
            <div class="level-footer">
                <span>JOUER CE TP</span>
                <span>&gt;&gt;</span>
            </div>
        </a>
    <?php } ?>
</section>

<?php include "includes/footer.php"; ?>
