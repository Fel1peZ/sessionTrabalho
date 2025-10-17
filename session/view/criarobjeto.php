<?php

require_once("/model/Pessoa.php");
function criarObjeto(){

$objarray = ["Professor","Aluno","Personagem","Usuario","Participante"];

$objnome = $objarray[array_rand($objarray,1)];

$ids     = range(1, 100); 
$nomes   = ["Ana", "Bruno", "Carlos", "Daniela", "Eduardo", "Fernanda", "Gustavo", "Helena", "Igor", "Juliana"];
$idades  = range(18, 60); 

$id     = $ids[array_rand($ids)];
$nome   = $nomes[array_rand($nomes)];
$idade  = $idades[array_rand($idades)];

$pessoa = new Pessoa;
$pessoa->setId($id);
$pessoa->setNome($nome);
$pessoa->setIdade($idade);
$pessoa->setTipo($objnome);

return $pessoa;

}