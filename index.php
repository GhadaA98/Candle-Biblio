<!DOCTYPE html>
<html>
    <head>
        <meta lang="de"/>
        <meta charset="utf-8"/>
        <meta name="viewport" content="device=device-width, initial-scaling=1"/>
        <link rel="Stylesheet" type="text/css" href="style.css"/>
        <link rel="Stylesheet" type="text/css" href="buch_details.css"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Candle Bibliothek | Details</title>
        <link rel="icon" href="pictures/candle.png">
        <script src="notwendiges_laden.js" defer></script>
    </head>
    <body>
    <header id="header">
        <h1 class="kopf" >
            <br><br>
            Bibliothek
            <a href="index.html" id="bildID">
                <img id="CandleID" src="pictures/candle.png"
                     alt="Bild von einer Kerze" width="200" height="192"/></a>
            <br><br>
            Candle
        </h1>
        <div>
            <a id="uberuns" href="uberuns.php">Über Uns</a>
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
            <a id="erweitertesuche" href="erweitertesuche.php">
                Erweiterte Suche</a>
            <a href="anmelden.php" id="warenKorbID">
                <img id="shoppingCard" src="pictures/einkaufswagen.png"
                     alt="Bild von einem Wagen" width="50" height="50"/>
            </a>
        </div>
    </header>

    <!------------------------------------------------------------------------->

    <div class="homepage"> 
        <img src="pictures/sidecandle.png" id="sidecandle" alt="sidecandle">
        <p class="p1">
            <span class="titleschwarz">HERZLICH WILLKOMMEN!</span>
            <br><br>
            Die Bibliothek CANDLE begrüßt Sie 
            ganz herzlich auf ihren Internetseiten.<br><br>
            Nutzen Sie unser umfangreiches Angebot aus den beliebtesten Büchern.
            <br><br>Wir freuen uns auf Ihren Besuch!
            <br><br>
            <span class="titleschwarz">VERANSTALTUNGEN!</span>
            <br><br>
            Leserunde | jeden Mittwoch | 17:30 Uhr
            <br><br>
            <span style="color: #000;" >HARRY POTTER-REIHE (aktuell) </span>
            <br><br>
            <span style="color: #000;">
            Die erfolgreiche Buchreihe um den Zauberlehrling 
            Harry James Potter umfasst insgesamt sieben Bände.
            In jedem wird ein Schul- und Lehrjahr von Harry 
            und seinen Freunden auf dem Zauberinternat Hogwarts erzählt.
            Neben alltäglichen Problemen eines Jugendlichen, 
            wird Harry immer wieder mit dem bösen Magier Lord Voldemort 
            und seinen Gefolgsleuten, den sogenannten Todessern, konfrontiert.
            </span>
            <br>
            <a href="" 
            style="font-style: italic; text-decoration: none; color: #000;">
                mehr dazu...</a>

        </p>
    </div> 
        
    <!------------------------------------------------------------------------->

    <!--Link JS file-->
    <script src="burgerIcon.js"></script>
    <!--If it was small and got big, 
        it calls the function only one time and doesn't do it all the time-->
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
   
    <nav id="activeid" class="active"></nav>
   
    <footer id="footer" class="fuss" ></footer>
    
    </body>
</html>