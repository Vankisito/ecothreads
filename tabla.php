<?php 
    include 'services.php';
    $articulos= $db->query("SELECT * FROM articulos")->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ver</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="jumbotron">
            <h1>Tabla clientes</h1>
        </div>
        <table class="table table-secondary"> 
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo de prenda</th>
                    <th>Talla</th>
                    <th>Genero</th>
                    <th>Tipo de tela</th>
                    <th>Condicion</th>
                    <th>Observacion</th>
                </tr>
            </thead>
            <?php foreach ($articulos as $articulo): ?> 
                <tr>
                    <td><?php echo $articulo->ID?></td>
                    <td><?php echo $articulo->Tipo_prenda?></td>
                    <td><?php echo $articulo->Talla?></td>
                    <td><?php echo $articulo->Genero?></td>
                    <td><?php echo $articulo->Tipo_tela?></td>
                    <td><?php echo $articulo->Condicion?></td>
                    <td><?php echo $articulo->Observaciones?></td>
                </tr>
            <?php endforeach; ?>      
        </table><br>
        <a href="index.php" class="btn btn-primary" type="buttom">Nuevo Articulo</a>

    </div> 
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</body>
</html>