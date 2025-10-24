<?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $fName = $_POST["firstname"];
        $lName = htmlspecialchars($_POST["lastname"]);
        $fruit = htmlspecialchars($_POST["fruit"]);

        if (empty($fName)) {
            exit();
            header("Location:index.php");
    }

    echo "Hello " . $fName . " " . $lName;
    echo "</br>";
    echo "Your favourite fruit is: " . $fruit;
    echo "I Like ". $fruit;
}

?>