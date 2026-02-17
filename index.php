<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label>circumference</label><br>
        <input type="radio" name="choices" value="circumference"><br>
        <label>temperature</label><br>
        <input type="radio" name="choices" value="temperature"><br>
        <input type="text" name="value">
        <input type="submit" value="confirm" name="confirm" id="convert">
       


    
    </form>
   
    
</body>
</html>
<?php


/*$usernames = $_POST["username"];
$password = $_POST["password"];
if(isset($_POST["login"])){
   
    
    if(empty($usernames)){
        echo "no username";
    
    }elseif(empty($password)){
        echo "no password";
    }else{
        echo "hi my nigga {$usernames}";
    }
}
*/ 
if(isset($_POST["confirm"])){
    $choice = $_POST["choices"];
    $value = $_POST["value"];

    if($choice === "circumference"){
        $radius = strlen($value);
        echo"the value of the text was {$radius}<br>";
        $pi = 3.14159265359;
        $circumference = 2 * $pi * $radius;



        echo"youre gay {$circumference}";

    }elseif($choice === "temperature"){
        $fahrenheit = ($value);

        $celsius = ($fahrenheit - 32) * 5 / 9;
        echo "the temp was: {$celsius}";

        /*$item = $_GET["item"];
        $prize = 4.99;
        $quantity = $_GET["quantity"];

        $total = $prize * $quantity;

        echo "you have acquired {$quantity}x {$item} . <br>";
        echo "your total is {$total}";
        */

    }
}

   

?>
