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
    print "<br><br><a href=\"edycja.php?wyloguj\">Wyloguj</a>";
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
    <?php
        $ktore_id=$_GET['ktore_id'];
        $polaczenie=mysqli_connect("localhost","root","","mediaexpert");
        $zapytanie="SELECT * from lista where id=$ktore_id";
        $wynik=mysqli_query($polaczenie,$zapytanie);
        $wiersz=mysqli_fetch_array($wynik);
    ?>
    <br><br>
    <div id="formularz">
    <form method="get" action="edycja.php">
    <img src="logo.png" width="150px"><br>
    <input type="hidden" name="ktore_id" value="<?php print $wiersz[0]?>">
    Nazwa sprzętu:<br>
    <input type="text" name="nazwas" value="<?php print $wiersz[1]?>"><br>
    Typ:<br>
    <input type="text" name="typ" value="<?php print $wiersz[2]?>" ><br>
    Cena:<br>
    <input type="number" name="cena" value="<?php print $wiersz[3]?>" ><br>
    Opis:<br>
    <input type="text" name="opis" value="<?php print $wiersz[4]?>" ><br>
    Zdjecie:<br>
    <input type="text" name="zdjecie" value="<?php print $wiersz[5]?>" ><br><br> 
    <input type="submit" name="edytuj" value="Zmień dane">
</form>
</div>
    <?php
    if(isset($_GET['edytuj'])){
        $ktore_id=$_GET['ktore_id'];
        $nazwas=$_GET['nazwas'];
        $typ=$_GET['typ'];
        $cena=$_GET['cena'];
        $opis=$_GET['opis'];
        $zdjecie=$_GET['zdjecie'];
        $zapytanie2="UPDATE lista set nazwa_sprzętu='$nazwas', typ='$typ', cena='$cena', opis='$opis', zdjecie='$zdjecie' where id='$ktore_id'";
        $wynik2=mysqli_query($polaczenie,$zapytanie2);

        header("Location:edycja.php?ktore_id=$ktore_id");
    }
}
    ?>
</form>
</div>
<div id="stopka">
        <div id="s1">Właściciel serwisu: TERG S.A. Ul. Za Dworcem 1D, 77-400 Złotów; Spółka wpisana do Krajowego Rejestru Sądowego w Sądzie Rejonowym w Poznań-Nowe Miasto i Wilda w Poznaniu, IX Wydział Gospodarczy Krajowego Rejestru Sądowego pod nr KRS 0000427063, Kapitał zakładowy: 39 875 000 zł; NIP 767-10-04-218, REGON 570217011; Sprzedaż dla firm (B2B): dlabiznesu@me.pl INFOLINIA: 756 756 756</div>
        <div id="s2"><h3>Znajdz swój sklep</h3><img src="znajdzswojsklep.jpg">
    </div>
</body>
</html>