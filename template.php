<?php

// [nome,idade] => extract => $nome e idade

function render($view,$vars = []){
    extract($vars);
    //Header --> Cabecalho
    require __DIR__ . "/partials/head.php";
    // Mid --> Miolo do site
    require __DIR__ . "/views/". $view . ".php";
    // footer --> Rodape
    require __DIR__ . "/partials/footer.php";
}