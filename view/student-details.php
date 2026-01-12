<h2>
    <?= htmlspecialchars($selectedStudent->lastname . ' ' . $selectedStudent->firstname) ?>
</h2>

<ul>
    <?php foreach ($selectedStudent->grades as $subject => $grades): ?>
        <li>
            <strong><?= htmlspecialchars($subject) ?>:</strong>

            <?php if (empty($grades)): ?>
                nincs jegy
            <?php else: ?>
                <?= implode(', ', $grades) ?>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
