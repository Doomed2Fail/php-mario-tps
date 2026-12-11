<?php
session_start();
include "../includes/helpers.php";

$pageTitle = "World 1-1 : Formulaire";
$worldCode = "WORLD 1-1";
$basePath = "..";

$nameErr = $emailErr = $genderErr = $websiteErr = "";
$name = $email = $gender = $comment = $website = "";
$ok = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameErr = "Le nom est obligatoire";
    } else {
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Seules les lettres et espaces sont autorisés";
        }
    }

    if (empty($_POST["email"])) {
        $emailErr = "L'email est obligatoire";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Format d'email invalide";
        }
    }

    if (empty($_POST["website"])) {
        $website = "";
    } else {
        $website = test_input($_POST["website"]);
        if (!filter_var($website, FILTER_VALIDATE_URL)) {
            $websiteErr = "URL invalide";
        }
    }

    if (empty($_POST["comment"])) {
        $comment = "";
    } else {
        $comment = test_input($_POST["comment"]);
    }

    if (empty($_POST["gender"])) {
        $genderErr = "Le genre est obligatoire";
    } else {
        $gender = test_input($_POST["gender"]);
    }

    if ($nameErr == "" && $emailErr == "" && $websiteErr == "" && $genderErr == "") {
        $ok = true;
    }
}

include "../includes/header.php";
?>

<section class="pixel-box">
    <h1 class="pixel-title">WORLD 1-1 : TP FORMULAIRE</h1>
    <p class="pixel-subtitle">Validation de formulaire en PHP</p>

    <?php if ($ok) { ?>
        <div class="alert alert-success">Formulaire validé avec succès !</div>
    <?php } ?>

    <form class="mario-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label>Nom *</label>
        <input type="text" name="name" value="<?php echo $name; ?>">
        <span class="field-error"><?php echo $nameErr; ?></span>

        <label>E-mail *</label>
        <input type="text" name="email" value="<?php echo $email; ?>">
        <span class="field-error"><?php echo $emailErr; ?></span>

        <label>Site Web</label>
        <input type="text" name="website" value="<?php echo $website; ?>">
        <span class="field-error"><?php echo $websiteErr; ?></span>

        <label>Commentaire</label>
        <textarea name="comment" rows="4"><?php echo $comment; ?></textarea>

        <label>Genre *</label>
        <div class="radio-group">
            <label><input type="radio" name="gender" value="Femme" <?php if (isset($gender) && $gender == "Femme") echo "checked"; ?>> Femme</label>
            <label><input type="radio" name="gender" value="Homme" <?php if (isset($gender) && $gender == "Homme") echo "checked"; ?>> Homme</label>
            <label><input type="radio" name="gender" value="Autre" <?php if (isset($gender) && $gender == "Autre") echo "checked"; ?>> Autre</label>
        </div>
        <span class="field-error"><?php echo $genderErr; ?></span>

        <button type="submit" class="btn-mario">ENVOYER</button>
    </form>
</section>

<?php if ($ok) { ?>
<section class="pixel-box">
    <h2 class="pixel-subtitle">VOS DONNEES :</h2>
    <p>Nom : <?php echo $name; ?></p>
    <p>E-mail : <?php echo $email; ?></p>
    <p>Site Web : <?php echo $website; ?></p>
    <p>Commentaire : <?php echo $comment; ?></p>
    <p>Genre : <?php echo $gender; ?></p>
</section>
<?php } ?>

<?php include "../includes/footer.php"; ?>
