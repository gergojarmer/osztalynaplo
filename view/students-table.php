<table>
    <tr>
        <th>ID</th>
        <th>Vezetéknév</th>
        <th>Keresztnév</th>
        <th>Nem</th>
        <th>Osztály</th>
    </tr>

    <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s->id ?></td>
            <td>
            <?php
            $query = [];

            if (isset($_GET['class'])) {
                $query['class'] = $_GET['class'];
            }

            $query['student'] = $s->id;
            ?>

            <a href="index.php?<?= http_build_query($query) ?>">
                <?= htmlspecialchars($s->lastname) ?>
            </a>
            </td>
            <td><?= htmlspecialchars($s->firstname) ?></td>
            <td><?= htmlspecialchars($s->gender) ?></td>
            <td><?= htmlspecialchars($s->className) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
