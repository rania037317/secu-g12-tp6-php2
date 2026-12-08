<?php
// Début d'un bloc PHP avec la balise ouvrante (vu dans le slide 58)

// Reprendre la session pour lire $_SESSION['persons'] (vu dans le slide 76)
session_start();

// Récupérer le tableau $persons, ou un tableau vide si la session n'existe pas encore (condition, vu dans le slide 67)
if (isset($_SESSION['persons'])) {
    $persons = $_SESSION['persons'];
} else {
    $persons = array();
}

// Nombre de lignes : fonction count (vu dans le slide 65)
$lignes = count($persons);

// Total des points : boucle foreach (vu dans le slide 69)
$points = 0;
foreach ($persons as $person) {
    $points += $person["points"];
}

// Tableau associatif regroupant les 3 variables $persons, $lignes et $points (vu dans le slide 64)
$data = array(
    "data"   => $persons,
    "lignes" => $lignes,
    "points" => $points
);

// Encoder le tableau en JSON avec json_encode (TP6 partie 2, slide 10) ; JSON_PRETTY_PRINT rend le texte lisible
$json = json_encode($data, JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="json_page">
        <h2>Contenu du tableau (JSON)</h2>

        <!-- Affichage du JSON avec echo (vu dans le slide 61) ; la balise pre garde les retours à la ligne -->
        <pre id="json_content"><?php echo $json; ?></pre>

        <!-- Bouton Retour : lien vers index.php (TP6 partie 2, slide 10) -->
        <a class="btn-edit" href="index.php">Retour</a>
    </div>
</body>
</html>
