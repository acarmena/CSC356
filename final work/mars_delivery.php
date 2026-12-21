<?php
require 'mars_shared.php';
// One catalog drives both the browser preview and server verification.
$items = json_decode(file_get_contents(__DIR__ . '/mars_cargo.json'), true, 512, JSON_THROW_ON_ERROR);
$limit = 120;
$bases = ['Gale Station', 'Hellas Lab', 'Olympus Ridge'];
$base = $_POST['base'] ?? $bases[0];
$_SESSION['key'] ??= bin2hex(random_bytes(16));
$error = '';
$total = 0;
$packed = [];
foreach ($items as $name => $weight) {
    // Numeric field names avoid differences in how PHP handles spaces.
    $i = count($counts ?? []);
    $quantity = filter_var(
        $_POST['qty'][$i] ?? 0,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 20]]
    );
    if ($quantity === false)
        $error = 'Enter whole quantities from 0 to 20.';
    $counts[] = (int) $quantity;
    $total += $quantity * $weight;
    if ($quantity)
        $packed[] = "$quantity × $name";
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reject stale forms and unknown routes before attempting a database write.
    if (($_POST['key'] ?? '') !== $_SESSION['key'])
        $error = 'Form expired. Review and retry.';
    elseif (!in_array($base, $bases, true))
        $error = 'Choose a listed destination.';
    elseif (!$error && (!$total || $total > $limit))
        $error = 'Pack between 1 and 120 kg.';
    if (!$error) {
        try {
            $query = database()->prepare('INSERT INTO manifests(destination,cargo,kg) VALUES (?,?,?)');
            $query->execute([$base, implode(', ', $packed), $total]);
            // Rotate the token and redirect so refresh cannot repeat the insert.
            unset($_SESSION['key']);
            header('Location: mars_history.php', true, 303);
            exit;
        } catch (PDOException $e) {
            $error = 'Save failed. Check MySQL and import mars_schema.sql, then retry.';
        }
    }
}
heading('Load Delivery');
?>
<main><small>ROVER 01 / DISPATCH</small>
    <h1>Load planner</h1>
    <link rel="stylesheet" href="marshq.css">
    <a href="mars_delivery.php"></a>
    <?php if ($error): ?>
        <p role="alert"><?= escape($error) ?></p><?php endif ?>
    <form method="post"><input type="hidden" name="key" value="<?= $_SESSION['key'] ?>">
        <section>
            <h2>Supplies</h2>
            <?php foreach (array_keys($items) as $i => $name): ?>
                <label class="row"><?= escape($name) ?><span><?= $items[$name] ?> kg each</span>
                    <input type="number" name="qty[<?= $i ?>]" data-kg="<?= $items[$name] ?>" min="0" max="20" required
                        value="<?= $counts[$i] ?>"></label>
            <?php endforeach ?>
        </section>
        <aside><label>Destination<select name="base">
                    <?php foreach ($bases as $route): ?>
                        <option <?= $base === $route ? 'selected' : '' ?>><?= escape($route) ?></option>
                    <?php endforeach ?>
                </select></label>
            <h2>Payload</h2><output aria-live="polite"><?= $total ?> kg</output>
            <progress max="<?= $limit ?>" value="<?= min($limit, $total) ?>"></progress>
            <p id="status">120 kg capacity</p>
            <button>Save manifest →</button><button type="reset">Clear load</button>
        </aside>
    </form>
</main>
<script src="jquery.min.js"></script>
<script src="mars_delivery.js"></script>
</body>

</html>