<?php
// Kalkulator dengan Function
function hitung($a, $b, $op) {
    switch ($op) {
        case '+': return $a + $b;
        case '-': return $a - $b;
        case '*': return $a * $b;
        case '/': return ($b != 0) ? $a / $b : "Error: Pembagian dengan 0";
        default: return "Operator tidak valid";
    }
}

if (isset($_POST['angka1'], $_POST['angka2'], $_POST['operator'])) {
    $hasil = hitung((float)$_POST['angka1'], (float)$_POST['angka2'], $_POST['operator']);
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
