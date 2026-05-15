<?php
Class Pessoa {
    private $nome;
    private $idade;

    public function __construct ($nome,$idade){
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function apresentar () {
        echo "Oi, meu nome é: " . $this->nome . " e minha idade é: " . $this->idade;


    }

}

?>