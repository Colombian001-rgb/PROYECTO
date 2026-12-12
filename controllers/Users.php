<?php
  require_once "models/Rol.php";
  require_once "models/User.php";
    class Users {
        public function main () {}

        //C: (CREATE). Registrar Usuario
    public function userRegister(){
      if ($_SERVER['REQUEST_METHOD'] == 'GET'){
        $rolObj = new Rol();
        $roles = $rolObj->read_roles();
        $user = new User();
        $user = $user->read_users();
        require_once "views/userRegister.view.php";
      }
      if ($_SERVER['REQUEST_METHOD'] == 'POST'){
      $pass_secure = password_hash($_POST['user_pass'], PASSWORD_DEFAULT);
      $rol = new Rol();
      $rol = $rol->getrol_bycode($_POST['rol_code']);
      $user = new User($_POST['user_code'], $_POST['user_name'], $_POST['user_lastname'], $_POST['user_id'], $_POST['user_email'], $pass_secure, $_POST['user_State'],$rol);
      $user->create_user();
      header("Location: ?c=Users&a=getAllUsers");
    }
  }

    //R: (READ). Consultar Usuarios
    public function getAllUsers(){
      $state = ['Inactivo', 'Activo'];
      $usersObj = new User();
      $userList = $usersObj->read_users();
      require_once "views/getAllUsers.view.php";
    }


    //R: (READ). Consultar Usuario
public function getUserById(){
    if ($_SERVER['REQUEST_METHOD'] == 'GET'){
        require_once "models/Rol.php";
        $rolObj = new Rol();
        $roles = $rolObj->read_roles();
        
        $user = new User();
        $user = $user->getuser_bycode($_GET['idUser']);
        
        require_once "views/getUserById.view.php";
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        require_once "models/Rol.php";
        $rolObj = new Rol();
        $rol = $rolObj->getrol_bycode($_POST['rol_code']);
        
        $user = new User();
        $user->setUserCode($_POST['user_code']);
        $user->setUserName($_POST['user_name']);
        $user->setUserLastName($_POST['user_lastname']);
        $user->setUserId($_POST['user_id']);
        $user->setUserEmail($_POST['user_email']);
        $user->setUserState($_POST['user_state']);
        $user->setRol($rol);
        
        $user->update_user();
        header("Location: ?c=Users&a=getAllUsers");
    }
}



    //return $user;
  
    //U: (UPDATE). Actualizar Usuario
    public function userUpdate(){

    // Obtener Usuario por ID     
    if ($_SERVER['REQUEST_METHOD'] == 'GET'){
      require_once "models/Rol.php";
      $rolObj = new Rol();
      $roles = $rolObj->read_roles();
      
      $user = new User ();
      $user = $user->getuser_bycode($_GET['idUser']);
      require_once "views/userUpdate.view.php";
    } 

      if ($_SERVER['REQUEST_METHOD'] == 'POST'){

      $rolObj = new Rol();
        $rol = $rolObj->getrol_bycode($_POST['rol_code']);

        $pass_secure = password_hash($_POST['user_pass'], PASSWORD_DEFAULT);
        //Actualizar El Usuario
        $userUpdate = new User();
        $userUpdate->setRol($rol);
        $userUpdate->setUserCode($_POST['user_code']);
        $userUpdate->setUserName($_POST['user_name']);
        $userUpdate->setUserLastName($_POST['user_lastname']);
        $userUpdate->setUserId($_POST['user_id']);
        $userUpdate->setUserEmail($_POST['user_email']);
        $userUpdate->setUserPass($pass_secure);
        $userUpdate->setUserState($_POST['user_state']);
        $userUpdate->update_user();
        header("Location: ?c=Users&a=getAllUsers");
      }
    }

    //D: (DELETE). Eliminar Usuario
    public function userDelete(){
      $user = new User();
      $user->delete_user($_GET['idUser']);
      header("Location: ?c=Users&a=getAllUsers");
    }
}
?>