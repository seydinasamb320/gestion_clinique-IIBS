<?php


  function addR($libelle){
    global $connexion;
      $sql ="INSERT INTO role values(null,'$libelle')";
      mysqli_query($connexion,$sql);
  }

  function updateR($id, $libelle){
    global $connexion;
      $sql ="UPDATE role set libelle = '$libelle' where id = $id  ";
      mysqli_query($connexion,$sql);
  }

  function getAllR(){
    global $connexion;
      $sql = "SELECT * FROM role";
      $result = mysqli_query($connexion,$sql);
      return $result;
  }

  function deleteR($id){
    global $connexion;
     $sql ="DELETE FROM role where id = $id";
     mysqli_query($connexion,$sql);
  }

  function getByIdR($id){
    global $connexion;
     $sql ="SELECT * from role where id = $id";
     $result = mysqli_query($connexion,$sql);
     return $result;
  }
?>