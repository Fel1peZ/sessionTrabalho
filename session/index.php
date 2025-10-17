<?php

session_start();

$erro = "";
if ($_GET['e'] == 1) {
    $erro = "sessão já criada";
}
require_once("/model/Pessoa.php");


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Session</title>
    <div>
    <h1>Session</h1>
    </div>
    
</head>
<body>
    
<div class="row mt-3 justify-content-center">

    <div class="col-3">
        <a href="view/criar.php" class="btn btn-success">Criar objeto sessão</a>
    </div>

    <div class="col-3">
        <a href="view/alterar.php" class="btn btn-primary">Mudar objeto sessão</a>
    </div>

    <div class="col-3">
        <a href="view/excluir.php" class="btn btn-danger">Remover objeto sessão</a>
    </div>

</div>

<div class="row mt-3 justify-content-center">

    <div class="col-6">
   
    <?=  print_r($_SESSION['obj'])  ?>

    </div>
    
    <div class="col-6">
        <?php if($erro){?>
        <div id="msgErro" class="alert alert-danger"><?= $erro ?></div>
            <?php }?>
    </div>
</div>

</body>
</html>