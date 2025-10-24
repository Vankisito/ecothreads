<?php 
    include 'services.php';
    require ('pdf/fpdf/fpdf.php');
    require_once 'phpqrcode/qrlib.php';
    $operation =$_REQUEST['operation'];

    switch ($operation){

        case 'guardar':
            $_tipoprenda = $_POST['tipo_prenda'];
            $_talla = $_POST['talla'];
            $_genero = $_POST['Genero'];
            $_tipotela = $_POST['tipo_tela'];
            $_condicion = $_POST['condicion'];
            $_observacion =$_POST['Observciones'];
            $db->query("INSERT INTO `articulos` (`ID`, `Tipo_prenda`, `Talla`, `Genero`, `Tipo_tela`, `Condicion`, `Observaciones`) VALUES (NULL, '$_tipoprenda', '$_talla', '$_genero', '$_tipotela', '$_condicion', '$_observacion')");
            session_start();
            $_SESSION['datos_form'] = $_POST;
            header("location: pdf.php");


            break;
        
       
        default:
            break;
    }   

        

?>