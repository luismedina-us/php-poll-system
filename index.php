<?php

require __DIR__."/template.php";
require __DIR__."/lib.php";

$data = get_current_poll();

render("home", [
    "title" => "Home",
    "hero" => "Welcome",
    "heroLead" => "Your source for the latest news",
    "data" => $data,
    "withWidget" => true,
]);