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


        <label>Categoría:</label>
        <select name="category_code" required>
            <option value="" disabled>Seleccione una categoría</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category->getCategoryCode(); ?>" <?php echo ($product->getCategory()->getCategoryCode() == $category->getCategoryCode()) ? 'selected' : ''; ?>>
                    <?php echo $category->getCategoryName(); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Nombre del Producto:</label>
        <input type="hidden" id="product_code" name="product_code" required value="<?php echo $product->getProductCode();?>">
        <input type="text" id="nameProduct" name="nameProduct" required value="<?php echo $product->getProductName();?>">
        
        <button type="submit">Actualizar Producto</button>
    </form>
</body>
</html>
