<?php

class ContaBancaria {
    private $titular;
    private $saldo;

    public function __construct ($titularConta, $saldoInicial =0) {
        $this->titular = $titularConta;
        $this->saldo = $saldoInicial;
    }

    public function depositar ($valor) {
        if ($valor <=0){
            echo "Valor inválido de depósito. <br>";
            return;
        }

        $this->saldo = $this->saldo + $valor;
        echo "Deposito efetuado com sucesso! <br>";
    }

    public function sacar ($valor){
         if ($valor <=0){
            echo "Valor inválido de saque. <br>";
            return;
        }

        // validar se tem o valor na conta

          if ($this->saldo < $valor) {
            echo "Saldo insuficiente.<br>";
            return;
        }

        $this->saldo = $this->saldo - $valor;
    }

    public function mostrarSaldo() {
    echo "O seu saldo é: " . $this->saldo . "<br>";
}

    public function mudarSaldo ($valor){
        $this->saldo =$valor;
    }
}

?>
