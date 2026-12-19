<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="/styles/home-page-style.css" />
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
                <div style="border:1px solid black;width:70vw;margin:2vw;background-color:#F0E5FB;">
                    <h4 style="text-align:left;margin-left:10px;line-height:20pxtext-decoration:underline;text-decoration-tickness: 10px;text-decoration-color:red;">
                        Tuesday, March 17, 2026
                        <br />
                        02:01
                        <br />
                        Date and Time in Washington, DC, USA
                    </h4>
                </div>
                <div>
                    <h1 style="text-align:center;">
                        ADMIN portail
                    </h1>
                    <?php define('__ROOT__', $_SERVER["DOCUMENT_ROOT"]); ?>
                    <?php echo "<br >"; ?>
                    <?php
                        require_once(__ROOT__.'/includes/db.php');
                        /*$servername = "91.216.107.184";
                        $username = "firom2563620";
                        $password = "2ulynwqlgk";
                        $dbname = "firom2563620";*/
                        /*$servername = "localhost";
                        $username = "root";
                        $password = "password";
                        $dbname = "firom_db";*/
                        // Create connection
                        //$conn = new mysqli($servername, $username, $password, $dbname);

                        // Check connection
                        /*if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                        }
                        echo "Connected successfully";*/
                    ?>
                    <form action="#" method="POST">
                        <div style="margin-left:25%;">
                            <label for="email">email</label>
                            <input name="email" type="email" />
                            <br />
                            <label for="password">password</label>
                            <input name="password" type="password" />
                        </div>
                    <?php
                        if ( isset( $_POST['submit'] ) ) {
                            echo "ok";
                            $sql = "CREATE TABLE admin (
                                id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                                firstname VARCHAR(30) NOT NULL,
                                lastname VARCHAR(30) NOT NULL,
                                email VARCHAR(50),
                                password VARCHAR(100) NOT NULL,
                                reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                                )";
                            if ($conn->query($sql) === TRUE) {
                            echo "Table created successfully";
                            } else {
                            echo "Error creating table: " . $conn->error;
                            }
                        }
                    ?>
                    <form action="#" method="post">
                        <input name="submit" type="submit" />
                        <input style="margin-left:33%;" type="submit" name="submit-record">
                    </form> 
                    <?php
                        if ( isset( $_POST['submit-record'] )) {
                            echo print_r(array_values($_POST));
                            $firstname = $_POST["firstname"];
                            $lastname = $_POST["lastname"];
                            $email = $_POST["email"];
                            $password = $_POST["password"];
                            echo $firstname;
                            echo "-------",
                            $hash_password = password_hash($password, PASSWORD_DEFAULT);
                            echo $hash_password;
                            $sql = "INSERT INTO admin (firstname, lastname, email, password)
                            VALUES (:firstname, :lastname, :email, :hash_password)";

                            foreach ($pdo->query($sql) as $row){
                                $params = [
                                        ':firstname' => $row['origin'],
                                        ':lastname' => generateRobotName(),
                                        ':email' => $row['color'],
                                        ':hash_password' => $row['position']
                                    ];
                                $SQLInsert = $pdo->prepare($SQLInsert);
                                //$SQLInsert->execute($params);
                                if ($SQLInsert->execute($params) === TRUE) {
                                echo "New record created successfully";
                                } else {
                                echo "Error: " . $sql . "<br>" . $conn->error;
                                }
                            };
                            
                            /*if ($conn->query($sql) === TRUE) {
                            echo "New record created successfully";
                            } else {
                            echo "Error: " . $sql . "<br>" . $conn->error;
                            }*/
                        }
                        $conn->close();
                    ?>
                    <form action="#" method="POST">
                        <div style="margin-left:25%;">
                            <label for="firstname">firstname</label>
                            <input name="firstname" type="text" />
                            <br />
                            <label for="lastname">lastname</label>
                            <input name="lastname" type="text" />
                            <br />
                            <label for="email">email</label>
                            <input name="email" type="email" />
                            <br />
                            <label for="password">password</label>
                            <input name="password" type="password" />
                        </div>
                        <input style="margin-left:33%;" type="submit" name="submit-record">
                    </form>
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