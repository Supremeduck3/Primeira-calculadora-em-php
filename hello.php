<?php
while (true) {
    $operação = readline("Selecione sua operação (+, -, *, /): ");
    $numero1 = (float) readline("Adicione seu número 1: ");
    $numero2 = (float) readline("Adicione seu número 2: ");

    
    if ($operação == "-") {
        $resultado = $numero1 - $numero2;
    } elseif ($operação == "+") {
        $resultado = $numero1 + $numero2;
    } elseif ($operação == "*") {
        $resultado = $numero1 * $numero2;
    } elseif ($operação == "/") {
        if ($numero2 == 0) {
            echo "Erro: divisão por zero!\n";
            continue;
        }
        $resultado = $numero1 / $numero2;
    } else {
        echo "Operação inválida!\n";
        continue;
    }

    echo "Resultado: $resultado\n";

    $opção = strtolower(readline("Deseja sair? (s/n): "));
    if ($opção == "s") {
        echo "Encerrando calculadora...\n";
        break;
    }
}
