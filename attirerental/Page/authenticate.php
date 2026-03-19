<?php
    session_start();

    //import models
    include_once '../Model/AuthenticateModel.php';

    $page['page'] = "Authenticate";
    $page['subpage'] = (isset($_GET['subpage'])? $_GET['subpage']:'landingPage');


    //checking for active session
    if (isset($_SESSION['user_id'])){
        //there is an active session
        //check for active action (function)
        if (isset($_GET['function'])){
            //instance
            new ActiveFunction($page);
        }else{
            //instance
            new Navigate($page);
        }
    }else{
        //there is no active session
        //instance
        new Authenticate($page);
    }

    ##==================================================##
    class Authenticate{
        //encapsulation
        private $page = '';
        private $subpage = '';

        protected $model = '';

        //contructor
        function __construct($page){
            $this->page = $page['page'];
            $this->subpage = $page['subpage'];

            //instance of model
            $this->model = new AuthenticateModel();
            
            //check for active action
            if (isset($_GET['function'])){
                $this->{$_GET['function']}();
            }else{
                $this->{$page['subpage']}();
            }
            
        }

        function landingPage(){
            include '../Views/login.php';
        }

        function login(){
            echo "123";
            $login = $this->model->login($_POST);

            //check for true
            if ($login){
                //get data
                //set session
                $_SESSION['user_id'] = $login['user_id'];
                $_SESSION['user_lname'] = $login['user_lname'];
                $_SESSION['user_fname'] = $login['user_fname'];

                header('location: ../Page/authenticate.php?subpage=landingPage');
                exit;

            }else{
                header('location: ../Page/authenticate.php?msg=Invalid Username or Password!');
                exit;
            }
        }
    }

    ##==================================================##
    class Navigate{
        //encapsulation
        private $page = '';
        private $subpage = '';

        protected $model = '';

        //contructor
        function __construct($page){
            $this->page = $page['page'];
            $this->subpage = $page['subpage'];

            //instance of model
            $this->model = new AuthenticateModel();
            
            $this->{$page['subpage']}();
            
        }

        function landingPage(){
            include '../Views/dashboard.php';
        }

        function logout(){
            session_destroy();
            header('location: ../Page/authenticate.php?msg=Thank you for using the system!');
            exit;
        }

        function inventory(){

            $getinventory = $this->model->getinventory();
            // print_r($getinventory);

            include '../Views/inventory.php';
        }

        function reservation(){
            include '../Views/reservation.php';
        }

        function payment(){
            include '../Views/payment.php';
        }
    }

    ##==================================================##
    class ActiveFunction{
        //encapsulation
        private $page = '';
        private $subpage = '';

        protected $model = '';

        //contructor
        function __construct($page){
            $this->page = $page['page'];
            $this->subpage = $page['subpage'];

            //instance of model
            $this->model = new AuthenticateModel();
            
            $this->{$_GET['function']}();
            
        }   
             
        function logout(){
            
            header('location: ../Page/authenticate.php?msg=Thank you for using the system!');
            exit;
        }
        
        function addinventory(){
            $dir = "../Views/img/";
            $filename = uniqid() . "_" . basename($_FILES["itemimage"]["name"]);
            $target_file = $dir . $filename;
            
            $allowed = ['jpg','jpeg','png','gif'];
            $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            if (!in_array($ext, $allowed)) {
                $msg = "Invalid file type.";
            } elseif (move_uploaded_file($_FILES["itemimage"]["tmp_name"], $target_file)) {
                if ($this->model->addinventory($_POST, $filename)) {
                    $msg = "The item has been added successfully.";
                } else {
                    $msg = "Database error: could not add item.";
                }
            } else {
                $msg = "Sorry, there was an error uploading your file.";
            }
            header('location: ../Page/authenticate.php?subpage=inventory&msg='.$msg);
            exit;
        }

        function deleteinventory() {
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                if ($this->model->deleteinventory($id)) {
                    $msg = "Item deleted successfully.";
                } else {
                    $msg = "Error deleting item.";
                }
            } else {
                $msg = "No item ID provided.";
            }
        
            header('location: ../Page/authenticate.php?subpage=inventory&msg='.$msg);
            exit;
        }  

        function updateinventory() {
            $post = $_POST;
            $files = $_FILES;
        
            $id = $post['id'] ?? null;
        
            if(!$id){
                header("location: ../Page/authenticate.php?subpage=inventory&msg=ID missing");
                exit;
            }
        
            $image = null;
        
            if(!empty($files['img']['name'])){
                $image = uniqid() . "_" . $files['img']['name'];
                move_uploaded_file($files['img']['tmp_name'], "../uploads/" . $image);
            }
        
            // call model instead of direct SQL
            if($this->model->updateinventory($post, $image)){
                $msg = "Inventory Updated Successfully";
            } else {
                $msg = "Update Failed";
            }
        
            header("location: ../Page/authenticate.php?subpage=inventory&msg=".$msg);
            exit;
        }
    
    }
?>