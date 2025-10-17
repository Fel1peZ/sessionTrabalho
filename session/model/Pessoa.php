<?php 


class Pessoa{

    private $id;
    private $nome;
    private $idade;
    private $tipo;


	function getId(){
		return $this->id;
	}
	function setId($id){
		$this->id=$id;
	}
	function getNome(){
		return $this->nome;
	}
	function setNome($nome){
		$this->nome=$nome;
	}
	function getIdade(){
		return $this->idade;
	}
	function setIdade($idade){
		$this->idade=$idade;
	}
    function getTipo(){
		return $this->$tipo;
	}
	function setTipo($tipo){
		$this->tipo=$tipo;
	}

}