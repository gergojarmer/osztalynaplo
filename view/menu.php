<nav>
    <a href="index.php">Teljes névsor</a>

    <?php foreach (DATA['classes'] as $class): ?>
        | <a href="index.php?class=<?= urlencode($class) ?>">
            <?= htmlspecialchars($class) ?>
        </a>
    <?php endforeach; ?>
</nav>

<hr>
