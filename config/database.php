<?php
$host = "localhost";
$dbname = "todo_list"; 
$username = "root";
$password = "";

try {

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "تم الاتصال بقاعدة البيانات بنجاح.";
} catch (PDOException $e) {
    echo "فشل الاتصال: " . $e->getMessage();
}
?>
