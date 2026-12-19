<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="./styles/home-page-style.css" />
    </head>
    <body id="home-page">
        <header>
            <a href="/index.php"><h1>FIROM</h1></a>
            <a href="/products/index.php"><h2>Products</h2></a>
        </header>
        <div style="display:inline;">
            <a href="/04-11-2026/car-battery-jump-starter-with-air-compressor/">
                <img href="/04-11-2026/car-battery-jump-starter-with-air-compressor/images/718AM2Oh-FL._AC_SL1500_.jpg" />
                <?php
                    ini_set('display_errors', '1');
                    ini_set('display_startup_errors', '1');
                    error_reporting(E_ALL);
                    $productName = "Car Battery Jump Starter with Air Compressor 4500A 150PSI, Car Jumper Starter Portable (9L Gas/8L Diesel), Jump Box Car Battery with Auto-Shutoff Tire Inflator, Jumper Cables and Light";
                       echo substr($productName, 0, 60);
                    
                    if(strlen($productName) > 10) {
                        echo `<h6>substr($productName, 10, 1);</h6>`;
                    }
                ?>
            </a>
        </div>
        <div>
            <form action="/action_page.php">
                <label for="fname">First name</label>
                <input type="text" id="fname" name="fname" />
            </form>
        </div>
        <div id="form-upload-image">
            <form action="./upload.php" method="post" enctype="multipart/form-data">
                Select image to upload:
                <input type="file" name="fileToUpload" id="fileToUpload">
                <input type="submit" value="Upload Image" name="submit">
            </form>
        </div>
        <div id="display-image">
            <?php
            require_once('db.php');
            $query = " select * from image ";
            $result = mysqli_query($db, $query);

            while ($data = mysqli_fetch_assoc($result)) {
            ?>
                <div id="product-image">
                    <img src="./uploads/images/<?php echo $data['filename']; ?>">
                </div>
            <?php
            }
            ?>
        </div>
    </body>
</html>
