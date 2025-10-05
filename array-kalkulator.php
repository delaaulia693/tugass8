<?php
// Kalkulator dengan Array
if (isset($_POST['angka1'], $_POST['angka2'], $_POST['operator'])) {
    $a = (float) $_POST['angka1'];
    $b = (float) $_POST['angka2'];
    $op = $_POST['operator'];

    $operasi = [
        '+' => $a + $b,
        '-' => $a - $b,
        '*' => $a * $b,
        '/' => ($b != 0) ? $a / $b : "Error: Pembagian dengan 0"
    ];

    echo "<h3>Hasil: {$operasi[$op]}</h3>";
}
?>

<form method="post">
    <input type="number" name="angka1" step="any" placeholder="Angka pertama" required>
    <select name="operator">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select>
    <input type="number" name="angka2" step="any" placeholder="Angka kedua" required>
    <button type="submit">Hitung</button>
</form>
