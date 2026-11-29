<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
<?php
    /* Slide 58 : le script PHP commence par <?php et se termine par ?> (il est placé dans le HTML)
    

    Slide 64 : tableau associatif, la clé = le nom du serveur
    La valeur de chaque case est elle aussi un tableau associatif (cpu, ram, status)
    status : "1" pour online et "0" pour offline */
    $serveurs = array(
        'api-01'   => array('cpu'=>45, 'ram'=>60, 'status'=>"1"),
        'api-02'   => array('cpu'=>92, 'ram'=>78, 'status'=>"1"),
        'db-prod'  => array('cpu'=>70, 'ram'=>95, 'status'=>"1"),
        'web-01'   => array('cpu'=>30, 'ram'=>40, 'status'=>"1"),
        'web-02'   => array('cpu'=>55, 'ram'=>65, 'status'=>"0"),
        'cache-01' => array('cpu'=>88, 'ram'=>92, 'status'=>"1")
    );

    // Slide 60 : initialisation des variables pour le résumé (entiers, chaîne de caractères)
    $totalOnline = 0;
    $sommeScores = 0;
    $meilleurNom = "";
    $meilleurScore = -1;
?>
    <!-- table1 avec border=1 comme demandé dans l'énoncé -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
<?php
    // Slide 69 : boucle foreach sur un tableau associatif (clé => valeur)
    foreach ($serveurs as $nom => $infos) {

        // Slide 64 : accès au contenu du tableau avec la clé
        $cpu = $infos['cpu'];
        $ram = $infos['ram'];

        // Slide 66 : opérateurs arithmétiques, score = 100 - (cpu+ram)/2
        $score = 100 - ($cpu + $ram) / 2;

        // Slide 67 : condition if / else
        // Slide 66 : opérateur == pour comparer le status à "1"
        if ($infos['status'] == "1") {
            $statusTexte = "online";
            $totalOnline++; // Slide 66 : incrémentation de 1
        } else {
            $statusTexte = "offline";
        }

        // Slide 66 : opérateurs relationnels (>) et logique OU (||)
        // Critique si cpu>85 ou ram>90
        $critique = ($cpu > 85 || $ram > 90);

        // Slide 67 : condition if / elseif / else pour trouver l'état
        if ($critique) {
            $etat = "CRITIQUE";
        } elseif ($score >= 50) {
            $etat = "OK";
        } else {
            $etat = "ATTENTION";
        }

        // Slide 67 : if / elseif / else pour la couleur de fond de la ligne
        // (offline en premier, ensuite critique, ensuite le score)
        if ($statusTexte == "offline") {
            $couleur = "rgb(200,200,200)"; // gris
        } elseif ($critique) {
            $couleur = "rgb(255,180,180)"; // rouge
        } elseif ($score >= 50) {
            $couleur = "rgb(180,255,180)"; // vert
        } else {
            $couleur = "rgb(255,220,150)"; // orange
        }

        // Pour le résumé : somme des scores et recherche du meilleur score
        $sommeScores = $sommeScores + $score;
        if ($score > $meilleurScore) {
            $meilleurScore = $score;
            $meilleurNom = $nom;
        }

        // Slide 26 et 27 : echo sert à générer du HTML depuis PHP
        // Slide 61 : avec des guillemets doubles la variable $couleur est remplacée par sa valeur
        // Slide 60 : le point (.) sert à concaténer
        echo "<tr class='row' style='background-color: $couleur;'>";
        echo "<td class='serveur'>".$nom."</td>";
        echo "<td class='cpu'>".$cpu."</td>";
        echo "<td class='ram'>".$ram."</td>";
        echo "<td class='status'>".$statusTexte."</td>";
        echo "<td class='score'>".$score."</td>";
        echo "<td class='etat'>".$etat."</td>";
        echo "</tr>";
    }

    // Slide 65 : count() donne le nombre de serveurs, pour calculer la moyenne

    $moyenne = $sommeScores / count($serveurs);
?>
    </table>

    <h3>Résumé</h3>
    <!-- Slide 27 et 58 : PHP mélangé avec du HTML, echo affiche la valeur des variables -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyenne; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom." (".$meilleurScore.")"; ?></span></p>
</body>
</html>