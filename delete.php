<?php

if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM the1 WHERE id='$id'");

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

?>