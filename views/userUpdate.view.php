<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Usuarios</h1>
    <form action="" method="POST">
        <select id="rol_code" name="rol_code" required>
    <option value="">Seleccione un Rol</option>
    <?php foreach ($roles as $rol): ?>
        <option value="<?php echo $rol->getRolCode() ?>">
            <?php echo $rol->getRolName() ?>
        </option>
    <?php endforeach; ?>
    </select>
        <label for="username">Nombre del Usuario:</label>
        <input type="hidden"  id="user_code" name="user_code" required value="<?php echo $user->getUserCode();?>">
        <input type="text"  id="user_name" name="user_name" required value="<?php echo $user->getUserName();?>">
        <input type="text"  id="user_lastname" name="user_lastname" required value="<?php echo $user->getUserLastName();?>">
        <input type="text"  id="user_id" name="user_id" required value="<?php echo $user->getUserId();?>">
        <input type="email"  id="user_email" name="user_email" required value="<?php echo $user->getUserEmail();?>">
        <input type="password"  id="user_pass" name="user_pass" required value="<?php echo $user->getUserPass();?>">
        <select id="user_state" name="user_state" required>
            <option value="">Seleccione un Estado</option>
            <option value="0" <?php echo $user->getUserState() == 0 ? 'selected' : ''; ?>>Inactivo</option>
            <option value="1" <?php echo $user->getUserState() == 1 ? 'selected' : ''; ?>>Activo</option>
        </select>

        <button type="submit">Registrar Usuario</button>
    </form>
</body>
</html>