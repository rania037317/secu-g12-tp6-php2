<?php
// Début d'un bloc PHP avec la balise ouvrante (vu dans le slide 58)

// Démarrer la session pour garder les données entre les pages ($_SESSION, vu dans le slide 76 ; TP6 partie 2, slide 8)
session_start();

// Si la session ne contient pas encore les personnes, on l'initialise
// isset vérifie qu'une variable existe, ici sur la superglobale $_SESSION (vu dans le slide 76)
if (!isset($_SESSION['persons'])) {
    // Tableau indexé de tableaux associatifs : attributs nom, prenom, points (vu dans les slides 63 et 64)
    $_SESSION['persons'] = array(
        array("nom" => "nom1", "prenom" => "prenom1", "points" => 5),
        array("nom" => "nom2", "prenom" => "prenom2", "points" => 10),
        array("nom" => "nom3", "prenom" => "prenom3", "points" => 15)
    );
}

// Variable $persons déclarée dans index.php, copiée depuis la session (variables, vu dans le slide 60)
$persons = $_SESSION['persons'];

// Nombre de lignes : fonction count (vu dans le slide 65)
$lignes = count($persons);

// Total des points, calculé pendant la boucle d'affichage (variables, vu dans le slide 60)
$points = 0;
// Fin du bloc PHP : la balise fermante est sur la ligne suivante, puis le HTML commence (vu dans le slide 58)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 - PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- PHP mélangé avec du HTML (vu dans le slide 27) -->
    <div id="table_container">
        <table id="table_persons">
            <tr>
                <th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Select</th>
            </tr>
            <?php
            // Boucle foreach sur le tableau $persons : $index = position, $person = tableau associatif (vu dans le slide 69)
            foreach ($persons as $index => $person) {

                // Cumul des points avec l'opérateur += (variables, vu dans le slide 60)
                $points += $person["points"];

                // Affichage d'une ligne avec echo (vu dans le slide 61)
                // Le numéro est calculé dynamiquement : index + 1, car l'index commence à 0
                // htmlspecialchars protège l'affichage contre l'injection de HTML (fonction native, non détaillée en cours)
                echo '<tr class="row">';
                echo '<td class="col_number">' . ($index + 1) . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($person["nom"]) . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($person["prenom"]) . '</td>';
                echo '<td class="col_number">' . $person["points"] . '</td>';
                echo '<td class="col_chkbox"><input type="checkbox"></td>';
                echo '</tr>';
            }
            ?>
        </table>

        <!-- Résumé : les ids p1 et p3 sont imposés par le TP (slide 6) -->
        <div id="container_summary">
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <!-- Les boutons sont des liens vers les autres pages (TP6 partie 2, slides 8, 9 et 10) -->
        <div id="container_btn">
            <a class="btn-consol" href="dataJson.php">Console Tableau</a>
            <a class="btn-del" href="formDelete.php">Supprimer</a>
            <a class="btn-add" href="formAdd.php">Ajouter</a>
        </div>
    </div>
</body>
</html>
