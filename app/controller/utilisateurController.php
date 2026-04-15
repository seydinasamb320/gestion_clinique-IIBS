<?php


    function printAll(){
            $result = getAll();  //model
            require_once "./app/view/user/list.php"; //view
    }

    function create(){
         $roles = getAllR();
         require_once "./app/view/user/add.php"; //view
    }

    function remove($id){
        delete($id); //model
        header('location:index.php'); //view
    }

    function save(){
        extract($_POST);
        add($nom, $prenom, $tel, $email, $id_role); //model
        header('location:index.php'); //view
    }

    function edit($id){
       $roles = getAllR();
       $user =  getById($id); //model
       require_once "./app/view/user/edit.php"; //view
    }

    function updateUser(){
        extract($_POST);
        update($id, $nom, $prenom, $tel, $email, $id_role); //model
        header('location:index.php'); //view
    }


?>