<?php
    class BazaDate{
        private $host="mysql_db";
        private $user="root";
        private $pass= "toor";
        private $nume="AutoRent";
        private $connection;
        public function connect(){ //conectare baza de date
            $this->connection = new mysqli($this->host, $this->user, $this->pass, $this->nume);
            if(!$this->connection){
                die("failed to connect:".mysqli_connect_error());
            }
            return $this->connection;
        }
        public function query($query){  //interogare baza de date
            $result=mysqli_query($this->connection, $query);
            if(!$result){
                die("".mysqli_error($this->connection));
            }
            return $result;
        }
    }   
?>