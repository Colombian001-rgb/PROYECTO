<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Categories</h1>
    <form action="" method="POST">
        <label for="nameCategory">Nombre de la Categoría:</label>
        <input type="hidden"  id="category_code" name="category_code" required value="<?php echo $category->getCategoryCode();?>">
        <input type="text"  id="nameCategory" name="nameCategory" required value="<?php echo $category->getCategoryName();?>">
        <button type="submit">Registrar Categoría</button>
    </form>
</body>
</html>