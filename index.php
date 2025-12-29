<?php

require_once "Fatorial.php";
require_once "AnaliseCombinatoria.php";
require_once "Anagrama.php";
require_once "Form.php";

use app\AnaliseCombinatoria;
use app\Form;

ini_set('display_errors', E_ALL);

$form = new Form();

$tipo = $form->tipo;
$combinacoes = $form->combinacoes;
$valor = $form->valor;

if ($tipo && $valor) {
    try {
        $resultado = AnaliseCombinatoria::chamar($tipo, [$valor, $combinacoes]);
    } catch (\Error $e) {
        $_SESSION['error'] = $e->getMessage();
    }
}

require_once "view.php";
