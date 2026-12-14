<?php
include "middleware.php";
    $type = "mysql";//тип базы данных
    $server = "MySQL-8.4";//сервер на котором находится база данных
    $db = "ElectroDnevnik";//имя базы данных
    $port = "3306";//порт базы данных
    $charset = "utf8mb4";//кодировака Utf-8 с 4 байтами данных на символ

    $username2 = "root";//имя пользователя бд
    $password2 = "admin55";//пароль пользоватея бд

    $options = [//настройка pdo
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];


$dsn = "$type:host=$server;dbname=$db;port=$port;charset=$charset";//срздание dsn
try{
    if(isset($_POST["otpravka"])){

        $username = $_POST["username"];
        $password = $_POST["password"];

        $pdo = new PDO($dsn,$username2,$password2,$options);//создание обьекта pdo
        $sql = "SELECT * FROM GlavDnevnik";
        $statement = $pdo->query($sql);
        $members = $statement->fetchAll();
        if(($password == "123")&&($username == "admin")){
            $_SESSION["admin"] = true;
            header('Location: https://test/db.php');
            exit;
        }else{
            foreach($members as $member){
                    if(($password == $member["password"])&&($username == $member["login"])){
                        $_SESSION["Uchenik"] = true;
                        $_SESSION["Uchenik"] = $member["id"];
                        header('Location: https://test/db.php');
                        exit;
                    }
            }
        }     
    }

    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    ';
    echo '
    <form method="post" action="index.php" class="mb-3">
        <input type="text" name="username" placeholder="логин" required class="form-control login" >
         <br>
       <input type="text" name="password" placeholder="пароль" required class="form-control passwrod" >
        <br>
         <input type="submit" name="otpravka" class="btn btn-secondary" value="войти">
    </form>';
    // ';
        //header('Location: https://test/Uchenik.php');
        //exit;
    if(isset($_POST["delete"])){
        session_destroy();
    }
}catch (PDOException $e){
    throw new PDOException($e->getMessage(),$e->getCode());
    // echo $e;
}
?>
