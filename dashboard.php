<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Wallet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>My Wallet</h2>

    <div class="card">
        <p>Balance</p>
        <h1>$1,250.00</h1>
    </div>

    <div class="actions">
        <button>Send</button>
        <button>Receive</button>
        <a href="logout.php"><button>Logout</button></a>
    </div>

    <div class="transactions">
        <h3>Recent Transactions</h3>
        <ul>
            <li>+ $200 - Salary</li>
            <li>- $50 - Food</li>
            <li>- $30 - Load</li>
        </ul>
    </div>
</div>

</body>
</html>