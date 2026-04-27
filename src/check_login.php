<?php
session_start();
require_once("clase/bazadate.php");

$db=new BazaDate();
$db->connect();

//validare captcha
$captcha_utilizator=$_POST['captcha'];
$suma=$_POST['sumacorecta'];
if($captcha_utilizator!=$suma){
    header('location: login.php?error=Captcha gresit!');
    exit();
}
$email=$_POST['myemail'];
$pass=md5($_POST["mypassword"]);
$sql="SELECT * FROM user WHERE email='{$_POST["myemail"]}' and password='{$pass}'";

$result=$db->query($sql);   
$count=mysqli_num_rows($result);

if($count==1){
    $_SESSION['myemail']=$email;

    if(isset($_POST['remember'])){
        //valabil 30 zile
        setcookie("remember_user",$email,time()+ (60*60*24*30),"/");
    }
    else{
        //stergem cookie daca remember me nu e bifat
        setcookie("remember_user","",time()-3600);
    }
    if($email=="admin@autorent.com"){
        header("Location: admin.php");
    }
    else{
    header("Location: index.php");
    }
}
else{
    header("Location: login.php?error=Date invalide!");
}
exit();
?>