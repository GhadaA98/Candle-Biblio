<?php
    $db_link = mysqli_connect('localhost', 'web_b-3', 'een7Ao6s', 'bibliothek_candle', '3306');
    if(!$db_link){
        die("<p>Verbindung nicht hergestellt</p>");
    }else{
        echo("<p>Verbindung wurde hergestellt</p>");
    }
    function runSQL($sql){
        global $db_link;
        $db_res = mysqli_query($db_link, $sql) or die("SQL_Abfrage: " . $sql . "Fehler: " . mysqli_error($db_link));
        return $db_res;
    }


?>