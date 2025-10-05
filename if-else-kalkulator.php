<?php
// Kalkulator dengan If-Else
if (isset($_POST['angka1'], $_POST['angka2'], $_POST['operator'])) {
    $a = (float) $_POST['angka1'];
    $b = (float) $_POST['angka2'];
    $op = $_POST['operator'];
    $hasil = "";

    if ($op == "+") {
        $hasil = $a + $b;
    } elseif ($op == "-") {
        $hasil = $a - $b;
    } elseif ($op == "*") {
        $hasil = $a * $b;
    } elseif ($op == "/") {
        $hasil = ($b != 0) ? $a / $b : "Error: Pembagian dengan 0";
    } else {
        $hasil = "Operator tidak valid";
    }

    echo "<h3>Hasil: $hasil</h3>";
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
