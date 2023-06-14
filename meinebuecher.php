<!DOCTYPE html>
<html>
<head>
    <meta lang="de"/>
    <meta charset="utf-8"/>
    <meta name="viewport" content="device=device-width, initial-scaling=1"/>
    <link rel="Stylesheet" type="text/css" href="style.css"/>
    <link rel="Stylesheet" type="text/css" href="suchergebnisse.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Candle Bibliothek | Meine Bücher</title>
    <link rel="icon" href="pictures/candle.png">
    <script src="notwendiges_laden.js" defer></script>
</head>
<body>

<header id="header">
    <h1 class="kopf" >
        <br><br>
        Bibliothek
        <a href="index.php" id="bildID">
            <img id="CandleID" src="pictures/candle.png"
                 alt="Bild von einer Kerze" width="200" height="192"/></a>
        <br><br>
        Candle
    </h1>
    <div>
        <a id="uberuns" href="uberuns.html">Über Uns</a>
        <a id="buecher" href="buecher.php">Bücher</a>
        <a id="meinebuecher" href="anmelden_meinebuecher.php">
            Meine Bücher</a>
        <?php
        session_start();
        if(isset($_SESSION["eingeloggt"])  && $_SESSION["eingeloggt"] == 1 ){
            echo "<a id='abmelden' href='abmelden.php'>Abmelden</a>";}
        ?>
        <form action="suchergebnisse.php">
            <input type="hidden" name="searchType" value="simple">
            <input name="searchFor" class="suchleiste" type="search"
                   placeholder="Suche...">
            <button type="submit" id="buttonID" class="searchButton">
                <i class="fa fa-search"></i>
            </button>
        </form>
        <a id="erweitertesuche" href="erweitertesuche.html">
            Erweiterte Suche</a>
        <a href="warenkorb.php" id="warenKorbID">
            <img id="shoppingCard" src="pictures/einkaufswagen.png"
                 alt="Bild von einem Wagen" width="50" height="50"/>
        </a>
    </div>
</header>
<?php
 session_start();
        $db_link = mysqli_connect('localhost', 'web_b-3', 'een7Ao6s', 'bibliothek_candle', '3306');

        echo '
        
            <div class="hauptcontainer">
                <h1 id="searchResult_heading">Meine Bücher</h1>
                <div id="searchResult_container">';

        $sql = $db_link->prepare(
            "SELECT ab.AusleihID, ab.BuchID, b.Titel, b.Bild, ab.Verlängerbar, DATE_FORMAT(ab.Anfangsdatum, '%d.%m.%Y') as Anfangsdatum, DATE_FORMAT(ab.Enddatum, '%d.%m.%Y') as Enddatum,
            GROUP_CONCAT(DISTINCT CONCAT(a.VorName, ' ', a.NachName) 
            SEPARATOR ', ') AS 'Autor',
            IF(
                (SELECT ausgeliehenes_buch.Anfangsdatum FROM ausgeliehenes_buch WHERE ausgeliehenes_buch.AusleihID=ab.AusleihID) = Curdate(), 'Sofort Abholbereit', 
                    (
                        IF(
                        (SELECT ausgeliehenes_buch.Anfangsdatum FROM ausgeliehenes_buch WHERE ausgeliehenes_buch.AusleihID=ab.AusleihID) > Curdate(), 
                            CONCAT(
                                'Abholbereit am: ', (
                                    SELECT DATE_FORMAT(
                                        ausgeliehenes_buch.Anfangsdatum , '%d.%m.%Y'
                                        ) FROM ausgeliehenes_buch WHERE ausgeliehenes_buch.AusleihID=ab.AusleihID
                                    )
                                )
                            , CONCAT(
                                'Rückgabe am: ', (
                                    SELECT DATE_FORMAT(
                                        ausgeliehenes_buch.Enddatum , '%d.%m.%Y'
                                        ) FROM ausgeliehenes_buch WHERE ausgeliehenes_buch.AusleihID=ab.AusleihID
                                    )
                                ))
                    )
               ) 
            AS 'Verfügbarkeit'
            FROM ausgeliehenes_buch AS ab 
            INNER JOIN buch as b
            ON ab.BuchID = b.BuchID
            INNER JOIN `buch_verfasst_von_autor` AS bvva 
            ON b.BuchID = bvva.BuchID
            INNER JOIN `autor` AS a ON bvva.AutorNr = a.AutorNr 
            WHERE ab.BenutzerID=?
            GROUP BY ab.AusleihID;");

        $sql->bind_param("i", $BenutzerID);
        $BenutzerID = $_SESSION['userID'];
        $sql->execute();
        $result = $sql->get_result();
        $connection = $db_link;

        if (!$connection) {
            die("Verbindung fehlgeschlagen: " . mysqli_connect_error());
        }

        $counter = 0;
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $bookID = $row['BuchID'];
                $ausleihID = $row['AusleihID'];
                $bookCover = $row['Bild'];
                $bookTitle = $row['Titel'];
                $bookAuthor = $row['Autor'];
                $bookAvailability = $row['Verfügbarkeit'];
                $bookExtendable = $row['Verlängerbar'];
                $bookStartdate = $row['Anfangsdatum'];
                $bookEnddate = $row['Enddatum'];

                $bookStartdatePlusSeven = $bookStartdate +7;

                if ($counter != 0) {
                    echo "<div class='divider'></div>";
                }
                // TODO: OnClick auslagern.
                echo "<div id='book_container$bookID+$ausleihID' class='book_container' 
                                onclick='open_bookDetails(this.id)'>
                                <div class='bookCover_container'>
                                    <img class='bookCover' src='book_covers/$bookCover'
                                    alt='Kein Bild vorhanden'>
                                </div>
                                <div class='bookDetails_container'>
                                    <h2 class='bookTitle'>$bookTitle</h2>
                                    <div class='bookDetails'>
                                        <p class='author'>von $bookAuthor</p>
                                        
                                    </div>
                                    <div class='available_container'>
                                        <p id='available_$ausleihID' class='available'>
                                        $bookAvailability</p> 
                                    </div>
                                    <div>
                                        <p id='bestellungsInfo$ausleihID'></p>                                   
                                    </div>
                                    
                                </div>
                                <div class='placeholder_container' id='placeholder_container$ausleihID'>
                                   <div class='placeholder' id='placeholder$ausleihID'></div>
                                </div>
                                <script type='text/javascript' 
                                        language='JavaScript'>
                                            (function() {
                                                var currentElement = document.
                                                getElementById('available_$ausleihID');
                                                var parentDiv = currentElement.parentElement;
                                                // Sofort Abholbereit
                                                if (currentElement.innerHTML.trim() === 'Sofort Abholbereit') {
                                                    parentDiv.style.backgroundColor 
                                                    = '#70AD47';
                                                    document.getElementById('bestellungsInfo$ausleihID').innerHTML = 'Diese Reservierung verfällt, wenn das Buch nicht bis zum $bookStartdatePlusSeven abgeholt wurde.';
                                                    document.getElementById('placeholder$ausleihID').classList.add('bin');
                                                    document.getElementById('placeholder_container$ausleihID').addEventListener('click', function(){ 
                                                        if (!e) var e = window.event;
                                                        e.cancelBubble = true;
                                                        if (e.stopPropagation) e.stopPropagation();
                                                        ID = this.id;
                                                        var data = new URLSearchParams();
                                                        data.append('ausleihID', ID);                                                
                                                        var url = 'http://141.19.142.11/loeschen_meine_buecher.php?' + data.toString();
                                                        location.href = url;
                                                    });
                                                }
                                                // Ausgeliehen und Verlängerbar
                                                else if (currentElement.innerHTML.trim().includes('Rückgabe') && $bookExtendable === 1){
                                                    parentDiv.style.backgroundColor 
                                                    = '#70AD47';
                                                    document.getElementById('placeholder$ausleihID').classList.add('extend');
                                                    document.getElementById('placeholder_container$ausleihID').addEventListener('click', function(){ 
                                                        if (!e) var e = window.event;
                                                        e.cancelBubble = true;
                                                        if (e.stopPropagation) e.stopPropagation();
                                                        ID = this.id;
                                                        var data = new URLSearchParams();
                                                        data.append('ausleihID', ID);                                                
                                                        var url = 'http://141.19.142.11/verlaengerung.php?' + data.toString();
                                                        location.href = url;
                                                    });
                                                } 
                                                // Ausgeliehen und nicht Verlängerbar
                                                else if (currentElement.innerHTML.trim().includes('Rückgabe') && $bookExtendable === 0){
                                                    parentDiv.style.backgroundColor 
                                                    = '#F34343';
                                                } else 
                                                // Noch nicht Ausgeliehen
                                                {
                                                    parentDiv.style.backgroundColor 
                                                    = '#F34343';
                                                    document.getElementById('bestellungsInfo$ausleihID').innerHTML = 'Dieses Buch ist für sie Reserviert.';
                                                    document.getElementById('placeholder$ausleihID').classList.add('bin');
                                                    document.getElementById('placeholder_container$ausleihID').addEventListener('click', function(){ 
                                                        if (!e) var e = window.event;
                                                        e.cancelBubble = true;
                                                        if (e.stopPropagation) e.stopPropagation();
                                                        ID = this.id;
                                                        var data = new URLSearchParams();
                                                        data.append('ausleihID', ID);                                                
                                                        var url = 'http://141.19.142.11/loeschen_meine_buecher.php?' + data.toString();
                                                        location.href = url;
                                                    });
                                                }
                                            })();
                                        </script>
                            </div>";
                $counter++;
            }
        } else {
            echo "Keine Ergebnisse.";
        }

        if (!$result) {
            die("Ungültige SQL-Abfrage: " . mysqli_connect_error());
        }

        mysqli_close($connection);
?>

</div>
</div>


<script>
    function open_bookDetails(ID) {
        var data = new URLSearchParams();
        ID = ID.substr(0, ID.lastIndexOf('+'));
        data.append("bookID", ID);

        var url = "http://141.19.142.11/buch_details.php?" +
            data.toString();
        location.href = url;
    }

    function bin (ID){
        // OnClick Event für open_bookDetails stoppen
        if (!e) var e = window.event;
        e.cancelBubble = true;
        if (e.stopPropagation) e.stopPropagation();
        alert(ID)
    }
</script>

<!--Link JS file-->
<script src="burgerIcon.js"></script>
<script src="resize.js"></script>
<!--Burger-->
<nav id="activeid" class="active"></nav>

<footer id="footer" class="fuss" ></footer>
</body>

</html>