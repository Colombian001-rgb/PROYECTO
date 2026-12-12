<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Categories</title>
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
            
            <tr>
                <td><?php echo $product->getProductCode(); ?></td>
                <td><?php echo $product->getProductName(); ?></td>
                <td>
                
                    <a href="?c=Products&a=productsUpdate&idProduct=<?php echo $product->getProductCode(); ?>">Actualizar</a>
                    <a href="?c=Products&a=productDelete&idProduct=<?php echo $product->getProductCode(); ?>">Eliminar</a>
                </td>
            </tr>
           
        </tbody>
    </table>
</body>
</html>