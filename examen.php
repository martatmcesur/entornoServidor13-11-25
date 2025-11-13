/*Marta Trujillo Martínez*/

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen Servidor - Marta</title>
</head>
<body>
<?php

$nombre_alumno = "Marta Trujillo";
$modulo = "Desarrollo Web en Entorno Servidor";
$nota_media = 9.9;
$es_matriculado= true;

echo ("<h1>".$nombre_alumno."</h1>");
echo ("<h2>".$modulo."</h2>");
echo ("Mi nota media actual es: $nota_media. <br>"); //Comillas dobles interpretan lo que haya entre ellas (Vaa aparecer lo quew haya asociado a la variable.)
echo ('Mi nota media actual es: $nota_media.<br>'); //comillas simples imprime literalmente.


if($nota_media >= 9){
    echo("Sobresaliente.<br>");
}elseif($nota_media >=7 && $nota_media <9){
    echo("Notable<br>");
}elseif($nota_media >= 5 && $nota_media <7){
    echo("Aprobado<br>");
}else{
    echo("Suspenso<br>");
}

if ($es_matriculado){
    echo("Estado: Alumno matriculado.<br>");
}

echo "<br><table>";
$i = 1;
while ($i <= 5) {
    echo "<tr>";
    echo "<td>Fila número: </td>";
    echo "<td>" . $i . "</td>";
    echo "</tr>";
    $i++;
}
echo "</table>";

?>
</body>
</html>