<!DOCTYPE html>
<html>
<head>
    <title>Media Expert</title>
    <link rel="stylesheet" href="styl1.css">
</head>
<body>
<div id="pasek">
    <a href="index.php"><img src="logo.png" width="300px" height="150px"></a>
    <img src="r1.jpg" height="150px" style="margin-left: 233px;">
</div>
<div id="panel">
    <?php
    if(!empty($_SESSION)){
    ?>
    <a href="panel.php">Panel administracyjny</a>
    <?php
    }
    else{
    ?>
    <a href="logowanie.php">Panel administracyjny</a>
    <?php
    }
    ?>
    </div>
<div id="glowna">
    <div id="g1">
        <br>
    </div>
    <div id="g2">
    <br>
<form method="get" action="index.php">
    <b>Wybierz kategorie urządzeń</b><br>
    <select name="typp">
<?php
        $polaczenie=mysqli_connect("localhost","root","","mediaexpert");
        $zapytanie2="SELECT DISTINCT typ from lista";
        $wynik2=mysqli_query($polaczenie,$zapytanie2);

        while($wiersz2=mysqli_fetch_array($wynik2)){
    ?>
        <option value="<?php print $wiersz2[0] ?>"><?php print $wiersz2[0] ?></option>
<?php
        }
?>
</select>
<input type="submit" name="filtruj" value="Filtruj"><br><br>
    </form>
    <?php
        $polaczenie=mysqli_connect("localhost","root","","mediaexpert");

        if(isset($_GET['filtruj'])){
            $typp=$_GET['typp'];
            $zapytanie3="SELECT * from lista where typ='$typp'";
            $wynik3=mysqli_query($polaczenie,$zapytanie3);

            while($wiersz3=mysqli_fetch_array($wynik3)){
                print "<table border=2><tr><td rowspan=3><img src=\"$wiersz3[5]\" width=\"200px\" height=\"200px\"></td><td><b>$wiersz3[1]</b></td></tr><tr><td><b>Cena:</b> <b style=\"color: red;\">$wiersz3[3]</b> zł</td></tr><tr><td>$wiersz3[4]</td></tr></table><br>";
            }
        }
        else
        {
        $zapytanie="SELECT * from lista";
        $wynik=mysqli_query($polaczenie,$zapytanie);

        while($wiersz=mysqli_fetch_array($wynik)){
            print "<table border=2><tr><td rowspan=3><img src=\"$wiersz[5]\" width=\"200px\" height=\"200px\"></td><td><b>$wiersz[1]</b></td></tr><tr><td><b>Cena:</b> <b style=\"color: red;\">$wiersz[3]</b> zł</td></tr><tr><td>$wiersz[4]</td></tr></table><br>";
        }
        }
    ?>
    </div>
    <div id="g3">
        <br>
    </div>
</div>
<div id="stopka">
        <div id="s1">Właściciel serwisu: TERG S.A. Ul. Za Dworcem 1D, 77-400 Złotów; Spółka wpisana do Krajowego Rejestru Sądowego w Sądzie Rejonowym w Poznań-Nowe Miasto i Wilda w Poznaniu, IX Wydział Gospodarczy Krajowego Rejestru Sądowego pod nr KRS 0000427063, Kapitał zakładowy: 39 875 000 zł; NIP 767-10-04-218, REGON 570217011; Sprzedaż dla firm (B2B): dlabiznesu@me.pl INFOLINIA: 756 756 756</div>
        <div id="s2">
            <h3>Znajdz swój sklep</h3><img src="znajdzswojsklep.jpg">
        </div>
    </div>
</body>
</html>