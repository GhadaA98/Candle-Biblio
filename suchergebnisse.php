<!DOCTYPE html>
<html>
    <head>
        <meta lang="de"/>
        <meta charset="utf-8"/>
        <meta name="viewport" content="device=device-width, initial-scaling=1"/>
        <link rel="Stylesheet" type="text/css" href="style.css"/>
        <link rel="Stylesheet" type="text/css" href="suchergebnisse.css"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Candle Bibliothek | Suchergebnisse</title>
        <link rel="icon" href="pictures/candle.png">
    </head>
    <body>
        <header>
            <h1 class="kopf" >
                <br><br>
                Bibliothek <a href="index.html" id="bildID"> <img id="CandleID" src="pictures/candle.png" alt="Bild von einer Kerze"
                                                                  width="200" height="192"/>  </a>
                 <br><br> Candle
            </h1>  
            <div> 
                <a id="uberuns" href="uberuns.html">Über Uns</a>
                <a  id="buecher" href="buecher.html">Bücher</a> 
                <a id="meinebuecher" href="anmelden_meinebuecher.php">Meine Bücher</a>
                <a  id="abmelden" href="abmelden.php">Abmelden</a>
                <form action="">
                    <input class="suchleiste" type="search" placeholder="Suche..."  >
                    <button type="submit" id="buttonID" class="searchButton"><i class="fa fa-search"></i> </button> 
                </form>
                <a id="erweitertesuche" href="erweitertesuche.html">Erweiterte Suche</a>
                <a href="anmelden.php" id="warenKorbID"> <img id="shoppingCard" src="pictures/einkaufswagen.png" alt="Bild von einem Wagen"
                    width="50" height="50"/>  </a>    
            </div>
    </header>

    <!------------------------------------------------------------------------->

    <div class="hauptcontainer">
        <form action="su">

        </form>
        <h1 id="searchResult_heading">Suchergebnisse</h1>
        <div id="searchResult_container">
            <?php

            $servername = "localhost";
            $username = "web_b-3";
            $password = "een7Ao6s";
            $dbname = "bibliothek_candle";

            $connection = mysqli_connect($servername, $username, $password, $dbname);

            if (!$connection) {
                die("Verbindung fehlgeschlagen: " . mysqli_connect_error());
            }

            $sql = "SELECT b.BuchID, b.Titel, b.Erscheinungsjahr, b.Bild,
            b.Verlag, GROUP_CONCAT(DISTINCT CONCAT(a.VorName, ' ', a.NachName) SEPARATOR ', ') AS 'Autor',
            GROUP_CONCAT(DISTINCT k.Name SEPARATOR ', ') AS 'Kategorie',
            IF(b.Anzahl!=0, 'Verfügbar', 'Verfügbar ab: ') AS 'Verfügbarkeit' FROM `buch` AS b
            INNER JOIN `buch_verfasst_von_autor` AS bvva ON b.BuchID = bvva.BuchID
            INNER JOIN `autor` AS a ON bvva.AutorNr = a.AutorNr
            INNER JOIN `buch_hat_kategorie` AS bhk ON bhk.BuchID = b.BuchID
            INNER JOIN `kategorie` AS k ON k.KategorieID = bhk.KategorieID
            GROUP BY b.BuchID";
            $result = mysqli_query($connection, $sql);
            $counter = 0;
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $bookID = $row['BuchID'];
                    $bookCover = $row['Bild'];
                    $bookTitle = $row['Titel'];
                    $bookPublishingYear = $row['Erscheinungsjahr'];
                    $bookPublisher = $row['Verlag'];
                    $bookAuthor = $row['Autor'];
                    $bookCategory = $row['Kategorie'];
                    $bookAvailability = $row['Verfügbarkeit'];

                    if ($counter != 0) {
                        echo "<div class='divider'></div>";
                    }

                    echo "<div class='book_container'>
                            <div class='bookCover_container'>
                                <img class=bookCover' src='$bookCover' alt='fehler'>
                            </div>
                            <div class='bookDetails_container'>
                                <h2 class='bookTitle'>$bookTitle</h2>
                                <p class='author'>Verfasser: $bookAuthor</p>
                                <p class='publishing_year'>Erscheinungsjahr: $bookPublishingYear</p>
                                <p class='publisher'>Verlag: $bookPublisher</p>
                                <p class='category'>Kategorie: $bookCategory</p>
                                <div class='available_container'>
                                    <p id='$bookID' class='available'>$bookAvailability</p>
                                    <!--TODO: Auslagern-->
                                    <script type='text/javascript' language='JavaScript'>
                                        (function() {
                                            var currentElement = document.getElementById('$bookID');
                                            var parentDiv = currentElement.parentElement;
                                            if (currentElement.innerHTML == 'Verfügbar') {
                                                parentDiv.style.backgroundColor = '#70AD47';
                                            }
                                            else {
                                                parentDiv.style.backgroundColor = '#F34343';
                                            }
                                        })();
                                    </script>
                                </div>
                            </div>
                            <div class='shoppingCart_container'>
                                <div class='shoppingCart'></div>
                            </div>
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

    <!------------------------------------------------------------------------->

           <!--Link JS file-->
           <script src="burgerIcon.js"></script>
           <!--If it was small and got big, it calls the function only one time and doesn't do it all the time-->
           <script>
               var widthissue = false;
         window.addEventListener("resize", function(event) {
           if(window.innerWidth > 800 && widthissue) {
               widthissue = false
               unset()
           } 
           else if(window.innerWidth < 800) widthissue = true;
   })
           
           </script>
   
           <nav id="activeid" class="active">
               <div class="navLinks">
                   <input class="nav-toggleclass"id="nav-toggle" type="checkbox" onclick="openNav()";>
                   <label for="nav-toggle" class="icon-burger" >
                       <div class="line"></div>
                       <div class="line"></div>
                       <div class="line"></div>
                   </label>
               </div>
           </nav>
   
   
           <footer class="fuss" >
               <div> 
                   <a id="impressum" href="impressum.html">Impressum</a>
                   <a  id="kontakt" href="kontakt.html">Kontakt</a> 
                   <a  id="datenschutz" href="datenschutz.html">Datenschutz</a>
               
               </div>
           </footer>
    </body>
</html>