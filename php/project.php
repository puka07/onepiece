<?php
$host="localhost";
$database="konk";
$user="root";
$password="";
$link=mysqli_connect($host, $user, $password, $database);
$query="set names utf8";
$link->query($query);

if(isset($_POST['email1']))
{
    $name1 = $_POST['name1'];
    $email1 = $_POST['email1'];

    mysqli_query($link, "INSERT INTO user SET name1='".$name1."', email1='".$email1."'");
    echo "<script>alert('Вы подписались на рассылку!')</script>";
echo "<meta http-equiv='refresh' content='0; url=../index.php'>";
    exit();
}
else{
    echo "<script>alert('Ошибка!')</script>";
echo "<meta http-equiv='refresh' content='0; url=../index.php'>";
}
?>

