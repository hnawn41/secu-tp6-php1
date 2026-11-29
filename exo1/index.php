<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
<?php
    /* Slide 58 : le script PHP commence par <?php et se termine par "?>" (il est placé dans le HTML)
    // Slide 59 : les commentaires avec // (une ligne) et chaque instruction finit par ;

    // Slide 64 : tableau associatif, la clé = le nom de l'étudiant, la valeur = sa moyenne
    // Slide 60 : les valeurs sont des entiers (9, 7, 13) et un réel (15.5) */
    $etudiantsNote = array('JOHN'=>9, 'BOB'=>15.5, 'RAYANE'=>7, 'ROSIE'=>13);

    // Slide 71 : déclaration d'une fonction avec un paramètre et un retour (return)
    function estAdmissible($note){
        // Slide 66 : opérateur relationnel >= , le résultat est un booléen (slide 60)
        return $note >= 10;
    }
?>
    <!-- table1 avec border=1 comme demandé dans l'énoncé -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
<?php
    // Slide 69 : boucle foreach sur un tableau associatif (clé => valeur)
    foreach ($etudiantsNote as $etudiant => $note) {

        // Slide 67 : condition if / else
        // On appelle la fonction estAdmissible (slide 71) pour chaque étudiant
        if (estAdmissible($note)) {
            $couleur = "rgb(136,248,136)"; // vert
        } else {
            $couleur = "rgb(251,173,173)"; // rouge
        }

        // Slide 26 et 27 : echo sert à générer du HTML depuis PHP
        // Slide 61 : avec des guillemets doubles la variable $couleur est remplacée par sa valeur
        // Slide 60 : le point (.) sert à concaténer
        echo "<tr class='row' style='background-color: $couleur;'>";
        echo "<td class='etud'>".$etudiant."</td>";
        echo "<td class='note' style='background-color: $couleur;'>".$note."</td>";
        echo "</tr>";
    }
?>
    </table>
</body>
</html>