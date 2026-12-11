<?php
$nameErr = $emailErr = $genderErr = $websiteErr = "";
$name = $email = $gender = $comment = $website = "";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
        }
    }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if (empty($_POST["website"])) {
        $website = "";
    } else {
        $website = test_input($_POST["website"]);
        if (!filter_var($website, FILTER_VALIDATE_URL)) {
            $websiteErr = "Invalid URL";
        }
    }

    if (empty($_POST["comment"])) {
        $comment = "";
    } else {
        $comment = test_input($_POST["comment"]);
    }

    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required";
    } else {
        $gender = test_input($_POST["gender"]);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 1 - Formulaire</title>
    <style>
        body { font-family: monospace; background: #5c94fc; padding: 30px; }
        .box { max-width: 600px; margin: auto; background: #fff8e7; border: 4px solid #000; padding: 24px; box-shadow: 8px 8px 0 #000; }
        h1 { color: #e52521; margin-top: 0; }
        .error { color: #e52521; }
        input[type=text], textarea { width: 100%; padding: 8px; border: 3px solid #000; box-sizing: border-box; margin-bottom: 8px; }
        input[type=submit] { padding: 10px 18px; background: #00a800; color: #fff; border: 3px solid #000; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h1>TP 1 : Formulaire PHP</h1>
    <p><strong>ER-RAFIY TAHA AMINE</strong></p>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Nom : <input type="text" name="name" value="<?php echo $name; ?>">
        <span class="error">* <?php echo $nameErr; ?></span><br><br>

        E-mail : <input type="text" name="email" value="<?php echo $email; ?>">
        <span class="error">* <?php echo $emailErr; ?></span><br><br>

        Site Web : <input type="text" name="website" value="<?php echo $website; ?>">
        <span class="error"><?php echo $websiteErr; ?></span><br><br>

        Commentaire : <textarea name="comment" rows="4"><?php echo $comment; ?></textarea><br><br>

        Genre :
        <input type="radio" name="gender" <?php if (isset($gender) && $gender == "Femme") echo "checked"; ?> value="Femme">Femme
        <input type="radio" name="gender" <?php if (isset($gender) && $gender == "Homme") echo "checked"; ?> value="Homme">Homme
        <input type="radio" name="gender" <?php if (isset($gender) && $gender == "Autre") echo "checked"; ?> value="Autre">Autre
        <span class="error">* <?php echo $genderErr; ?></span><br><br>

        <input type="submit" name="submit" value="Envoyer">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && $nameErr == "" && $emailErr == "" && $websiteErr == "" && $genderErr == "") {
        echo "<h2>Vos données :</h2>";
        echo $name . "<br>" . $email . "<br>" . $website . "<br>" . $comment . "<br>" . $gender;
    }
    ?>
</div>
</body>
</html>
