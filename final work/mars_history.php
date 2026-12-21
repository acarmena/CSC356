<?php require 'mars_shared.php';
heading('Flight log'); ?>
<main><small>ARES BASE / RECORDS</small>
    <h1>Flight log</h1>
    <link rel="stylesheet" href="marshq.css">
    <a href="mars_delivery.php">+ Plan another delivery</a>
    <?php
    // Show newest saves first, escaping stored text when building HTML.
    try {
        $rows = database()->query('SELECT * FROM manifests ORDER BY id DESC LIMIT 30')->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows)
            echo '<p>No deliveries saved yet.</p>';
        foreach ($rows as $row): ?>
            <article><small>RUN #<?= (int) $row['id'] ?> / <?= escape($row['created_at']) ?></small>
                <h2><?= escape($row['destination']) ?> · <?= (int) $row['kg'] ?> kg</h2>
                <?= escape($row['cargo']) ?>
            </article>
        <?php endforeach;
    } catch (PDOException $e) {
        echo '<p role="alert">Flight log unavailable. Check MySQL and import mars_schema.sql.</p>';
    } ?>
</main>
</body>

</html>