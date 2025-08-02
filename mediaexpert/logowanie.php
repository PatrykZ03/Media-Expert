<!DOCTYPE html>
<html>
<head>
    <title>Media Expert</title>
    <link rel="stylesheet" href="styl1.css">
</head>
<body>
<div id="pasek">
    <a href="index.php"><img src="logo.png" width="300px" height="150px"></a>
    <img src="r1.jpg" height="150px" style="margin-left: 200px;">
</div>
<div id="panel">
    <a href="index.php">Strona Główna</a>
    </div>
<div id="glowna">
    <br>
    <div id="logowanie">
<form method="get" action="logowanie.php">
<img src="logo.png" width="150px"><br>
Login<br>
<input type="text" name="login"><br><br>
Hasło<br>
<input type="password" name="haslo"><br><br>
<input type="submit" name="zaloguj" value="Zaloguj">
</form>
</div>
</div>
<div id="stopka">
        <div id="s1">Właściciel serwisu: TERG S.A. Ul. Za Dworcem 1D, 77-400 Złotów; Spółka wpisana do Krajowego Rejestru Sądowego w Sądzie Rejonowym w Poznań-Nowe Miasto i Wilda w Poznaniu, IX Wydział Gospodarczy Krajowego Rejestru Sądowego pod nr KRS 0000427063, Kapitał zakładowy: 39 875 000 zł; NIP 767-10-04-218, REGON 570217011; Sprzedaż dla firm (B2B): dlabiznesu@me.pl INFOLINIA: 756 756 756</div>
        <div id="s2"><h3>Znajdz swój sklep</h3><img src="znajdzswojsklep.jpg">
    </div>
</body>
</html>
<?php
session_start();
$user="";
    if(isset($_GET['zaloguj'])){
        $polaczenie=mysqli_connect("localhost","root","","mediaexpert");
        $zapytanie="SELECT * from logowanie";
        $wynik=mysqli_query($polaczenie, $zapytanie);
        $zalogowano=false;

        while($wiersz=mysqli_fetch_array($wynik)){
            if($_GET['login']==$wiersz[1] && $_GET['haslo']==$wiersz[2])
        {
            $user=$wiersz[1];
            $zalogowano=true;
        }   
        }
        if($zalogowano){
            $_SESSION['user']=$user;
            header("Location:panel.php");
    }
}
?>