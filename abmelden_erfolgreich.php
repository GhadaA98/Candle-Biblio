<!DOCTYPE html>
<?php 
session_start();
session_unset();
session_destroy();

    echo '
    <html>
<head>
    <meta lang="de"/>
    <meta charset="utf-8"/>
    <meta name="viewport" content="device=device-width, initial-scaling=1"/>
    <link rel="Stylesheet" type="text/css" href="style.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Candle Bibliothek</title>
    <link rel="icon" href="pictures/candle.png">
    <script src="notwendiges_laden.js" defer></script>
</head>

<body>
    <header id="header"></header>

    <!--------------------------------------------------------------------->

    <div class="mainContentContainer">
        <div class="titleContainer">
            <h1 id="logOffSuccessfulTitle">Erfolgreich abgemeldet</h1>
        </div>
        <div class="mainContent">
            <p id="mainText">
                Sie wurden abgemeldet.
                <br><br>

            <div class="buttonContainer">
                <a id="backToHomeButton" href="index.html">Zur Startseite</a>
                <a id="logInAgainButton" href="anmelden_meinebuecher.php">Erneut anmelden</a>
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


    <footer id="footer" class="fuss" ></footer>

</body>

</html>';
?>