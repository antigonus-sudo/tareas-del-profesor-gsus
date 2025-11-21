<?php
    #CULMINAR LA LÓGICA PARA OBTENER EL DÍA
    $dia= $_GET['cbxdia'];
    $dia_sel="";
    $hora="";
    $prof1="";
    $curso1="";
    $entorno1="";
    $ambi1="";

    //------------------
    switch($dia){
        case 1:
            $dia_sel="Lunes";
            $hora="1:30 pm - 5:30 pm";
            $prof1="LUIGI VICTOR COLQUE CARCAUSTO";
            $curso1="BACKEND DEVELOPER WEB";
            $entorno1="Presencial";
            $ambi1="Aula 204";
        break;
        case 2:
            $dia_sel="Martes";
            $hora="1:30 pm - 5:30 pm";
            $prof1="LUIGI VICTOR COLQUE CARCAUSTO";
            $curso1="BACKEND DEVELOPER WEB";
            $entorno1="Presencial";
            $ambi1="Aula 204";
        break;
        case 3:
            $dia_sel="Miércoles";
            $hora="4:30 pm - 6:00 pm";
            $prof1="JOSSELYN MAMANI BELLIDO";
            $curso1="Técnicas de la Comunicación";
            $entorno1="Virtual";
            $ambi1 = "Google Meet"; 
        break;
        case 4:
            $dia_sel="Jueves";
            $hora="1:46 pm - 5:44 pm";
            $prof1="JESUS ROMERO VILLANUEVA--";
            $curso1="BACKEND DEVELOPER WEB - TEC";
            $entorno1="Presencial";
            $ambi1="Aula 304";
        break;
        case 5:
            $dia_sel="Viernes";
            
        break;
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ejercicio1.css">
</head>
<body>
    <h1>
    Horario: <?=$dia_sel?>
    </h1>
    <hr color='red'>
    <table border="1">
        <tr>
            <th>Hora</th>
            <th>Docente</th>
         <th>Curso</th>
            <th>Entorno</th>
            <th>Ambiente</th>
        </tr>
        <tr>
            <td><?=$hora?></td>
            <td> <?=$prof1?> </td>
            <td> <?=$curso1?> </td>
            <td><?=$entorno1?></td>
            <td><?=$ambi1?></td>
        </tr>
</table>
</body>
</html>