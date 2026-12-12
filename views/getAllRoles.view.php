<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Roles</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Roles</h1>
    <p>List of all roles:</p>
    <table> 
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($roles as $rol): ?>
            <tr>
                <td><?php echo $rol->getRolCode(); ?></td>
                <td><?php echo $rol->getRolName(); ?></td>
                <td>
                    <a href="?c=Roles&a=getRolById&idRol=<?php echo $rol->getRolCode(); ?>">Consultar</a>
                    <a href="?c=Roles&a=rolUpdate&idRol=<?php echo $rol->getRolCode(); ?>">Actualizar</a>
                    <a href="?c=Roles&a=rolDelete&idRol=<?php echo $rol->getRolCode(); ?>">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>