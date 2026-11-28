<?php
header('Content-Type: application/json; charset=utf-8');

$result = "";

if (isset($_GET["a"], $_GET["b"], $_GET["op"])) {
    $v1 = (float) $_GET["a"];
    $v2 = (float) $_GET["b"];
    $op = $_GET["op"];

    switch ($op) {
        case "+":
            $result = $v1 + $v2;
            break;

        case "-":
            $result = $v1 - $v2;
            break;

        case "*":
            $result = $v1 * $v2;
            break;

        case "/":
            if ($v2 == 0) {
                $result = "Não é possível dividir por zero.";
            } else {
                $result = $v1 / $v2;
            }
            break;

        default:
            $result = "Operador inválido";
    }
} else {
    $result = "Parâmetros incompletos.";
}

echo json_encode(["resultado" => $result]);
