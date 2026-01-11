<?php
if (isset($_POST["ajouter"])) {
    $nouvellePersonne = [
        "prenom" => $_POST["prenom"],
        "nom" => $_POST["nom"],
        "adresse" => $_POST["adresse"],
        "telephone" => $_POST["telephone"]
    ];

    $donnees = file_get_contents("ajout.json");
    $personnes = json_decode($donnees, true);

    $personnes[] = $nouvellePersonne;

    file_put_contents("ajout.json", json_encode($personnes, JSON_PRETTY_PRINT));

    header("Location: index.php");
    exit();
}

// Lire les personnes pour afficher le tableau
$donnees = file_get_contents("ajout.json");
$personnes = json_decode($donnees, true);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout de personnes</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>

<h2>Formulaire d'ajout de personne</h2>

<form method="POST">
    <label>Prénom :</label><br>
    <input type="text" name="prenom" required><br><br>

    <label>Nom :</label><br>
    <input type="text" name="nom" required><br><br>

    <label>Adresse :</label><br>
    <input type="text" name="adresse" required><br><br>

    <label>Téléphone :</label><br>
    <input type="text" name="telephone" required><br><br>

    <button type="submit" name="ajouter">Enregistrer</button>
</form>

<hr>

<h2>Liste des personnes</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Adresse</th>
        <th>Téléphone</th>
    </tr>

    <?php if (!empty($personnes)) : ?>
        <?php foreach ($personnes as $p) : ?>
            <tr>
                <td><?= $p["prenom"] ?></td>
                <td><?= $p["nom"] ?></td>
                <td><?= $p["adresse"] ?></td>
                <td><?= $p["telephone"] ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>
</body>
</html>