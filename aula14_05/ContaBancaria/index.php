<?php
require "ContaBancaria.php";

$ContaLuis = new ContaBancaria ("Luis", 100);

$ContaLuis-> mostrarSaldo();

$ContaLuis-> depositar (200);

$ContaLuis-> mostrarSaldo();

$ContaLuis -> sacar (50);

$ContaLuis-> mostrarSaldo();

$ContaLuis -> mudarSaldo (100000);

$ContaLuis-> mostrarSaldo();

$ContaLuis-> depositar (-2000);


$ContaLuis-> mostrarSaldo();

$ContaLuis -> sacar (2000000);

$ContaLuis-> mostrarSaldo();


?>