<?php 
    include 'services.php';
    require ('pdf/fpdf/fpdf.php');
    require_once 'phpqrcode/qrlib.php';
    session_start();
    $datos1 = $_SESSION['datos_form'];


        
          
            $_tipoprenda  = $datos1['tipo_prenda'];
            $_talla       = $datos1['talla'];
            $_genero      = $datos1['Genero'];
            $_tipotela    = $datos1['tipo_tela'];
            $_condicion   = $datos1['condicion'];
            $_observacion = $datos1['Observciones']; 
            
            


            $datos = [
            $_tipoprenda  = $datos1['tipo_prenda'],
            $_talla       = $datos1['talla'],
            $_genero      = $datos1['Genero'],
            $_tipotela    = $datos1['tipo_tela'],
            $_condicion   = $datos1['condicion'],
            $_observacion = $datos1['Observciones']
        ];

        // Convertir los datos a formato JSON para almacenar en el QR
        $texto_qr = json_encode($datos);

        // Ruta donde se guardará el código QR
        $ruta_qr = 'codigos_qr/qr_' . time() . '.png';

        // Generar el código QR
        QRcode::png($texto_qr, $ruta_qr, 'L', 8, 4);

        // Mostrar la imagen generada
        //echo '<div style="text-align: center; justify-content: center;">
        //<img src="' . $ruta_qr . '" alt="Código QR"  style="width: 400px;  height: 400px;"/> 
        //</div>';

        $pdf = new FPDF();
        $pdf->AddPage();
        // Encabezado principal (título)
        $pdf->SetFont('Arial', 'B', 20);
        $pdf->Cell(0, 20, 'ECO THREADS', 0, 1, 'C');

        // Línea divisoria
        $pdf->SetDrawColor(0, 100, 0); // Verde oscuro
        $pdf->Line(10, 30, 200, 30);

        // Subtítulo agradecimiento
        $pdf->SetY(35);
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->SetTextColor(34, 139, 34); // Verde
        $pdf->Cell(0, 12, 'Gracias por tu donacion, estas son las caracteristicas de tu prenda!', 0, 1, 'C');
        $pdf->Ln(8);
       
        $pdf->SetDrawColor(190,190,190);
        $pdf->Rect(20, $pdf->GetY(), 170, 50, 'D'); // solo borde, sin relleno

        // Espaciado al inicio
        $pdf->Ln(3);

        // Cada línea del cuerpo
        $pdf->SetX(25);
        $pdf->Cell(0, 8, "Tipo de prenda: $_tipoprenda", 0, 1);

        $pdf->SetX(25);
        $pdf->Cell(0, 8, "Talla: $_talla", 0, 1);

        $pdf->SetX(25);
        $pdf->Cell(0, 8, "Genero: $_genero", 0, 1);

        $pdf->SetX(25);
        $pdf->Cell(0, 8, "Condicion: $_condicion", 0, 1);

        // Línea divisoria fina antes de observaciones
        $pdf->SetDrawColor(150,150,150);
        $pdf->Line(25, $pdf->GetY(), 190, $pdf->GetY());
        $pdf->Ln(2);

        $pdf->SetX(25);
        $pdf->SetFont('Arial','I',11);
        $pdf->MultiCell(0, 8, "Observaciones: $_observacion");


        // codigo qr
        // Supongamos que terminaste el contenido principal
        $pdf->Ln(10); // Espacio extra inferior

        $ancho_pagina = $pdf->GetPageWidth();
        $ancho_img = 50; // Ajusta al tamaño deseado
        $y_img = $pdf->GetY() + 5; // Un poco más abajo del último contenido

        $x_img = ($ancho_pagina - $ancho_img) / 2; // Centrado

        $pdf->Image("$ruta_qr", $x_img, $y_img, $ancho_img);
     

        $pdf->Output();  // Muestra el PDF en el navegador
    


           
        
       
       
    

        

?>