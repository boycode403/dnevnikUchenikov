<?php
include "middleware.php";
       if(isset($_POST["delete2"])){
        header('Location: https://test/index.php');
        session_destroy();
        exit;
    }
    echo '
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
    ';
    if(@$_SESSION["Uchenik"] == true){
    echo '
            <form method="post" action="text.php">
            <input type="submit" class="btn delet" name = "delete2"  value = "ВЫХОД">
            </form>';
            }
    if(@$_SESSION["admin"] == true){
    if($_SERVER["REQUEST_URI"] == "/db.php"){
        echo '
            <nav class="navbar bg-body-tertiary">
            <form method="post" action="text.php class="container-fluid justify-content-start">
                <a class="btn btn-outline-success me-2" href="/db.php">Журнал оценок</a>
                <a class="btn btn-sm btn-outline-secondary" href="/Uchenik.php">Журнал учеников</a>
            </form>
            </nav>
        ';
        // echo '<a class="knopka active2" href="/db.php">Журнал Оценок</a>';
        // echo '<a class="knopka" href="/Uchenik.php">Журнал учеников</a>';
            echo '
            <form method="post" action="text.php">
            <input type="submit" name = "delete2" class = "btn delet" value = "ВЫХОД">
            </form>';
    }else{
            echo '
            <nav class="navbar bg-body-tertiary">
            <form method="post" action="text.php class="container-fluid justify-content-start">
                <a class="btn btn-sm btn-outline-secondary" href="/db.php">Журнал оценок</a>
                <a class="btn btn-outline-success me-2" href="/Uchenik.php">Журнал учеников </a>
            </form>
            </nav>
        ';
        echo '<form method="post" action="text.php">
            <input type="submit" name = "delete2" class = "btn delet" value = "ВЫХОД">
            </form>';
    }
    echo "<br>";
    echo "<br>";
    }
    ?>