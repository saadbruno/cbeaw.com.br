<?php 

require_once "lib/functions.php";

include_once "controller/index.php";

// se não tivermos segmentos, vamos pra home
if (empty($segments)) {
    include_once "controller/home.php";
}