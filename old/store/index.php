<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="/styles/home-page-style.css" />
        <link rel="stylesheet" href="./styles/front-store.css" />
        <!--<meta http-equiv="refresh" content="1" >-->
    </head>
    <body style="background-color:#D5B3F5;">
        <header style="border:1px solid black;margin-bottom:2vh;padding-left:13px;background-color:#F0E5FB;">
            <nav style="display:flex;gap:5vw;">
                <a style="color:#1E0932;" href="/index.php">
                    <h1>
                        FIROM
                    </h1>
                </a>
                <a style="color:#1E0932;" href="/store/index.php">
                    <h2 style="padding-top:7px;">
                        Store
                    </h2>
                </a>
            </nav>
        </header>
        <div style="border:1px solid black;height:15vh;margin-bottom:2vh;background-color:#F0E5FB;">
            <figure style="display:flex;gap:8vw;">
                <a href="/store/index.php">
                    <img style="height:10vh;display:inline;" src="/04-logo/amazon_logo_squidInk_smileorange_RGB.png" />
                </a>
                <a href="/store/big-spring-sale/index.php">
                    <img style="height:11vh;width:50vw;display:inline;" src="/04-logo/bss_logo_horizontal_petunia.png" />
                </a>
            </figure>
        </div>
        <div style="display:flex;">
            <div style="border:1px solid black;width:15vw;display:inline;background-color:#F0E5FB;">
                left
            </div>
            <div style="display:inline;width:75vw;">
                <div>
                    <div style="border:1px solid black;width:70vw;margin:2vw;background-color:#F0E5FB;display:none;">
                        <h4 style="text-align:left;margin-left:10px;line-height:20pxtext-decoration:underline;text-decoration-tickness: 10px;text-decoration-color:red;">
                            Tuesday, March 17, 2026
                            <br />
                            02:01
                            <br />
                            Date and Time in Washington, DC, USA
                        </h4>
                    </div>
                </div>
                <div>
                    <div style="border:1px solid black;width:70vw;margin:2vw;background-color:#F0E5FB;display:none;">
                        <h4 style="text-align:left;margin-left:10px;line-height:20pxtext-decoration:underline;text-decoration-tickness: 10px;text-decoration-color:red;">
                            Wednesday, March 18, 2026
                            <br />
                            14:29
                            <br />
                            Date and Time in Washington, DC, USA
                        </h4>
                    </div>
                    
                </div>
                <div id="products-container">
                    <div style="background:linear-gradient(to bottom, #f7eee4, #f2dbc2, #f2d2b1);margin:2vw;padding-top:5px;padding-bottom:5px;">
                        <figure style="margin-left:7vw;">
                            <a href="./amazon/17-03-2026/6d61a308aaa18c38ce461e8378e0c8d0/index.php">
                                <img style="width:55vw;" src="./amazon/17-03-2026/6d61a308aaa18c38ce461e8378e0c8d0/images/71XML-6wIIL._AC_SL1500_.jpg" />
                            </a>
                        </figure>
                        <?php
                            // Create image instance
                            /*$im = imagecreatefromjpeg('php.gif');

                            echo 'Total colors in image: ' . imagecolorstotal($im);*/
                        ?>
                        
                        <a style="color:brown;" href="./amazon/17-03-2026/6d61a308aaa18c38ce461e8378e0c8d0/index.php">
                            <h4 style="text-align:center;">Caged Ceiling Fans with Lights Black Farmhouse 18‘’ Flush Mount Bladeless Rustic Chandeliers Fan Lights with Remote Vintage Reversible Ceiling Fan for Living Room Bedroom Kitchen 6 Light Bulb Base E12</h4>
                        </a>
                    </div>
                    <div id="product-container">
                        <figure style="margin-left:7vw;">
                            <a href="./amazon/18-03-2026/5b7722679fb4f9e2c823e43fe7f5f982/index.php">
                                <img src="./amazon/18-03-2026/5b7722679fb4f9e2c823e43fe7f5f982/images/81NzNUwRJKL._AC_SL1500_.jpg" />
                            </a>
                        </figure>
                        <a style="color:#bdb737;" href="./amazon/18-03-2026/5b7722679fb4f9e2c823e43fe7f5f982/index.php">
                            <h4 style="text-align:center;">Caged Ceiling Fans with Lights Black Farmhouse 18‘’ Flush Mount Bladeless Rustic Chandeliers Fan Lights with Remote Vintage Reversible Ceiling Fan for Living Room Bedroom Kitchen 6 Light Bulb Base E12</h4>
                        </a>
                    </div>
                </div>
            </div>
            <div style="border:1px solid black;display:inline;width:15vw;background-color:#F0E5FB;">
                right
            </div>
        </div>
        <div style="height:15vh;margin-top:2vh;border:1px solid black;background-color:#F0E5FB;">
            bottom
        </div>
        <footer style="padding:10px;margin:15px;background-color:#F0E5FB;">
            <h5>Website By MOHAMED IDRISSI &copy;2026</h5>
        </footer>
        <script src="/scripts/home-page-script.js"></script>
    </body>
</html>