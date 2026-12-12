<?php
class User {

        // 1ra Parte: Atributos
    private $dbh;
    private $user_Code;
    private $user_Name;
    private $user_LastName;
    private $user_Id;
    private $user_Email;
    private $user_Pass;
    private $user_State;
    private Rol $rol;



          // 2da Parte: Sobrecarga Constructores
        public function __construct()
        {
            try {
                $this->dbh = DataBase::connection();
            $a = func_get_args();
            $i = func_num_args();
            if (method_exists($this, $f = '__construct' . $i)) {
                call_user_func_array(array($this, $f), $a);
            }
            } catch (Exception $e) {
            die($e->getMessage());
            }
        }

        # Constructor: Objeto 00 parámetros
         public function __construct0(){}

        # Constructor: Objeto 02 parámetros. Iniciar Sesión
         public function __construct2($user_Email, $user_Pass){
            $this->user_Email = $user_Email;
            $this->user_Pass = $user_Pass;
        }
        // Constructor Con 08 Parametros

         public function __construct8($user_Code, $user_Name, $user_LastName, $user_Id, $user_Email, $user_Pass, $user_State, Rol $rol){
         

            $this->user_Code = $user_Code;
            $this->user_Name = $user_Name;
            $this->user_LastName = $user_LastName;
            $this->user_Id = $user_Id;
            $this->user_Email = $user_Email;
            $this->user_Pass = $user_Pass;
            $this->user_State = $user_State;
            $this->rol = $rol;
        }


        //2.2. Setters y Getters

        # Código Usuario
        public function setUserCode($user_Code){
            $this->user_Code = $user_Code;
        }
        public function getUserCode(){
            return $this->user_Code;
        }


        # Nombre Usuario
        public function setUserName($user_Name){
            $this->user_Name = $user_Name;
        }
        public function getUserName(){
            return $this->user_Name;
        }


        # Apellido Usuario
        public function setUserLastName($user_LastName){
            $this->user_LastName = $user_LastName;
        }
        public function getUserLastName(){
            return $this->user_LastName;
        }


        # ID Usuario
        public function setUserId($user_Id){
            $this->user_Id = $user_Id;
        }
        public function getUserId(){
            return $this->user_Id;
        }

        # Email Usuario
        public function setUserEmail($user_Email){
            $this->user_Email = $user_Email;
        }
        public function getUserEmail(){
            return $this->user_Email;
        }

        # Contraseña Usuario
        public function setUserPass($user_Pass){
            $this->user_Pass = $user_Pass;
        }
        public function getUserPass(){
            return $this->user_Pass;
        }


        # Estado Usuario
        public function setUserState($user_State){
            $this->user_State = $user_State;
        }
        public function getUserState(){
            return $this->user_State;
        }

        
        # Código Rol
        public function getRol(): Rol{
            return $this->rol;
        }

        public function setRol(Rol $rol): void{
            $this->rol = $rol;
        }



      // 4ta Parte: Persistencia a la Base de Datos 

      # RF03_CU03 - Registrar Usuario
             /// Metodos De Persistencia A La Base De Datos (CRUD)
public function create_user() {
    try {
        $sql = 'INSERT INTO USERS (user_name, user_lastname, user_id, user_email, user_pass, user_state, rol_code) 
                VALUES (:userName, :userLastName, :userId, :userEmail, :userPass, :userState, :rolCode)';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue('userName', $this->getUserName());
        $stmt->bindValue('userLastName', $this->getUserLastName());
        $stmt->bindValue('userId', $this->getUserId());
        $stmt->bindValue('userEmail', $this->getUserEmail());
        $stmt->bindValue('userPass', $this->getUserPass());
        $stmt->bindValue('userState', $this->getUserState());
        $stmt->bindValue('rolCode', $this->getRol()->getRolCode());
        $stmt->execute();
    } catch (Exception $e) {
        die($e->getMessage());
    }
}

      // R: (Read) Consultar Usuarios
public function read_users() {
    try {
        $userList = [];
        $sql = 'SELECT * FROM USERS';
        $stmt = $this->dbh->query($sql);
        foreach ($stmt->fetchAll() as $user) {
            $rol = new Rol();
            $rol = $rol->getrol_bycode($user['rol_code']);
            
            // ✅ Creamos objeto VACÍO y usamos SETTERS
            $userObj = new User();
            $userObj->setUserCode($user['user_code']);
            $userObj->setUserName($user['user_name']);
            $userObj->setUserLastName($user['user_lastname']);
            $userObj->setUserId($user['user_id']);
            $userObj->setUserEmail($user['user_email']);
            $userObj->setUserPass($user['user_pass']);
            $userObj->setUserState($user['user_state']);
            $userObj->setRol($rol); // ✅ Asignamos el objeto Rol
            
            array_push($userList, $userObj);
        }
        return $userList;
    } catch (Exception $e) {
        die($e->getMessage());
    }
}


          // R: (Read) Consultar Usuario por Código
  public function getuser_bycode($userCode){
            try {
                $sql = "SELECT * FROM USERS WHERE user_Code=:userCode";
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('userCode', $userCode);
                $stmt->execute();
                $userDb = $stmt->fetch();
                $user = new User();
                $user->setUserCode($userDb['user_code']);
                $user->setUserName($userDb['user_name']);
                $user->setUserLastName($userDb['user_lastname']);
                $user->setUserId($userDb['user_id']);
                $user->setUserEmail($userDb['user_email']);
                $user->setUserPass($userDb['user_pass']);
                $user->setUserState($userDb['user_state']);
                $rol = new Rol();
                $rol = $rol->getrol_bycode($userDb['rol_code']);
                $user->setRol($rol);
                return $user;
            } catch (Exception $e) {
                die($e->getMessage());
            }
        }


              // U: (Update) Actualizar Usuario
         public function update_user(){
    try {
        $sql = 'UPDATE USERS SET
                user_name = :userName,
                user_lastname = :userLastName,
                user_id = :userId,
                user_email = :userEmail,
                user_pass = :userPass,
                user_state = :userState
            
                WHERE user_code = :userCode';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue('userCode', $this->getUserCode());
        $stmt->bindValue('userName', $this->getUserName());
        $stmt->bindValue('userLastName', $this->getUserLastName());
        $stmt->bindValue('userId', $this->getUserId());
        $stmt->bindValue('userEmail', $this->getUserEmail());
        $stmt->bindValue('userPass', $this->getUserPass());
        $stmt->bindValue('userState', $this->getUserState());
        $stmt->execute();
    } catch (Exception $e) {
        die($e->getMessage());
    }
}


              // D: (Delete) Eliminar Usuario
         public function delete_user($userName){
            try {
                $sql = 'DELETE FROM USERS WHERE user_code = :userCode';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('userCode', $userName);
                $stmt->execute();
            } catch (Exception $e) {
                die($e->getMessage());
            }

  }
}
?>