<?php
// Début d'un bloc PHP avec la balise ouvrante (vu dans le slide 58)

// Reprendre la session pour modifier $_SESSION['persons'] depuis cette page (vu dans le slide 76 ; TP6 partie 2, slide 8)
session_start();

// Contrôle de saisie : les 3 champs doivent exister et ne pas être vides
// isset sur $_POST (vu dans le slide 76), opérateur logique ET (vu dans le slide 66)
if (isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['points'])
    && trim($_POST['nom']) !== "" && trim($_POST['prenom']) !== "" && is_numeric($_POST['points'])) {

    // Créer le tableau associatif de la nouvelle personne (vu dans le slide 64)
    // Les valeurs viennent de $_POST (vu dans le slide 76) ; (int) convertit les points en nombre entier
    $nouvellePersonne = array(
        "nom"    => $_POST['nom'],
        "prenom" => $_POST['prenom'],
        "points" => (int)$_POST['points']
    );

    // Ajouter la personne à la fin du tableau de session avec [] (ajout dans un tableau, vu dans le slide 63)
    $_SESSION['persons'][] = $nouvellePersonne;
}

// Redirection vers index.php (TP6 partie 2, slide 8) ; exit arrête le script juste après
header('Location: index.php');
exit;
// Pas de balise fermante : évite les espaces parasites qui bloquent header()
