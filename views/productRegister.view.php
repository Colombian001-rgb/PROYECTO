<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Products</h1>
    <form action="" method="POST">

        <label for="category_code">Categoría:</label>
      <select name="category_code">
        <option value="" selected="" disabled="">Seleccione una opción</option>
        <?php foreach ($categories as $category) : ?>
          <option value="<?php echo $category->getCategoryCode() ?>"><?php echo $category->getCategoryName() ?></option>
        <?php endforeach; ?>
      </select>

        <label for="nameProduct">Nombre del Producto:</label>
        <input type="text" placeholder="Nombre del Producto" id="nameProduct" name="nameProduct" required>
        
        <button type="submit">Registrar Producto</button>
    </form>
</body>
</html>
