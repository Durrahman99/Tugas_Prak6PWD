<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Perkalian</title>
</head>
<body>
    <table border : "solid">
        <tr>
            <th>BILANGAN</th>
            <th style = "background-color : lightgreen;">1</th>
            <th style = "background-color : lightgreen;">2</th>
            <th style = "background-color : lightgreen;">3</th>
            <th style = "background-color : lightgreen;">4</th>
            <th style = "background-color : lightgreen;">5</th>
            <th style = "background-color : lightgreen;">6</th>
            <th style = "background-color : lightgreen;">7</th>
            <th style = "background-color : lightgreen;">8</th>
            <th style = "background-color : lightgreen;">9</th>
            <th style = "background-color : lightgreen;">10</th>

        </tr>
    <?php 
        for($baris = 1; $baris <= 10; $baris++){
            echo "<tr>";
            echo "<td style = 'background-color : lightgreen;'> $baris </td>";

            for($kolom = 1; $kolom <= 10; $kolom++){
                $hasil = $baris * $kolom;
                
                if($hasil %2 == 0){
                    echo "<td style = 'background-color : aqua;'>$hasil</td>";
                }else{
                    echo "<td style = 'background-color  : yellow;'>$hasil</td>";
                }
            }

            echo "</tr>";
        }

        

    ?>
    </table>
</body>
</html>