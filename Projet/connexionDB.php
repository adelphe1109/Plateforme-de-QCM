<?php 
    $servername = "localhost";
    $username0 = "root";
    $password = "root";
    $dbname = "insea_quizz";

    $conn = mysqli_connect($servername, $username0, $password, $dbname);

    if (!$conn) {
        die("Connection failed : " . mysqli_connect_error());
    }

?>