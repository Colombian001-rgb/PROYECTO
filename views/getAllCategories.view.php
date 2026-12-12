<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Roles</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Categories</h1>
    <p>List of all categories:</p>
    <table> 
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
            <tr>
                <td><?php echo $category->getCategoryCode(); ?></td>
                <td><?php echo $category->getCategoryName(); ?></td>
                <td>
                    <a href="?c=Categories&a=getCategoryById&idCategory=<?php echo $category->getCategoryCode(); ?>">Consultar</a>
                    <a href="?c=Categories&a=categoryUpdate&idCategory=<?php echo $category->getCategoryCode(); ?>">Actualizar</a>
                    <a href="?c=Categories&a=categoryDelete&idCategory=<?php echo $category->getCategoryCode(); ?>">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>