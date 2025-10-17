<?php


include_once("criarobjeto.php");
session_start();

$objeto  = criarObjeto();



if(!isset($_SESSION['obj'])){
        $_SESSION['objeto'] = $objeto;    
        header("location: ../index.php");
}else{
    header("location: ../index.php?e=1");
}