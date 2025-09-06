<?php

include "includes/functions.php";


$module = isset($_GET['module']) ? $_GET['module'] : 'home';


$path = "modules/" . $module . ".php";

if (file_exists($path)) {
    include $path;
} else {
    echo "<h2>Module not found!</h2>";
}


showMenu();
?>
