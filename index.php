<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!-- <form action="index.php" method="post">
        <label>username:</label>
        <input type="text" name="username">
        <br>
        <label>password:</label>
        <input type="password" name="password">
        <br>
        <input type="submit" value="log in">
    </form> -->

    <!-- <form action="index.php" method="get">
        <label>Quantity</label><br>
        <input type="text" name="quantity">
        <input type="submit" value="total">
    </form> -->

    <!-- <form action="index.php" method="post">
        <label>Username:</label><br>
        <input type="text" name="username"><br>
        <label>Password:</label><br>
        <input type="password" name="password"><br>
        <input type="submit" name="login" value="Log in"><br>
    </form> -->

    <!-- <form action="index.php" method="post">
        <input type="radio" name="credit_card" value="Visa">Visa<br>
        <input type="radio" name="credit_card" value="Mastercard">Mastercard<br>
        <input type="radio" name="credit_card" value="American Express">American Express<br>
        <input type="submit" name="confirm" value="confirm"><br>
    </form> -->

    <!-- <form action="index.php" method="post">
        <input type="checkbox" name="foods[]" value="pizza">Pizza<br>
        <input type="checkbox" name="foods[]" value="hamburger">Hamburger<br>
        <input type="checkbox" name="foods[]" value="hotdog">Hotdog<br>
        <input type="checkbox" name="foods[]" value="taco">Taco<br>
        <input type="submit" name="submit">
    </form> -->

    <!-- <form action="index.php" method="post">
        username:<br>
        <input type="text" name="username">
        <input type="submit" name="login" value="login">
    </form> -->

    <!-- <a href="home.php">This goes to Home Page</a> -->

</body>

</html>

<?php
// echo "{$_POST["username"]} <br>";
// echo "{$_POST["password"]} <br>";

//  -----

// $item = "pizza";
// $price = 5;
// $quantity = $_GET["quantity"];
// $total = null;

// $total =  $quantity * $price;

// echo "You have ordered {$quantity} x {$item} <br>";
// echo "Your total is: \${$total}";

//  -----

// foreach ($_POST as $key => $value) {
//     echo "{$key} = {$value} <br>";
// }

// if (isset($_POST['login'])) {
//     $username = $_POST['username'];
//     $password = $_POST['password'];

//     if (empty($username)) {
//         echo "Username is missing";
//     } elseif (empty($password)) {
//         echo 'Password is missing';
//     } else {
//         echo "Hello {$username}";
//     }
// }

//  -----

// if (isset($_POST["confirm"])) {
//     $credit_card = null;

//     if (isset($_POST["credit_card"])) {
//         $credit_card = $_POST["credit_card"];
//     }

//     switch ($credit_card) {
//         case "Visa":
//             echo "You selected Visa";
//             break;
//         case "Mastercard":
//             echo "You selected Mastercard";
//             break;
//         case "American Express":
//             echo "You selected American Express";
//             break;
//     }
// }

//  -----

// if (isset($_POST['submit'])) {
//     $foods = $_POST["foods"];

//     foreach ($foods as $food) {
//         echo $food . "<br>";
//     }
// }

// if (isset($_POST["login"])) {
//     $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);

//     // $username = $_POST["username"];
//     // <script>alert('hey')</script>

//     echo "Hello: {$username}";
// }

// setcookie("fav_food", "pizza", time() + (86400 * 2), "/");

// foreach ($_COOKIE as $key => $value) {
//     echo "{$key} = {$value} <br>";
// }

// if (isset($_COOKIE["fav_food"])) {
//     echo "Buy some {$_COOKIE["fav_food"]}";
// } else {
//     echo "I don't know your favorite food";
// }


// $_SESSION["username"] = "BroCode";
// $_SESSION["password"] = "pizza123";

// echo "<br>" . $_SESSION["username"] . "<br>";
// echo $_SESSION["password"] . "<br>";



$password = "pizza123";
$hash = password_hash($password, PASSWORD_DEFAULT);

if (password_verify("pizza123", $hash)) {
    echo "You are logged in!";
} else {
    echo "Incorrect password!";
}
