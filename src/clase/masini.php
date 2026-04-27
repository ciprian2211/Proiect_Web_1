<?php
    class Masina{
        private $db;
        public function __construct($bazadate){
            $this->db = $bazadate;
        }
        public function adaugaMasina($titlu,$descriere,$pret,$disponibilitate,$imagine, $telefon){
            $titlu=htmlspecialchars($titlu);
            $descriere=htmlspecialchars($descriere);
            $sql="INSERT INTO masini (titlu,descriere,pret,disponibilitate,imagine,telefon) 
            VALUES ('$titlu','$descriere','$pret','$disponibilitate','$imagine','$telefon')";
            return $this->db->query($sql);
        }
        public function extragereMasini($cauta=""){
            $sql= "SELECT * FROM masini";
            if($cauta!=""){
                //curatare titlu
                $cauta = mysqli_real_escape_string($this->db->connect(), $cauta);
                //cautare masina cu titlul dat
                $sql .= " WHERE titlu LIKE '%$cauta%'";
            }
            $sql.=" ORDER BY id DESC";
            return $this->db->query($sql);
        }
        public function preluareMasina($id){
            $id=(int )$id;
            $sql="SELECT * FROM masini WHERE id=$id";
            $rezultat=$this->db->query($sql);
            return mysqli_fetch_array($rezultat);
        }
        public function actualizareMasina($id,$titlu,$descriere,$pret,$disponibilitate,$imagine,$telefon){
            $id=(int )$id;
            $titlu=htmlspecialchars($titlu);
            $descriere=htmlspecialchars($descriere);

            $sql="UPDATE masini SET titlu='$titlu', descriere='$descriere', pret='$pret',
                  disponibilitate='$disponibilitate', telefon='$telefon', imagine='$imagine' WHERE id=$id";
                  return $this->db->query($sql);
        }
        public function stergeMasina($id){
            $id=(int )$id;
            $masina=$this->preluareMasina($id);
            if($masina && file_exists($masina['imagine'])){
                unlink($masina['imagine']);
            }
            $sql="DELETE FROM masini WHERE id=$id";
            return $this->db->query($sql);
        }
    }
?>