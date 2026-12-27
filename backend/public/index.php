<?php

declare(strict_types=1);

define("BASE_PATH", dirname(__DIR__));

require BASE_PATH . "/vendor/autoload.php";

$dados = [
  "Esther Lewis",
  "Florence Reynolds",
  "Alex Miller"
];

echo json_encode($dados);
