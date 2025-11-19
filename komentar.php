<html>
    <head>
        <title>Menghitung Luas Lingkaran</title>
    </head>
    <body>
    <?php
        //Konstanta untuk nilai Judul
        define ("Judul","Hitung Luas Lingkaran");
        //konstanta untuk nilai phi
        define ("PHP",3.14);
        echo Judul;
        $r=10;
        echo"<br>Jari-jari: $r<br>\n";
        $luas=PHP *$r* $r;
        echo"Luas Lingkaran=$luas";
    ?>
    </body>
    </html>