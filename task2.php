<form method="POST">
    <p>ФИО: <input type="text" name="fio"></p>
    <p>Возраст: <input type="number" name="age"></p>
    <p>Любимый язык программирования:
        <select name="lang">
            <option value="PHP">PHP</option>
            <option value="Python">Python</option>
            <option value="JavaScript">JavaScript</option>
            <option value="C++">C++</option>
        </select>
    </p>
    <p><input type="checkbox" name="agree"> Согласен на обработку данных</p>
    <button type="submit">Отправить</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fio = trim($_POST['fio'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $lang = $_POST['lang'] ?? '';

    if ($fio == '' || $age < 14) {
        echo "<p style='color:red'>Ошибка: заполните ФИО и укажите возраст не менее 14 лет.</p>";
    } elseif (!isset($_POST['agree'])) {
        echo "<p style='color:red'>Без согласия анкета не принимается.</p>";
    } else {
        echo "<div>";
        echo "<h3>Анкета принята!</h3>";
        echo "<p>Имя: " . htmlspecialchars($fio) . "</p>";
        echo "<p>Возраст: " . htmlspecialchars($age) . "</p>";
        echo "<p>Любимый язык: " . htmlspecialchars($lang) . "</p>";
        if ($lang == 'PHP') {
            echo "<p>Отличный выбор!</p>";
        }
        echo "</div>";
    }
}
?>