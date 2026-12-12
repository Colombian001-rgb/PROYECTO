<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Users</h1>
    <p>List of all users:</p>
    <table cellpadding="5"> 
        <thead>
            <tr>
                <th>User Code</th>
                <th>Name</th>
                <th>Last Name</th>
                <th>ID</th>
                <th>Email</th>
                <th>State</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($userList as $user): ?>
            <tr>
                <td><?php echo $user->getUserCode(); ?></td>
                <td><?php echo $user->getUserName(); ?></td>
                <td><?php echo $user->getUserLastName(); ?></td>
                <td><?php echo $user->getUserId(); ?></td>
                <td><?php echo $user->getUserEmail(); ?></td>
                <td><?php echo $state[$user->getUserState()]; ?></td>
                <td>
                    <a href="?c=Users&a=getUserById&idUser=<?php echo $user->getUserCode(); ?>">Consultar</a>
                    <a href="?c=Users&a=userUpdate&idUser=<?php echo $user->getUserCode(); ?>">Actualizar</a>
                    <a href="?c=Users&a=userDelete&idUser=<?php echo $user->getUserCode(); ?>">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>