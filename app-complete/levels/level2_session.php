<?php
session_start();
include "../includes/helpers.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["login"])) {
        $pseudo = test_input($_POST["pseudo"]);
        $perso = test_input($_POST["personnage"]);

        if (!empty($pseudo)) {
            $_SESSION["mario_user"] = $pseudo;
            $_SESSION["personnage"] = $perso;
            $_SESSION["visites"] = 1;

            if (isset($_POST["remember"])) {
                setcookie("mario_saved_user", $pseudo, time() + (86400 * 30), "/");
            }
            $message = "Session démarrée pour " . $pseudo;
        }
    }

    if (isset($_POST["update"]) && isset($_SESSION["mario_user"])) {
        $_SESSION["personnage"] = test_input($_POST["personnage"]);
        $message = "Personnage modifié dans la session.";
    }

    if (isset($_POST["logout"])) {
        session_unset();
        session_destroy();
        $message = "Session détruite.";
    }

    if (isset($_POST["delete_cookie"])) {
        setcookie("mario_saved_user", "", time() - 3600, "/");
        $message = "Cookie supprimé.";
    }
} else {
    if (isset($_SESSION["visites"])) {
        $_SESSION["visites"]++;
    }
}

$cookieUser = "";
if (isset($_COOKIE["mario_saved_user"])) {
    $cookieUser = $_COOKIE["mario_saved_user"];
}

$pageTitle = "World 1-2 : Session & Cookies";
$worldCode = "WORLD 1-2";
$basePath = "..";

include "../includes/header.php";
?>

<section class="pixel-box">
    <h1 class="pixel-title">WORLD 1-2 : TP SESSION &amp; COOKIES</h1>
    <p class="pixel-subtitle">Gestion des sessions et cookies</p>

    <?php if ($message != "") { ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php } ?>

    <div class="two-cols">
        <div>
            <?php if (!isset($_SESSION["mario_user"])) { ?>
                <form class="mario-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <label>Pseudo *</label>
                    <input type="text" name="pseudo" value="<?php echo $cookieUser; ?>" required>

                    <label>Personnage</label>
                    <select name="personnage">
                        <option value="Mario">Mario</option>
                        <option value="Luigi">Luigi</option>
                        <option value="Peach">Peach</option>
                        <option value="Yoshi">Yoshi</option>
                    </select>

                    <label><input type="checkbox" name="remember" value="1"> Se souvenir de moi (Cookie 30 jours)</label>

                    <button type="submit" name="login" class="btn-mario btn-pipe">CONNEXION</button>
                </form>
            <?php } else { ?>
                <p><strong>Pseudo :</strong> <?php echo $_SESSION["mario_user"]; ?></p>
                <p><strong>Personnage :</strong> <?php echo $_SESSION["personnage"]; ?></p>
                <p><strong>Visites :</strong> <?php echo $_SESSION["visites"]; ?></p>

                <form class="mario-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <label>Changer de personnage</label>
                    <select name="personnage">
                        <option value="Mario">Mario</option>
                        <option value="Luigi">Luigi</option>
                        <option value="Peach">Peach</option>
                        <option value="Yoshi">Yoshi</option>
                    </select>
                    <button type="submit" name="update" class="btn-mario btn-gold">MODIFIER</button>
                </form>

                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <button type="submit" name="logout" class="btn-mario">DECONNEXION</button>
                </form>
            <?php } ?>
        </div>

        <div>
            <h2 class="pixel-subtitle">CONTENU DE $_SESSION</h2>
            <pre style="background:#141424;color:#58d854;padding:12px;border:3px solid #000;"><?php print_r($_SESSION); ?></pre>

            <p><strong>Cookie :</strong> <?php echo $cookieUser != "" ? $cookieUser : "Aucun"; ?></p>
            <?php if ($cookieUser != "") { ?>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <button type="submit" name="delete_cookie" class="btn-mario btn-small">SUPPRIMER COOKIE</button>
                </form>
            <?php } ?>
        </div>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
