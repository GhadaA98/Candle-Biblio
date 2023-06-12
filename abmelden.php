<!DOCTYPE html>
<html>
<head>
    <meta lang="de"/>
    <meta charset="utf-8"/>
    <meta name="viewport" content="device=device-width, initial-scaling=1"/>
    <link rel="Stylesheet" type="text/css" href="style.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Candle Bibliothek | Abmelden</title>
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
        <a href="anmelden.php" id="warenKorbID">
            <img id="shoppingCard" src="pictures/einkaufswagen.png"
                 alt="Bild von einem Wagen" width="50" height="50"/>
        </a>
    </div>
</header>
<?php
    session_start();
    if(isset($_SESSION['eingeloggt']) && $_SESSION['eingeloggt'] == 1 ){
    echo '
   
    

        <!--------------------------------------------------------------------->

        <div class="mainContentContainer">
            <div class="titleContainer">
                <h1 id="logOffTitle">Abmelden</h1>
            </div>
            <div class="mainContent">
                <p id="mainText">
                    Sie sind bereits angemeldet, wollen Sie sich jetzt abmelden?
                    <br><br>

                <div class="buttonContainer">
                    <a id="backToHomeButton" href="abmelden_erfolgreich.php">Bestätigen</a>
                    <a id="logInAgainButton" href="anmelden_meinebuecher.php">Abbrechen</a>
                </div>

                <br><br><br>
            </div>  
        </div>
        
        <!--------------------------------------------------------------------->

        <!--Link JS file-->
        <script src="burgerIcon.js"></script>
       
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
    
</html>';

    }else{
        
       
        echo '
    <html>
        
    
            <!--------------------------------------------------------------------->
    
            <div class="mainContentContainer">
                <div class="titleContainer">
                    <h1 id="logOffTitle">Abmelden</h1>
                </div>
                <div class="mainContent">
                    <p id="mainText">
                       Sie sind noch nicht angemeldet.
                        <br><br>
    
                    <div class="buttonContainer">
                        <a id="backToHomeButton" href="index.php">Zurück zur Startseite</a>
                        
                    </div>
    
                    <br><br><br>
                </div>  
            </div>
            
            <!--------------------------------------------------------------------->
    
            <!--Link JS file-->
            <script src="burgerIcon.js"></script>
           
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
        
    </html>';
    exit();
    }

    ?>
