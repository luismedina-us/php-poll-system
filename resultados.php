<?php

require __DIR__."/template.php";
require __DIR__."/lib.php";

$data = get_current_poll();

render("results", [
    "title" => "Poll Results",
    "hero" => "Poll Results",
    "heroLead" => "See poll results and percentages",
    "data" => $data,
    "withWidget" => false,
]);