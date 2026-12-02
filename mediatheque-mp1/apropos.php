<?php
// Page « À propos ».

declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';

$titre = 'À propos';

require __DIR__ . '/includes/header.php';
?>

<section class="conteneur page page-texte">
    <h1>À propos de la Médiathèque IPNET</h1>

    <p>
        La Médiathèque IPNET met à disposition de ses lecteurs une collection
        de livres couvrant la jeunesse, la littérature, les sciences, l'histoire
        et l'informatique.
    </p>
    <p>
        Ce catalogue est un premier site web dynamique : les données sont
        stockées dans un tableau PHP, sans base de données pour le moment.
    </p>

    <p class="date-jour">Nous sommes le <strong><?= htmlspecialchars(dateDuJour(), ENT_QUOTES, 'UTF-8') ?></strong>.</p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
