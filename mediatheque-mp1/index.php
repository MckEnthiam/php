<?php
// Page d'accueil.

declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';
require __DIR__ . '/data/livres.php'; // Définit le tableau $livres.

$titre = 'Accueil';

// Calculs faits en PHP à partir du tableau $livres.
$nombreLivres      = count($livres);
$nombreDisponibles = compterLivresDisponibles($livres);

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-contenu">
        <h1>Bienvenue à la Médiathèque IPNET</h1>
        <p>Consultez notre catalogue, filtrez les livres par catégorie et découvrez le détail de chaque ouvrage.</p>
        <a class="bouton" href="catalogue.php">Voir le catalogue</a>
    </div>
</section>

<section class="section section-claire">
    <div class="conteneur">
        <h2 class="titre-section">La médiathèque en chiffres</h2>
        <p class="statistiques">
            Le catalogue compte <strong><?= $nombreLivres ?></strong> livres,
            dont <strong><?= $nombreDisponibles ?></strong> disponibles.
        </p>

        <div class="chiffres">
            <div class="chiffre">
                <span class="chiffre-valeur"><?= $nombreLivres ?></span>
                <span class="chiffre-libelle">Livres au catalogue</span>
            </div>
            <div class="chiffre">
                <span class="chiffre-valeur"><?= $nombreDisponibles ?></span>
                <span class="chiffre-libelle">Livres disponibles</span>
            </div>
            <div class="chiffre">
                <span class="chiffre-valeur"><?= $nombreLivres - $nombreDisponibles ?></span>
                <span class="chiffre-libelle">Livres empruntés</span>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
