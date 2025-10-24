
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="formulario">
    <form method="post" action="controller.php">

    <h2>Inicia tu Registro </h2>

    
    <div class="input-wrapper">
    

        <select name="tipo_prenda" class="form-select  form-control">
            <option value="">Elegir un tipo de prenda</option>
            <option value="Camiseta">Camiseta</option>
            <option value="Pantalon">Pantalon</option>
            <option value="Zapatos">Zapatos</option>
        </select>
    </div>

    <div class="input-wrapper">
        <label for="talla" class="tallaje">Digitar talla de la prenda ya sea de infante o adulto</label>
        <input type="text" name="talla" placeholder="Talla de la prenda " class="form-control"   required >
    </div>

    <div class="input-wrapper"> 
    
       <select name="Genero" class="form-select  form-control">
            <option value="">Elegir un Genero</option>
            <option value="Hombre">Hombre</option>
            <option value="Mujer">Mujer</option>
            <option value="Unisex">Unisex</option>
        </select>
    </div>

    <div class="input-wrapper">
        <input type="text" name="tipo_tela" placeholder="Tipo de tela" class="form-control" required>
    </div>

    <div class="input-wrapper">
        <label for="condicion">Condicion externa de la prenda</label>
        <select name="condicion" id="" class="form-select  form-control">
            <option value="">Elegir una opcion</option>
            <option value="Nueva">Nueva</option>
            <option value="Usada">Usada</option>
            <option value="Buen estad">Buen estado</option>
            <option value="Reciclaje">Reciclaje</option>
        </select>
    </div>

    <div class="input-wrapper">
        <input type="text" name="Observciones" placeholder="Observaciones de la prenda" class="form-control ">
    </div>


    <input type="submit" value="guardar" name="operation" class="button">

    </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>