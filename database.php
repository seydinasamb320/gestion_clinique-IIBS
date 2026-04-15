<?php

$serveur="localhost";
$port = "3306";
$user="root";
$pwd="";
$dbname="gestion_clinique";
            
$connexion = mysqli_connect($serveur, $user, $pwd, $dbname, $port);


if(!$connexion){
    echo "Erreur de connexion";
}else{
  // echo "succes";
}

