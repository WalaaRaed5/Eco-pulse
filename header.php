<?php require_once "session.php"; ?>

<style>

body {
    margin: 0;
}
.account {
    display: flex;
    align-items: center;
    gap: 10px;
}

.Navbar{
    background-color: #fafffb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    
    border-bottom: 1px solid rgb(50, 117, 83);
    margin: 0;
    padding: 12px;
    font-family: "Times New Roman", serif;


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
