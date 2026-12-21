<?php
if(isset($_GET["colour"])){
    $colour = $_GET["colour"];
    echo "Your favourite colour is". htmlspecialchars($colour);
    echo "Your favourite colour is". $colour;
    }
else{ 
    echo "No data recieved";
}
#-------------------------------------------------------------------
if(isset($_POST["username"]&& isset($_POST["password"]))){
    $username = $_POST["username"];
    $password = $_POST["password"]:
    echo "Welcome". htmlspecialchars($username);

    }
else{ 
    echo "No data recieved";
}
#---------------------------------------------------------------------
if(isset($_GET["category"]&& isset($_GET["searchterm"]))){
    $category = $_GET["category"];
    $searchterm = $_GET["searchterm"];

    echo "Searching for". htmlspecialchars($searchterm) . "in the category" . htmlspecialchars($category);

    }
else{ 
    echo "No data recieved";
}
?>
