<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Usuario</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Users</h1>
    <p>List of all users:</p>
    <table cellpadding="5"> 
        <thead>
            <tr>
                <th>Rol</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>ID</th>
                <th>Email</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $user->getRol()->getRolName(); ?></td>
                <td><?php echo $user->getUserName(); ?></td>
                <td><?php echo $user->getUserLastName(); ?></td>
                <td><?php echo $user->getUserId(); ?></td>
                <td><?php echo $user->getUserEmail(); ?></td>
                <td><?php echo $user->getUserState() == 1 ? 'Activo' : 'Inactivo'; ?></td>
                <td>
                    <a href="?c=Users&a=userUpdate&idUser=<?php echo $user->getUserCode(); ?>">Actualizar</a>
                    <a href="?c=Users&a=userDelete&idUser=<?php echo $user->getUserCode(); ?>">Eliminar</a>
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>
