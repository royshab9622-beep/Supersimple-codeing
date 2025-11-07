
<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST['username']) ? $_POST['username'] : '';
    $pass = isset($_POST['userpass']) ? $_POST['userpass'] : '';  
    $name_safe = (string)$name;
    $pass_safe = (string)$pass;
    if (strcmp($name_safe, "royshab") === 0 && strcasecmp($pass_safe, "1111") === 0) {      
        header("Location: index.html");
        exit; 
        
    } else {     
        echo "<font color='red' size='5'>You are an invalid user.</font>";
    }
} else {
    echo "Please submit the login form.";
}

?>
</body>
</html>