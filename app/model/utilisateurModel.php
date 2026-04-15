<?php

    function add($nom, $prenom, $tel, $email, $id_role){
        global $connexion;
        $sql ="INSERT INTO utilisateur values(null,'$nom','$prenom','$tel','$email',$id_role)";
        mysqli_query($connexion,$sql);
    }

    function update($id, $nom, $prenom, $tel, $email, $id_role){
         global $connexion;
        $sql ="UPDATE utilisateur set nom = '$nom', prenom = '$prenom',
        email = '$email', tel = '$tel', id_role=$id_role where id = $id  ";
        mysqli_query($connexion,$sql);
    }

    function getAll(){
         global $connexion;
        $sql = "SELECT u.*,r.libelle  FROM utilisateur u join role r on u.id_role= r.id";
        $result = mysqli_query($connexion,$sql);
        return $result;
    }

    function delete($id){
         global $connexion;
        $sql ="DELETE FROM utilisateur where id = $id";
        mysqli_query($connexion,$sql);
    }

    function getById($id){
         global $connexion;
        $sql ="SELECT * from utilisateur where id = $id";
        $result = mysqli_query($connexion,$sql);
        return  mysqli_fetch_assoc($result);;
    }

?>