<?php

require "models/Produto.php";
class ProdutoCOntroller {
    public function mostrar (){
        $produto = new Produto ("Mouse",100);
        require "views/produto.php";
    }
}

?>