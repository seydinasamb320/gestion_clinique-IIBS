<?php

require_once "database.php";
require_once "./app/model/roleModel.php";
require_once "./app/controller/roleController.php";
require_once "./app/model/utilisateurModel.php";
require_once "./app/controller/utilisateurController.php";



    require_once 'navbar.php';
    if( isset($_GET['action']) && !empty($_GET['action'])) {
        //USER
        if($_GET['action'] == "listUser"){
            printAll(); //controller
        }
        if($_GET['action'] == "addUser"){
            create(); //controller
        }
        if($_GET['action'] == "saveUser"){
            save();//controller
        }
        if($_GET['action'] == "deleteUser"){
            $id = $_GET['id'];
            remove($id) ;   //controller
        }
        if($_GET['action'] == "editUser"){
            $id = $_GET['id'];
            edit($id); //controller
        }
        if($_GET['action'] == "updateUser"){
            updateUser(); //controller
        }























        //ROLE
        if($_GET['action'] == "listRole"){
            require_once './role/list.php';
        }
        if($_GET['action'] == "addRole"){
            require_once './role/add.php';
        }
        if($_GET['action'] == "deleteRole"){
            $id = $_GET['id'];
           
            header('location:index.php?action=listRole');
        }
         if($_GET['action'] == "editRole"){
            $id = $_GET['id'];
            
            $user = mysqli_fetch_assoc($result);
            require_once './role/edit.php';

        }


        
       

    }else{
        printAll(); //controller
    }
        
?>