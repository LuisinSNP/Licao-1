<?php
echo "<h2>Tabuada</h2>";

echo "<form method='post'>";
echo "Digite um número: <input type='number' name='numero'>";
echo "<input type='submit' value='Gerar'>";
echo "</form>";

if (isset($_POST["numero"])) {
    $numero = $_POST["numero"];
    echo "<h3>Tabuada do $numero</h3>";

    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        echo "$numero x $i = $resultado <br>";
}
}
?>