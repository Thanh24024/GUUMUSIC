<?php
    $servername = "localhost";
    $port = "3306";
    $database = "doan2";
    $username = "root";
    $password = "";
    $conn =null;
    $dsn = "mysql:host=$servername;port=$port;dbname=$database";
    global $dsn,$username,$password, $con;
        try {
            if (is_null($conn)) {
                $conn = new PDO($dsn, $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
                 //echo "Ket noi thanh cong<br>";               
            }
        } catch (PDOException $e) {
            $error_message = $e->getMessage();
            echo $error_message;
        }
?>

