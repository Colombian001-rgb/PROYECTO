<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Roles</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Products</h1>
    <p>List of all products:</p>
    <table> 
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productList as $prod): ?>
    <tr>
        <td><?php echo $prod->getProductCode() ?></td>
        <td><?php echo $prod->getProductName() ?></td>
        <td>
            <a href="?c=Products&a=getProductById&idProduct=<?php echo $prod->getProductCode(); ?>">Consultar</a>
            <a href="?c=Products&a=productsUpdate&idProduct=<?php echo $prod->getProductCode(); ?>">Actualizar</a>
            <a href="?c=Products&a=productDelete&idProduct=<?php echo $prod->getProductCode(); ?>">Eliminar</a>
        </td>   
    </tr>
<?php endforeach; ?>

        </tbody>
    </table>
</body>
</html>