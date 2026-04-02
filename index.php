<?php

$page = $_GET["page"] ?? "home";

switch($page){
    case "home":
        include "views/home.phtml";
        break;

    case "onas":
        include "views/onas.phtml";
        break;
    
    default :
        echo "404: <h2>Stranka neexistuje!!!</h2>";
        echo "<a href='index.php'>Home</a>";
        break;
}