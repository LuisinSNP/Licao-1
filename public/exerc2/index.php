<?php

include "cabecalho.php";

$imagem = "filme.png";

$filme = "";
$genero = "";
$mensagem = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $filme = $_POST["filme"];
    $genero = $_POST["genero"];

    
    if ($genero == "terror") {
        $mensagem = "<p style='color:red;'>O filme <strong>$filme</strong> é do gênero $genero.</p>";
    } elseif ($genero == "comédia") {
        $mensagem = "<p style='color:green;'>O filme <strong>$filme</strong> é do gênero $genero.</p>";
    } else {
        $mensagem = "<p>O filme <strong>$filme</strong> é do gênero $genero.</p>";
    }
}
?>


<form method="post" action="index.php">
    <label>Nome do Filme:</label><br>
    <input type="text" name="filme" required><br><br>

    <label>Gênero:</label><br>
    <input type="text" name="genero" required><br><br>

    <button type="submit">Cadastrar</button>
</form>


<?php echo $mensagem; ?>

<?php

include "rodape.php";
?>
