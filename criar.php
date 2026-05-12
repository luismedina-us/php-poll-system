<?php

require __DIR__."/template.php";
require __DIR__."/lib.php";

render("create", [
    "title" => "Create poll",
    "hero" => "Create a poll",
    "heroLead" => "Create a new poll for your website",
    "withWidget" => false,
]);