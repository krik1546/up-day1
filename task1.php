<form method="GET">
    <select name="n">
        <?php for ($i = 2; $i <= 9; $i++): ?>
            <option value="<?= $i ?>"><?= $i ?></option>
        <?php endfor; ?>
    </select>
    <button type="submit">Показать</button>
</form>

<?php
if (isset($_GET['n'])) {
    $n = (int)$_GET['n'];
    echo "<h3>Таблица умножения на $n</h3>";
    echo "<table border='1'>";
    for ($i = 1; $i <= 10; $i++) {
        $res = $n * $i;
        $style = ($res % 2 == 0) ? " style='background:#f0f0f0'" : "";
        echo "<tr$style><td>$n x $i</td><td>$res</td></tr>";
    }
    echo "</table>";
} else {
    echo "Выберите число и нажмите \"Показать\".";
}
?>