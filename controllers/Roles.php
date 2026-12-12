<?php
  require_once "models/Rol.php";
	class Roles{
		
    public function main(){
      echo "Bienvenido al sistema de Roles";
    }
		
    
    //C: (CREATE). Registrar Rol
    public function rolRegister(){
      if ($_SERVER['REQUEST_METHOD'] == 'GET'){
        require_once "views/rolRegister.view.php";
      }
      if ($_SERVER['REQUEST_METHOD'] == 'POST'){
      $rol = new Rol(null, $_POST['nameRol']);
      $rol->create_rol();
      header("Location: ?c=Roles&a=getAllRoles");
    }
  }

    //R: (READ). Consultar Roles
    public function getAllRoles(){
      $roles = new Rol();
      $roles = $roles->read_roles();
      require_once "views/getAllRoles.view.php";
    }


    //R: (READ). Consultar Rol
    public function getRolById(){
    $rol = new Rol ();
    $rol = $rol->getrol_bycode($_GET['idRol']);
    require_once "views/getRolesById.view.php";
    }
    //return $rol;
  


    //U: (UPDATE). Actualizar Rol
    public function rolUpdate(){

    // Obtener Rol por ID     
    if ($_SERVER['REQUEST_METHOD'] == 'GET'){
      $rol = new Rol ();
      $rol = $rol->getrol_bycode($_GET['idRol']);
      require_once "views/rolUpdate.view.php";
    } 

      if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Actualizar El Rol
        $rolUpdate = new Rol();
        $rolUpdate->setRolCode($_POST['rol_code']);
        $rolUpdate->setRolName($_POST['rol_name']);
        $rolUpdate->update_rol();
        header("Location: ?c=Roles&a=getAllRoles");
      }
    }

    //D: (DELETE). Eliminar Rol
    public function rolDelete(){
      $rol = new Rol();
      $rol->delete_rol($_GET['idRol']);
      header("Location: ?c=Roles&a=getAllRoles");
    }
}