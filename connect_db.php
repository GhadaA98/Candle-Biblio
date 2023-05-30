<?php
    $db_link = mysqli_connect('localhost', 'web_b-3', 'een7Ao6s', 'bibliothek_candle', '3306');

    function runSQL($sql){
        global $db_link;
        $db_res = mysqli_query($db_link, $sql) or die("SQL_Abfrage: " . $sql . "Fehler: " . mysqli_error($db_link));
        return $db_res;
    }


    $kartenid = 1000000000000000;

    function register($vorname,
    $nachname ,
    $strasse,
    $hausnummer,
    $plz,
    $ort,
    $emailrep,
    $email,
    $passwort,
    $passwortrep){

        global $db_link;
        $vorname =  mysqli_real_escape_string($db_link, $vorname);
        $nachname =  mysqli_real_escape_string($db_link, $nachname);
       $email =  mysqli_real_escape_string($db_link, $email);
       $passwort = md5( $passwort);
       $ort =  mysqli_real_escape_string($db_link, $ort);
       $plz =  mysqli_real_escape_string($db_link, $plz);
       $strasse =  mysqli_real_escape_string($db_link, $strasse);
       $hausnummer =  mysqli_real_escape_string($db_link, $hausnummer);

        //Benutzer schon vorhanden?
        $db_res = runSQL("SELECT COUNT(*) FROM benutzer WHERE E-MailAdresse='" . $email . "'");
        $row = mysqli_fetch_array($db_res);

        if($row['COUNT(*)'] > 0)
        {
            return 'Es gibt schon einen Benutzer mit der angegebenen E-Mail Adresse';
        }

        runSQL("INSERT INTO benutzer (VorName, NachName, KartenID, E-MailAdresse, Passwort) VALUES ('". $vorname ."' , '". $nachname ."' ,'". $kartenid ."' , '". $email ."', '". $passwort ."')");
        runSQL("INSERT INTO adresse (Stadt, Postleitzahl, Straße, Hausnummer) VALUES ('". $ort ."' , '". $plz ."' ,'". $strasse ."' , '". $hausnummer ."')");
        $kartenid = $kartenid + 1;
    }

   
?>