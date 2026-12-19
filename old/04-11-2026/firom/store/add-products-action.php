<?php
//$files = array_filter($_FILES['upload']['name']); //something like that to be used before processing files.

// Count # of uploaded files in array
$total = count($_FILES['upload']['name']);

// Loop through each file
for( $i=0 ; $i < $total ; $i++ ) {

  //Get the temp file path
  $tmpFilePath = $_FILES['upload']['tmp_name'][$i];

  //Make sure we have a file path
  if ($tmpFilePath != ""){
    //Setup our new file path
    $newFilePath = "./uploadedProducts/" . $_FILES['upload']['name'][$i];

    //Upload the file into the temp dir
    if(move_uploaded_file($tmpFilePath, $newFilePath)) {

      //Handle other code here

    }
  }
}
?>

<?php
    $target_dir = "./uploadedProducts/images/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"] ["name"]);
    $filename = $_FILES["fileToUpload"] ["name"];
    $uploadOk = 1;
    require_once('db.php');
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    if(isset($_POST["submit"])) {
        if (file_exists($target_file)) {
            echo "Sorry, file already exists.";
        } else {
            if ($_FILES["fileToUpload"]["size"] > 500000) {
                echo "Sorry, your file is too large.";
                $uploadOk = 0;
            }
            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
            if($check == false) {
                echo "File is not an image - " . $check["mime"] . ".";
                $uploadOk = 0;
            } else {
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType = "gif") {
                    echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                    $uploadOk = 0;
                }
            }
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                $sql = "INSERT INTO image (filename) VALUES ('$filename')";
    // Execute query
    mysqli_query($db, $sql);
                echo "The file ". htmlspecialchars( basename($_FILES["fileToUpload"]["name"])). " has been uploaded.";
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
            header("Location: http://localhost/04-11-2026/firom/");
            exit;
        }
    }    
?>