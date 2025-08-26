<?php
$user = $_GET["user"];
$com = filter_input(INPUT_GET, "com", FILTER_VALIDATE_FLOAT);
$vip = $_GET["vip"];
if ($com==false) {
$mensagem = "ERRO: Valores inválidos!!!";
} else {
    if($vip==false){
    $valor = $com;
    $mensagem = "<p> nome=>" . $_GET["user"] . "</p>" .
                "<p> valor da compra=>" . $_GET["com"] . "</p>" .
                "O valor a ser pago é R$ " .$valor;
} else {
    $valor = ($com-((10 * $com)/100));
    $mensagem = "<p> nome=>" . $_GET["user"] . "</p>" .
                "<p> valor da compra=>" . $_GET["com"] . "</p>" .
                "O valor a ser pago é R$ " .$valor;
}


}
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pagamento</title>
    <link rel="stylesheet" href="./../css/style.css">
</head>
<body>
    <h1>pagamento:</h1>
    <div id="resultado">
 
     <?= $mensagem; ?>
 
    </div>
 
</body>
</html>