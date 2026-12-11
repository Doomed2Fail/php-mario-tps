<?php
include "db.php";

$message = "";
$editId = 0;
$prenom = "";
$nom = "";
$email = "";
$score = 0;

if (isset($_GET["delete"])) {
    $stmt = $conn->prepare("DELETE FROM joueurs WHERE id = :id");
    $stmt->execute(array(":id" => $_GET["delete"]));
    $message = "Enregistrement supprimé.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $editId = $_POST["id"];
    $prenom = htmlspecialchars(trim($_POST["prenom"]));
    $nom = htmlspecialchars(trim($_POST["nom"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $score = $_POST["score"];

    if (!empty($prenom) && !empty($nom) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if ($editId > 0) {
            $stmt = $conn->prepare("UPDATE joueurs SET prenom=:p, nom=:n, email=:e, score=:s WHERE id=:id");
            $stmt->execute(array(":p" => $prenom, ":n" => $nom, ":e" => $email, ":s" => $score, ":id" => $editId));
            $message = "Enregistrement mis à jour.";
        } else {
            $stmt = $conn->prepare("INSERT INTO joueurs (prenom, nom, email, score) VALUES (:p, :n, :e, :s)");
            $stmt->execute(array(":p" => $prenom, ":n" => $nom, ":e" => $email, ":s" => $score));
            $message = "Nouveau joueur ajouté.";
        }
        $editId = 0;
        $prenom = "";
        $nom = "";
        $email = "";
        $score = 0;
    }
}

if (isset($_GET["edit"])) {
    $stmt = $conn->prepare("SELECT * FROM joueurs WHERE id = :id");
    $stmt->execute(array(":id" => $_GET["edit"]));
    $res = $stmt->fetchAll();
    if (count($res) > 0) {
        $editId = $res[0]["id"];
        $prenom = $res[0]["prenom"];
        $nom = $res[0]["nom"];
        $email = $res[0]["email"];
        $score = $res[0]["score"];
    }
}

$stmt = $conn->prepare("SELECT id, prenom, nom, email, score FROM joueurs ORDER BY id");
$stmt->execute();
$joueurs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 6 - CRUD PDO</title>
    <style>
        body { font-family: monospace; background: #5c94fc; padding: 30px; }
        .box { max-width: 780px; margin: auto; background: #fff8e7; border: 4px solid #000; padding: 24px; box-shadow: 8px 8px 0 #000; }
        h1 { color: #e52521; margin-top: 0; }
        input { padding: 8px; border: 3px solid #000; margin: 4px 0; width: 100%; box-sizing: border-box; }
        button { margin-top: 10px; padding: 10px 18px; background: #00a800; color: #fff; border: 3px solid #000; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; background: #fff; }
        th, td { border: 2px solid #000; padding: 8px; text-align: left; }
        th { background: #c84c0c; color: #fff; }
    </style>
</head>
<body>
<div class="box">
    <h1>TP 6 : CRUD PHP avec PDO</h1>
    <p><strong>ER-RAFIY TAHA AMINE</strong></p>
    <p><strong><?php echo $message; ?></strong></p>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="id" value="<?php echo $editId; ?>">
        <input type="text" name="prenom" value="<?php echo $prenom; ?>" placeholder="Prénom *" required>
        <input type="text" name="nom" value="<?php echo $nom; ?>" placeholder="Nom *" required>
        <input type="email" name="email" value="<?php echo $email; ?>" placeholder="E-mail *" required>
        <input type="number" name="score" value="<?php echo $score; ?>" placeholder="Score">
        <button type="submit"><?php echo $editId > 0 ? "Modifier" : "Ajouter"; ?></button>
    </form>

    <table>
        <tr><th>ID</th><th>Prénom</th><th>Nom</th><th>E-mail</th><th>Score</th><th>Actions</th></tr>
        <?php foreach ($joueurs as $j) { ?>
            <tr>
                <td><?php echo $j["id"]; ?></td>
                <td><?php echo $j["prenom"]; ?></td>
                <td><?php echo $j["nom"]; ?></td>
                <td><?php echo $j["email"]; ?></td>
                <td><?php echo $j["score"]; ?></td>
                <td>
                    <a href="?edit=<?php echo $j["id"]; ?>">Modifier</a> |
                    <a href="?delete=<?php echo $j["id"]; ?>">Supprimer</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
