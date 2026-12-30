<?php require_once "session.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Pulse</title>
<style>
.Navbar{
    background-color: #fafffb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    
    border-bottom: 1px solid rgb(50, 117, 83);
    padding: 13px 40px;
}

#nav-links {
    list-style-type: none;
    display: flex;
    font-size: 20px;
    
    
    
}
#nav-links a{ color: #578063; ;
    text-decoration: none;
    padding: 7px;
    margin: 0 20px;
    
    
    }
   #nav-links a:hover{
        background-color: #adceb6;
    }
    
.nav-login {
    margin: 0 20px;
    padding: 9px 26px;
    background-color: #477B55;
    color: #fff;
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    border-radius: 10px;
    transition: 0.3s;
}

.nav-login:hover {
    background-color: #3a6646;
    transform: translateY(-2px);
}
</style>

    
</head>
<body>
    <header class="Navbar">
        
        <img src="./images/eco-pulse-logo-hq.png" height="40px" alt="Logo">
        
        <nav id="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="./identify.php">Identify</a></li>
            <li><a href="./library.php">Plants</a></li>
            <li><a href="./weather.php">Weather</a></li>
        </nav>

        <?php include "account.php"; ?>
    </header>
