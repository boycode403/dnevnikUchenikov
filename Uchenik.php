<?php
include "middleware.php";
if(@$_SESSION["admin"] == true){
   echo "<p class='admin'>Вы вошли как админ</p>";
}
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>';
    $type = "mysql";//тип базы данных
    $server = "MySQL-8.4";//сервер на котором находится база данных
    $db = "ElectroDnevnik";//имя базы данных
    $port = "3306";//порт базы данных
    $charset = "utf8mb4";//кодировака Utf-8 с 4 байтами данных на символ

    $username = "root";//имя пользователя бд
    $password = "admin55";//пароль пользоватея бд

    $options = [//настройка pdo
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];


    $dsn = "$type:host=$server;dbname=$db;port=$port;charset=$charset";//срздание dsn



try{
    $pdo = new PDO($dsn,$username,$password,$options);//создание обьекта pdo
    
    include "function.php";
    if(isset($_POST["dobavl"]) == true){
        $name = $_POST["name"];
        $surname = $_POST["surname"];
        $famili = $_POST["famili"];
        $login = $_POST["login"];
        $password_user = $_POST["password"];
        dobavlenieUchenika($pdo,$name,$surname,$famili,$login,$password_user);
    }
    
    if(isset($_POST["Udalenie"]) == true){
            $id = $_POST["id"];
            udalenieUchenika($pdo,$id);
    }

    if(isset($_POST["otpravka"]) == true){
            $id = $_POST["id"];
            $name = $_POST["name"];
            $surname = $_POST["surname"];
            $familiya = $_POST["familiya"];
            $login = $_POST["login"];
            $password_user = $_POST["password"];
            izmineniyaUchenika($pdo,$id,$name,$surname,$familiya,$login,$password_user);        
    }

    $sql = "SELECT * FROM GlavDnevnik";
    $statement = $pdo->query($sql);
    $members = $statement->fetchAll();
    $masId = [];
    include "text.php";

     echo '<form action="Uchenik.php" method = "POST"> ';
                echo '<input type="text" class="zapolnenie" name = "name" placeholder = "Имя">';
                echo '<input type="text" class="zapolnenie" name = "surname" placeholder = "Отчество">';
                echo '<input type="text" class="zapolnenie" name = "famili" placeholder = "Фамилия">';
                echo '<input type="text" class="zapolnenie" name = "login" placeholder = "Логин">';
                echo '<input type="text" class="zapolnenie" name = "password" placeholder = "Пароль">';
                // echo '<input type="submit" class="dobavl"name = "dobavl" value="Отправить" />';
                echo '<input  type="submit" class ="dobavl btn btn-secondary" name = "dobavl" value="отправить">';
        echo '</form>';
    echo "
    <table class = 'table2'>
        <thead>
                <tr>
                </tr>
        </thead>
        <tbody>";

    foreach($members as $member){
        $masId[] = $member["id"];
        echo '<form action="Uchenik.php"  method = "POST"> ';
        echo "<tr>";
        echo "<td>  <input type='disabled' name = 'id' value = '".$member["id"]."'/s></td>";
        echo "<td>  <input type='text' name = 'name' value = '".$member["name"]."'</td>";
        echo "<td>  <input type='text' name = 'surname' value = '".$member["surname"]."'</td>";
        echo "<td>  <input type='text' name = 'familiya' value = '".$member["familiya"]."'</td>";
        echo "<td>  <input type='disabled' name = 'login' value = '".$member["login"]."'/s></td>";
        echo "<td>  <input type='disabled' name = 'password' value = '".$member["password"]."'/s></td>";
        echo '<td>
                <input type="submit" name = "otpravka" value="Отправить" />
                <input type="submit" name = "Udalenie" value="Удалить" />
        </td>';
        echo '</form>';
    }
    echo "</tr>";
    echo '
    </tbody>
    </table>';
                } catch (PDOException $e){
    throw new PDOException($e->getMessage(),$e->getCode());
    // echo $e;
}
?>
</body>
</html>