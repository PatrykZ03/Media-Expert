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
    <a href="panel.php">Panel administracyjny</a>
    <?php
session_start();
if(!empty($_SESSION)){
    print "<br><br>Zalogowany użytkownik: <b>". $_SESSION['user']."</b>";
    print "<br><br><a href=\"dodawanie.php?wyloguj\">Wyloguj</a>";
}
if(isset($_GET['wyloguj'])){
    session_destroy();
    header("Location: logowanie.php");
}
?>
    </div>
    <?php
if(!empty($_SESSION)){
?>
<div id="glowna">
    <br><br>
    <div id="formularz">
<form method="get" action="dodawanie.php">
<img src="logo.png" width="150px"><br>
    Nazwa sprzętu:<br>
    <input type="text" name="nazwas"><br>
    Typ:<br>
    <input type="text" name="typ"><br>
    Cena:<br>
    <input type="number" name="cena"><br>
    Opis:<br>
    <input type="text" name="opis"><br>
    Zdjecie:<br>
    <input type="text" name="zdjecie"><br><br> 
    <input type="submit" name="dodaj" value="Dodaj ogłoszenie">
</form>
</div>
<?php
    if(isset($_GET['dodaj'])){
        $nazwas=$_GET['nazwas'];
        $typ=$_GET['typ'];
        $cena=$_GET['cena'];
        $opis=$_GET['opis'];
        $zdjecie=$_GET['zdjecie'];
        $polaczenie=mysqli_connect("localhost","root","","mediaexpert");
        $zapytanie="INSERT INTO lista set nazwa_sprzętu='$nazwas', typ='$typ', cena='$cena', opis='$opis', zdjecie='$zdjecie'";
        $wynik=mysqli_query($polaczenie,$zapytanie);

        header("Location:panel.php");
    }
}
        ?>
</div>
<div id="stopka">
        <div id="s1">Właściciel serwisu: TERG S.A. Ul. Za Dworcem 1D, 77-400 Złotów; Spółka wpisana do Krajowego Rejestru Sądowego w Sądzie Rejonowym w Poznań-Nowe Miasto i Wilda w Poznaniu, IX Wydział Gospodarczy Krajowego Rejestru Sądowego pod nr KRS 0000427063, Kapitał zakładowy: 39 875 000 zł; NIP 767-10-04-218, REGON 570217011; Sprzedaż dla firm (B2B): dlabiznesu@me.pl INFOLINIA: 756 756 756</div>
        <div id="s2"><h3>Znajdz swój sklep</h3><img src="znajdzswojsklep.jpg">
    </div>
</body>
</html>