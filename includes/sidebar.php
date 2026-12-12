<?php
// includes/sidebar.php - rail numéroté commun (nécessite navigation.php + icons.php)
$startedHere = !isset($currentFile);
if ($startedHere) {
    require_once __DIR__ . '/navigation.php';
}
require_once __DIR__ . '/icons.php';

$railIndex = 0;
?>
<aside class="rail" id="appSidebar" aria-label="Navigation <?php echo htmlspecialchars($roleInfo['espace']); ?>">
    <a class="rail-marque" href="<?php echo htmlspecialchars($roleHome); ?>">
        <img class="logo-img" src="../../images/Sellio%20-%20Copy%20-%20Copy.png" alt="Sellio">
        <span class="tampon tampon--sm tampon--encre"><?php echo htmlspecialchars($roleInfo['espace']); ?></span>
    </a>

    <nav class="rail-nav" aria-label="Navigation principale">
        <?php foreach ($navGroups as $groupLabel => $groupItems) { ?>
            <div class="rail-groupe">
                <p class="rail-groupe-label"><?php echo htmlspecialchars($groupLabel); ?></p>
                <?php foreach ($groupItems as $item) {
                    $railIndex++;
                    $isActive = in_array($currentFile, $item['match']);
                ?>
                    <a class="rail-lien<?php echo $isActive ? ' is-active' : ''; ?>" href="<?php echo htmlspecialchars($item['url']); ?>"<?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                        <span class="idx"><?php echo str_pad($railIndex, 2, '0', STR_PAD_LEFT); ?></span>
                        <span><?php echo htmlspecialchars($item['label']); ?></span>
                    </a>
                <?php } ?>
            </div>
        <?php } ?>
    </nav>

    <div class="rail-pied">
        <div class="rail-user">
            <span class="avatar" aria-hidden="true"><?php echo htmlspecialchars($sellioInitials); ?></span>
            <div>
                <div class="rail-user-nom"><?php echo htmlspecialchars($userNom); ?></div>
                <div class="rail-user-role"><?php echo htmlspecialchars($roleInfo['label']); ?></div>
            </div>
        </div>
        <a class="rail-deconnexion" href="../../controllers/logout.php">
            <span>Déconnexion</span><span aria-hidden="true">→</span>
        </a>
    </div>
</aside>
<div class="rail-overlay" id="sidebarOverlay" aria-hidden="true"></div>
