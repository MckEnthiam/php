<?php
// En-tête commun. $titre peut être défini par la page appelante.
$titre = $titre ?? 'Médiathèque IPNET';

// Page courante, pour mettre en évidence le lien actif du menu.
$pageCourante = basename($_SERVER['SCRIPT_NAME'] ?? '');
if ($pageCourante === 'detail.php') {
    $pageCourante = 'catalogue.php';
}

$liensMenu = [
    'index.php'     => 'Accueil',
    'catalogue.php' => 'Catalogue',
    'apropos.php'   => 'À propos',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?> | Médiathèque IPNET</title>
    <link rel="icon" type="image/png" href="images/logo-ipnet.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="barre-haute">
    <span>La Médiathèque de IPNet Institute of Technology</span>
</div>
<header class="entete">
    <a class="logo" href="index.php">
        <img src="images/logo-ipnet.png" alt="IPNet Institute of Technology" width="230" height="80">
    </a>
    <nav class="menu" aria-label="Navigation principale">
        <?php foreach ($liensMenu as $fichier => $libelle): ?>
            <a href="<?= $fichier ?>"<?= $fichier === $pageCourante ? ' class="actif" aria-current="page"' : '' ?>><?= $libelle ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main>
