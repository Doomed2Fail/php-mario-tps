<?php
session_start();
include "../config/db.php";
include "../includes/helpers.php";

$pageTitle = "World 1-6 : CRUD PDO";
$worldCode = "WORLD 1-6";
$basePath = "..";

$message = "";
$editId = 0;
$prenom = "";
$nom = "";
$email = "";
$score = 0;

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM joueurs WHERE id = :id");
    $stmt->execute(array(":id" => $id));
    $message = "Joueur supprimé avec succès.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $editId = $_POST["id"];
    $prenom = test_input($_POST["prenom"]);
    $nom = test_input($_POST["nom"]);
    $email = test_input($_POST["email"]);
    $score = $_POST["score"];

    if (!empty($prenom) && !empty($nom) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if ($editId > 0) {
            $sql = "UPDATE joueurs SET prenom=:prenom, nom=:nom, email=:email, score=:score WHERE id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute(array(
                ":prenom" => $prenom,
                ":nom" => $nom,
                ":email" => $email,
                ":score" => $score,
                ":id" => $editId
            ));
            $message = "Joueur modifié avec succès.";
        } else {
            $sql = "INSERT INTO joueurs (prenom, nom, email, score) VALUES (:prenom, :nom, :email, :score)";
            $stmt = $conn->prepare($sql);
            $stmt->execute(array(
                ":prenom" => $prenom,
                ":nom" => $nom,
                ":email" => $email,
                ":score" => $score
            ));
            $message = "Joueur ajouté ! Dernier ID : " . $conn->lastInsertId();
        }
        $editId = 0;
        $prenom = "";
        $nom = "";
        $email = "";
        $score = 0;
    } else {
        $message = "Veuillez remplir tous les champs correctement.";
    }
}

if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM joueurs WHERE id = :id");
    $stmt->execute(array(":id" => $id));
    $result = $stmt->fetchAll();
    if (count($result) > 0) {
        $editId = $result[0]["id"];
        $prenom = $result[0]["prenom"];
        $nom = $result[0]["nom"];
        $email = $result[0]["email"];
        $score = $result[0]["score"];
    }
}

$stmt = $conn->prepare("SELECT id, prenom, nom, email, score FROM joueurs ORDER BY id");
$stmt->execute();
$joueurs = $stmt->fetchAll();

include "../includes/header.php";
?>

<section class="pixel-box">
    <h1 class="pixel-title">WORLD 1-6 : TP CRUD (PDO)</h1>
    <p class="pixel-subtitle">Ajouter, Afficher, Modifier et Supprimer avec PDO</p>

    <?php if ($message != "") { ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php } ?>

    <form class="mario-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="id" value="<?php echo $editId; ?>">

        <div class="two-cols">
            <div>
                <label>Prénom *</label>
                <input type="text" name="prenom" value="<?php echo $prenom; ?>" required>
            </div>
            <div>
                <label>Nom *</label>
                <input type="text" name="nom" value="<?php echo $nom; ?>" required>
            </div>
            <div>
                <label>E-mail *</label>
                <input type="email" name="email" value="<?php echo $email; ?>" required>
            </div>
            <div>
                <label>Score</label>
                <input type="number" name="score" value="<?php echo $score; ?>">
            </div>
        </div>

        <button type="submit" class="btn-mario btn-pipe">
            <?php echo $editId > 0 ? "MODIFIER" : "AJOUTER"; ?>
        </button>
    </form>
</section>

<section class="pixel-box">
    <h2 class="pixel-subtitle">LISTE DES JOUEURS (<?php echo count($joueurs); ?>)</h2>

    <?php if (count($joueurs) > 0) { ?>
        <table class="pixel-table">
            <tr>
                <th>ID</th>
                <th>Prénom</th>
                <th>Nom</th>
                <th>E-mail</th>
                <th>Score</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($joueurs as $row) { ?>
                <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td><?php echo $row["prenom"]; ?></td>
                    <td><?php echo $row["nom"]; ?></td>
                    <td><?php echo $row["email"]; ?></td>
                    <td><?php echo $row["score"]; ?></td>
                    <td>
                        <a class="btn-mario btn-small btn-gold" href="?edit=<?php echo $row["id"]; ?>">MODIFIER</a>
                        <a class="btn-mario btn-small" href="?delete=<?php echo $row["id"]; ?>">SUPPRIMER</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p>0 résultat.</p>
    <?php } ?>
</section>

<?php include "../includes/footer.php"; ?>
