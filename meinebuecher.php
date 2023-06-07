<!DOCTYPE html>
<?php
 session_start();
$db_link = mysqli_connect('localhost', 'web_b-3', 'een7Ao6s', 'bibliothek_candle', '3306');
 
   function runSQL($sql){
    global $db_link;
    $db_res = mysqli_query($db_link, $sql);
    if(!$db_res){
        header("Location: 404.html");
        exit;
    }
    return $db_res;
}

    if(isset($_POST['submit'])){
    $kartenid = $_POST['karten-id'];
    $passwort = $_POST['password'];

    $existiert = runSQL("SELECT COUNT(*) FROM `benutzer` WHERE `KartenID` = '$kartenid' and `Passwort` = '$passwort'");
    $row = mysqli_fetch_array($existiert);
    $karteexistiert = runSQL("SELECT COUNT(*) FROM `benutzer` WHERE `KartenID` = '$kartenid'");
    $zeile = mysqli_fetch_array($karteexistiert);
    
    if($row['COUNT(*)'] > 0){ 
        
            $_SESSION['eingeloggt'] = 1;
                echo '<html>
                <head>
                    <meta lang="de"/>
                    <meta charset="utf-8"/>
                    <meta name="viewport" content="device=device-width, initial-scaling=1"/>
                    <link rel="Stylesheet" type="text/css" href="style.css"/>
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                    <title>Candle Bibliothek | Meine Bücher</title>
                    <link rel="icon" href="pictures/candle.png">
                    <script src="notwendiges_laden.js" defer></script>
                </head>
                <body>
            
                    <header id="header"></header>
                    <div class="containerofmeinebuecher">
                        <p id="meinebüchertitel">Meine Bücher</p>
                            
                    </div>
                    
            
                    
            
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
            <!--Burger-->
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

        }else if($zeile['COUNT(*)'] > 0){
            header("Location: passwort_stimmt_nicht.html");
        }else{
	 header("Location: benutzer_existiert_nicht.html");
        }
   }else{
    header("Location: 404.html");
   }
    
?>
