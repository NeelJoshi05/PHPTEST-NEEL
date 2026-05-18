<?php
include 'db.php';
if(isset($_GET('id'))){
    $id-$_GET['id'];
    $sql=$con->prepare('delete from book where id=');
    $sql->bind_param('i',$id);
    $sql->execute();
    header(location:'home.php');
}
?>