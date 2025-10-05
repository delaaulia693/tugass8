<?php
// Kalkulator dengan eval() → langsung evaluasi ekspresi
if (isset($_POST['ekspresi'])) {
    $ekspresi = $_POST['ekspresi'];
    $hasil = @eval("return ($ekspresi);");
    echo "<h3>Hasil: $hasil</h3>";
}
?>

<form method="post">
    <input type="text" name="ekspresi" placeholder="Contoh: 5+3*2" required>
    <button type="submit">Hitung</button>
</form>
