<?php
include "middleware.php";
if(@$_SESSION["admin"] == true){
    echo "<p class='admin'>Вы вошли как админ</p>";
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
//код соединения с бд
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

    //Блок модернизации
    //удаление оценок
    include "function.php";    
    if (isset($_POST["delete"]) == true){
        $id = $_POST["id"];
        udalenieOcenki($pdo,$id);
    }
    
    //добавление оценок
    if(isset($_POST["add_ocenka"]) == true){
        $ocenka = $_POST["term"];
        $dat = $_POST["numbers"];
        $id_uch = $_POST["id_uch"];
        dobavlinie($pdo,$ocenka,$dat,$id_uch);
    }
    

    function getMonths(){
        return [
        ['name' => 'Январь',"number" => "01",'lastDayOfMonth' =>31],
        ['name' => 'Февраль',"number" => "02",'lastDayOfMonth' =>28],
        ['name' => 'Март',"number" => "03",'lastDayOfMonth' =>31],
        ['name' => 'Апрель',"number" => "04",'lastDayOfMonth' =>30],
        ['name' => 'Май',"number" => "05",'lastDayOfMonth' =>31],
        ['name' => 'Июнь',"number" => "06",'lastDayOfMonth' =>30],
        ['name' => 'Июль',"number" => "07",'lastDayOfMonth' =>31],
        ['name' => 'Август',"number" => "08",'lastDayOfMonth' =>31],
        ['name' => 'Сентябрь',"number" => "09",'lastDayOfMonth' =>30],
        ['name' => 'Октябрь',"number" => "10",'lastDayOfMonth' =>31],
        ['name' => 'Ноябрь',"number" => "11",'lastDayOfMonth' =>30],
        ['name' => 'Декабрь',"number" => "12",'lastDayOfMonth' =>31],
    ];
    }
    $mes = $_GET["month"] ?? date('m'); 
    $last  = lastDays($mes);
    
    //НАЧАЛО -- работа с базой данных - отправка запроса и получение результата
    if(isset($_GET["month"]) == true){
        $date = $_GET["month"];
        $sql = "SELECT * FROM Dnevnik WHERE data BETWEEN '2026-$date-01' AND '2026-$date-$last';";
    }else{
        $sql = "SELECT * FROM Dnevnik WHERE data BETWEEN '2026-$mes-01' AND '2026-$mes-$last';"; 
    }//sql запрос
    $members = members($pdo,$sql);//получить результат выполнения запроса
    
    //КОНЕЦ -- работа с базой данных
    $sql = "SELECT * FROM GlavDnevnik";
    $statement = $pdo->query($sql);
    $mas2 = $statement->fetchAll();


    $mas = mas($mas2);

    include "text.php";

    // echo "Выберите месяц:";
    foreach(getMonths() as $months){
        if($months["number"] == $mes){
                $last = $months["lastDayOfMonth"];
                echo '<a  class="active mes btn btn-dark" href="?month='.$months["number"].'">'.$months["name"].'</a>';
        }else{
                echo '<a class="mes btn btn-dark" href="?month='.$months["number"].'">'.$months["name"].'</a>';
        }
    }
    echo '<form action="db.php" method = "POST">';
    echo "<br>";
    echo '<select name="id_uch">';
        foreach($mas as $a){
            echo '<option value="'.$a[0].'">'.$a[1].'</option>';
        };
    echo '</select>';
    echo '<select name="numbers">';
        for($i = 1;$i <= $last;$i++){
            $day = $i;
            if($day < 10){//приписываем 0 если день меньше 10
                    $day  = "0".$day;
                }
            $date = date('Y-m')."-$day";//cоздание даты и вывод
            echo '<option value="'.$date.'">'.$day.'</option>';
        };
    echo '</select>';
    echo '
    <select name="term">
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    </select>
    ';

    echo '
        <input class ="dobavlenie" type="submit" value="отправить" name="add_ocenka">
    </form>';
    
    
    //вывод дневника
    echo '
    <table>
    <thead>
    <tr>
      <th>Фамилии</th>';
    //формируем столбцы с датамиы
      for($i = 1;$i <= $last;$i++){
        echo '<th>'.$i.'</th>';//строка с датами
    }
    echo '  
    </tr>
  </thead>
  <tbody>';
    echo "<br>";
    //наполенипе дневникв
    foreach($mas as $a){//выводим строки с учениками и оценками
        echo '<tr>';
        echo '<td>'.$a[1].'</td>';//выводим фамилии учеников
        for($i = 1; $i <= $last;$i++){//выводим даты с 1 до 31
            $day = $i;//день
            if($day < 10){//приписываем 0 если день меньше 10
                $day  = "0".$day;
            }
            $date = date('Y-m')."-$day";//cоздание даты и вывод
           
            $ocenka = "";//переменая для записи оценок
            foreach($members as $member){//обзодим строки таблицы чтобы получить фамилии
                if(($a[0] == $member["id_uch"]) && ($date == $member["data"])){;//если фамилия ученика совпадает с фамилии ученика который получил оценку и дата совпадает с датйо оценкой то:     
                    $ocenka = $member["ocenka"].'<form method="post" action="db.php">
                         <input type="hidden" name="date" value="'.$date.'">
                         <input type="hidden" name="id_uch" value="'.$member["id_uch"].'">
                         <input type="hidden" name="id" value="'.$member["id"].'">
                         <input type="submit" value="-" name="delete"></input>
                         </form>';//получаем оценку
                    }
            }
            echo '<td>'.$ocenka.'</td>';//выводим оценку
        }
        echo '</tr>';
    }
    echo '
  </tbody>
</table>';
} catch (PDOException $e){
    throw new PDOException($e->getMessage(),$e->getCode());
    // echo $e;
}
}else{
    if(@$_SESSION["Uchenik"] == true){
    echo "<p class='Uchenik'>Вы вошли как ученик</p>";
            echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>';
//код соединения с бд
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

    //Блок модернизации
    //удаление оценок
    include "function.php";    
    if (isset($_POST["delete"]) == true){
        $id = $_POST["id"];
        udalenieOcenki($pdo,$id);
    }
    
    //добавление оценок
    if(isset($_POST["add_ocenka"]) == true){
        $ocenka = $_POST["term"];
        $dat = $_POST["numbers"];
        $id_uch = $_POST["id_uch"];
        dobavlinie($pdo,$ocenka,$dat,$id_uch);
    }
    

    function getMonths(){
        return [
        ['name' => 'Январь',"number" => "01",'lastDayOfMonth' =>31],
        ['name' => 'Февраль',"number" => "02",'lastDayOfMonth' =>28],
        ['name' => 'Март',"number" => "03",'lastDayOfMonth' =>31],
        ['name' => 'Апрель',"number" => "04",'lastDayOfMonth' =>30],
        ['name' => 'Май',"number" => "05",'lastDayOfMonth' =>31],
        ['name' => 'Июнь',"number" => "06",'lastDayOfMonth' =>30],
        ['name' => 'Июль',"number" => "07",'lastDayOfMonth' =>31],
        ['name' => 'Август',"number" => "08",'lastDayOfMonth' =>31],
        ['name' => 'Сентябрь',"number" => "09",'lastDayOfMonth' =>30],
        ['name' => 'Октябрь',"number" => "10",'lastDayOfMonth' =>31],
        ['name' => 'Ноябрь',"number" => "11",'lastDayOfMonth' =>30],
        ['name' => 'Декабрь',"number" => "12",'lastDayOfMonth' =>31],
    ];
    }
    $mes = $_GET["month"] ?? date('m'); 
    $last  = lastDays($mes);
    
    //НАЧАЛО -- работа с базой данных - отправка запроса и получение результата
    if(isset($_GET["month"]) == true){
        $date = $_GET["month"];
        $sql = "SELECT * FROM Dnevnik WHERE data BETWEEN '2026-$date-01' AND '2026-$date-$last';";
    }else{
        $sql = "SELECT * FROM Dnevnik WHERE data BETWEEN '2026-$mes-01' AND '2026-$mes-$last';"; 
    }//sql запрос
    $members = members($pdo,$sql);//получить результат выполнения запроса
    
    //КОНЕЦ -- работа с базой данных
    $sql = "SELECT * FROM GlavDnevnik";
    $statement = $pdo->query($sql);
    $mas2 = $statement->fetchAll();


    $mas = mas($mas2);

    include "text.php";
    echo "<br>";
    
    // echo "Выберите месяц:";
    echo '<div class="btn-group" role="group" aria-label="Группа кнопок по умолчанию">';
    foreach(getMonths() as $months){
        if($months["number"] == $mes){
                $last = $months["lastDayOfMonth"];
                echo '<a class="active mes btn btn-dark" href="?month='.$months["number"].'">'.$months["name"].'</a>';
        }else{
                echo '<a class="mes btn btn-dark" href="?month='.$months["number"].'">'.$months["name"].'</a>';
        }
    }
    echo '</div>';
    echo "<br>";
    
    //вывод дневника
    echo '
    <table>
    <thead>
    <tr>
      <th>Фамилии</th>';
    //формируем столбцы с датамиы
      for($i = 1;$i <= $last;$i++){
        echo '<th>'.$i.'</th>';//строка с датами
    }
    echo '  
    </tr>
  </thead>
  <tbody>';
    echo "<br>";
    //наполенипе дневникв
    foreach($mas as $a){//выводим строки с учениками и оценками
        if($_SESSION["Uchenik"] == $a[0]){
        echo '<tr>';
        echo '<td>'.$a[1].'</td>';//выводим фамилии учеников
        for($i = 1; $i <= $last;$i++){//выводим даты с 1 до 31
            $day = $i;//день
            if($day < 10){//приписываем 0 если день меньше 10
                $day  = "0".$day;
            }
            $date = date('Y-m')."-$day";//cоздание даты и вывод
           
            $ocenka = "";//переменая для записи оценок
            foreach($members as $member){//обзодим строки таблицы чтобы получить фамилии
                if(($_SESSION["Uchenik"] == $member["id_uch"]) && ($date == $member["data"])){;//если фамилия ученика совпадает с фамилии ученика который получил оценку и дата совпадает с датйо оценкой то:     
                    $ocenka = $member["ocenka"].'<form method="post" action="db.php">
                         <input type="hidden" name="date" value="'.$date.'">
                         <input type="hidden" name="id_uch" value="'.$member["id_uch"].'">
                         <input type="hidden" name="id" value="'.$member["id"].'">
                         </form>';//получаем оценку
                    }
            }
            echo '<td>'.$ocenka.'</td>';//выводим оценку
        }
        echo '</tr>';
    }
    }
    echo '
  </tbody>
</table>';
} catch (PDOException $e){
    throw new PDOException($e->getMessage(),$e->getCode());
    // echo $e;
}
    }
}
?>
</body>
</html>
