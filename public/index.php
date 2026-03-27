<?php
# Stagiaire/Michael/mvc-19/public/index.php

/* 
Chargement une seule fois 
et qui arrête 
le script en cas d'échec 
*/
require_once "../config.php";

// choix de la variable GET

// si il n'existe pas la variable GET 'p'
if(!isset($_GET['p'])){
    // appel de l'accueil
    include RACINE."/view/index.php";

}elseif(in_array($_GET['p'],PAGE)){
    // appel des autres pages
    include RACINE."/view/".$_GET['p'].".php";
}else{
    // 404
    include RACINE."/view/404.php";
}
