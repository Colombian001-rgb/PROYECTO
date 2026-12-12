<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <a href="?">Home</a>
  <h1>Users</h1>
  <form action="" method="POST">
    <div>
      <label for="rol_code">Rol</label>
      <select name="rol_code">
        <option value="" selected="" disabled="">Seleccione una opción</option>
        <?php foreach ($roles as $rol) : ?>
          <option value="<?php echo $rol->getRolCode() ?>"><?php echo $rol->getRolName() ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="user_code">Código Usuario</label>
      <input type="text" id="user_code" name="user_code" placeholder="Código Usuario">
    </div>
    <div>
      <label for="user_name">Nombres</label>
      <input type="text" id="user_name" name="user_name" placeholder="Nombres">
    </div>
    <div>
      <label for="user_lastname">Apellidos</label>
      <input type="text" id="user_lastname" name="user_lastname" placeholder="Apellidos">
    </div>
    <div>
      <label for="user_id">Identificación</label>
      <input type="text" id="user_id" name="user_id" placeholder="Identificación">
    </div>
    <div>
      <label for="user_email">Email</label>
      <input type="email" id="user_email" name="user_email" placeholder="Email">
    </div>
    <div>
      <label for="user_pass">Password</label>
      <input type="password" id="user_pass" name="user_pass" placeholder="Password">
    </div>
    <div>
      <label for="user_State">Estado</label>
      <select class="form-control" name="user_State">
        <option value="" selected="" disabled="">Seleccione una opción</option>
        <option value="1">Activo</option>
        <option value="0">Inactivo</option>
      </select>
    </div>
    <input type="submit" value="Enviar">
  </form>
</body>

</html>