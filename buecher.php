<!DOCTYPE html>
<html>
       <head>
           <meta lang="de"/>
           <meta charset="utf-8"/>
           <meta name="viewport" content="device=device-width, initial-scaling=1"/>
           <link rel="Stylesheet" type="text/css" href="style.css"/>
           <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
           <title>Candle Bibliothek | Bücher</title>
           <link rel="icon" href="pictures/candle.png">
           <script src="notwendiges_laden.js" defer></script>
       </head>
       <body>
       <header id="header"></header>
           <div class="containerofbuecher">
               <p id="büchertitel">Bücher</p>
                   <!--First Item-->
                   <div id="firstItem" class="items" >
                       <a href="percy.html"><img src="pictures/percy_jackson_diebe_im_olymp.jpg" width="125" height="200"/></a>
   
                       <h3 class="headerinItem">
                           <a href="percy.html">Percy Jackson: Diebe im Olymp</a>
                       </h3>
                       <p class="discinItem">Verfasser: Rick Riordan <br> 
                           Erscheinungsjahr: 2010 <br>
                           Verlag: Carlsen <br>
                           Kategorie: Fantasy
                           </p>
                       <a class="greenbutton"  href="percy.html">Verfügbar</a>
                       <a class="binPicture" href=""><img src="pictures/shopping_cart.png" width="25" height="25"></a>
                       <hr style="width: 92%;">
                   </div>
   
                   <!--Second Item-->
                   <div id="secondItem" class="items">
                       <a href="dalmatians.html"><img src="pictures/the_hundred_and_one_dalmatians.jpg" width="125" height="200"/></a>
                       <h3 class="headerinItem">
                           <a href="dalmatians.html">The Hundred and One Dalmatians</a>
                       </h3>
                       <p class="discinItem">Verfasser: Dodie Smith <br> 
                           Erscheinungsjahr: 2015 <br>
                           Verlag: Farshore <br>
                           Kategorie: Kinderbuch
                           </p>
                       <a class="redbutton" href="dalmatians.html">Verfügbar ab: 30.04.2023</a>
                       <a class="binPicture" href="anmelden.php"><img src="pictures/shopping_cart.png" width="25" height="25"></a>
                       <hr style="width:92%;">
   
                   </div>
   
                   <!--Third Item-->
                   <div id="thirdItem" class="items">
                       <a href="penguin.html"><img src="pictures/penguin_highway.jpg" width="125" height="200"/></a>
   
                       <h3 class="headerinItem">
                           <a href="penguin.html">Penguin Highway</a>
   
                       </h3>
                       <p class="discinItem">Verfasser: Tomihiko Morimi <br> 
                           Erscheinungsjahr: 2019 <br>
                           Verlag: Yen On <br>
                           Kategorie: Fantasy
                       </p>
                       <a class="greenbutton" href="penguin.html">Verfügbar</a>
                       <a class="binPicture" href=""><img src="pictures/shopping_cart.png" width="25" height="25"></a>
                       <hr style="width: 92%;">
   
                   </div>
   
                   <!--fourth Item-->
                   <div id="fourthItem" class="items" >
                       <a href="es.html"><img src="pictures/es.jpg" width="125" height="200"/></a>
   
                       <h3 class="headerinItem">
                           <a href="es.html">Es</a>
                       </h3>
                       <p class="discinItem">Verfasser: Stephen King <br> 
                           Erscheinungsjahr: 2011 <br>
                           Verlag: Heyne <br>
                           Kategorie: Horror
                           </p>
                       <a class="redbutton" href="es.html" >Verfügbar ab: 10.05.2023</a>
                       <a class="binPicture" href=""><img src="pictures/shopping_cart.png" width="25" height="25"></a>
   
                   </div>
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
       
   </html>
    