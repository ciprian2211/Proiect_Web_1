<?php
    class User{
        public function isLogged(){
            return isset($_SESSION['myemail']);
        }
    }
?>