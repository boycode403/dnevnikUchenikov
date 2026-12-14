<?php
function dobavlenieUchenika($pdo,$name,$surname,$famili,$login,$password_user){
            $sql = "INSERT INTO GlavDnevnik (name,surname,familiya,login,password) VALUES('$name','$surname','$famili','$login','$password_user')";
            $pdo->query($sql);
    }

function udalenieUchenika($pdo,$id){
            $sql = "DELETE FROM  GlavDnevnik WHERE id = $id";
            $pdo->query($sql);
    }

function izmineniyaUchenika($pdo,$id,$name,$surname,$familiya,$login,$password_user){
            $sql = 
            "UPDATE GlavDnevnik 
                Set name = '$name',
                    surname = '$surname',
                    familiya = '$familiya',
                    id = '$id',
                    login = '$login',
                    password = '$password_user'
                WHERE id = $id";
                $pdo->query($sql);
    }
function udalenieOcenki($pdo,$id){
        $abs = "DELETE FROM Dnevnik WHERE id = $id;";
        $pdo->query($abs);
    }

    function dobavlinie($pdo,$ocenka,$dat,$id_uch){
        $abs = "INSERT INTO Dnevnik (id_uch,data,ocenka) VALUES('$id_uch','$dat','$ocenka')";
        $pdo->query($abs);
}



// $lastDay
function lastDays($mes){
        $month = [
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
        $lastDay = 0;
        foreach($month as $months){
            if($months["number"] == $mes){
                    $lastDay = $months["lastDayOfMonth"];
            }
        }
        return $lastDay;
    }
    
// $members
    function members($pdo,$sql){
            $statement = $pdo->query($sql);//отправить sql запрос к базе
            return $statement->fetchAll();
    }
        function mas($mas2){
        $mas = [];//создание массива для списка уникальных фамилий
        foreach($mas2 as $m){
            array_push($mas,[$m["id"], $m["familiya"]]);
        }
        return $mas;
    }
// $mas
?>