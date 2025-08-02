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
    <a href="index.php">Strona główna</a>
    <?php
session_start();
if(!empty($_SESSION)){
    print "<br><br>Zalogowany użytkownik: <b>". $_SESSION['user']."</b>";
    print "<br><br><a href=\"panel.php?wyloguj\">Wyloguj</a>";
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
    <br>
    <a href="dodawanie.php"><table border=2><tr><td>Dodaj ogłoszenie</td></tr></table></a><br><br>
    <?php
        $polaczenie=mysqli_connect("localhost","root","","mediaexpert");
        $zapytanie="SELECT * from lista";
        $wynik=mysqli_query($polaczenie,$zapytanie);

        while($wiersz=mysqli_fetch_array($wynik)){
            print "<table border=2><tr><td><b>Nazwa ogłoszenia:</b><br> $wiersz[1]</td><td><b>Typ sprzętu:</b><br> $wiersz[2]</td><td><b>Cena:</b><br> <b style=\"color: red;\">$wiersz[3]</b> zł</td><td><a href=\"edycja.php?ktore_id=$wiersz[0]\">Edytuj</a></td><td><div id=\"usun\"><a href=\"panel.php?ktore_id=$wiersz[0]\">Usuń</a></div></td></tr></table><br>";
        }

if(isset($_GET['ktore_id']))
{
    $ktore_id=$_GET['ktore_id'];
    $zapytanie2="select * from lista where id='$ktore_id'";
    $wynik2=mysqli_query($polaczenie, $zapytanie2);
    $wiersz2=mysqli_fetch_array($wynik2);
    $zapytanie="DELETE from lista where id='$ktore_id'";
    $wynik=mysqli_query($polaczenie, $zapytanie);

    header("Location: panel.php");
}

    ?>
</div>
<?php
}
?>
<div id="stopka">
        <div id="s1">Właściciel serwisu: TERG S.A. Ul. Za Dworcem 1D, 77-400 Złotów; Spółka wpisana do Krajowego Rejestru Sądowego w Sądzie Rejonowym w Poznań-Nowe Miasto i Wilda w Poznaniu, IX Wydział Gospodarczy Krajowego Rejestru Sądowego pod nr KRS 0000427063, Kapitał zakładowy: 39 875 000 zł; NIP 767-10-04-218, REGON 570217011; Sprzedaż dla firm (B2B): dlabiznesu@me.pl INFOLINIA: 756 756 756</div>
        <div id="s2"><h3>Znajdz swój sklep</h3><img src="znajdzswojsklep.jpg">
    </div>
</body>
</html>