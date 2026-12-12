<?php
class Rol {
  private $dbh;
  private $rol_Code;
  private $rol_Name;

  public function __construct(){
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

  public function __construct0(){}

  # Constructor: Objeto 02 parámetros
  public function __construct2($rol_Code, $rol_Name){
    $this->rol_Code = $rol_Code;
    $this->rol_Name = $rol_Name;
  }

  # Código Rol
  public function setRolCode($rol_Code){
    $this->rol_Code = $rol_Code;
  }
  public function getRolCode() {
    return $this->rol_Code;
  }
  # Nombre Rol
  public function setRolName($rol_Name){
    $this->rol_Name = $rol_Name;
  }
  public function getRolName(){
    return $this->rol_Name;
  }

     /// Metodos De Persistencia A La Base De Datos (CRUD)
  public function create_rol() {
    try {
      $sql = 'INSERT INTO ROLES VALUES (:rol_Code,:rol_Name)';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('rol_Code', $this->getRolCode());
      $stmt->bindValue('rol_Name', $this->getRolName());
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
      // R: (Read) Consultar Roles
  public function read_roles() {
    try {
      $rolList = [];
      $sql = 'SELECT * FROM ROLES';
      $stmt = $this->dbh->query($sql);
      foreach ($stmt->fetchAll() as $rol) {
              $rolObj = new Rol;
              $rolObj->setRolCode($rol['rol_code']);
              $rolObj->setRolName($rol['rol_name']);
              array_push($rolList, $rolObj);
              }
              return $rolList;
          } catch (Exception $e) {
            die($e->getMessage());
          }
    }

          // R: (Read) Consultar Rol por Código
  public function getrol_bycode($rolCode){
            try {
                $sql = "SELECT * FROM ROLES WHERE rol_code=:rolCode";
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('rolCode', $rolCode);
                $stmt->execute();
                $rolDb = $stmt->fetch();

              if (!$rolDb) {
            return null;
        }

                $rol = new Rol();
                $rol->setRolCode($rolDb['rol_code']);
                $rol->setRolName($rolDb['rol_name']);
                return $rol;
            } catch (Exception $e) {
                die($e->getMessage());
            }
        }


              // U: (Update) Actualizar Rol
         public function update_rol(){
            try {
                $sql = 'UPDATE ROLES SET
                            rol_code = :rolCode,
                            rol_name = :rolName
                        WHERE rol_code = :rolCode';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('rolCode', $this->getRolCode());
                $stmt->bindValue('rolName', $this->getRolName());
                $stmt->execute();
            } catch (Exception $e) {
                die($e->getMessage());
            }
        }

              // D: (Delete) Eliminar Rol
         public function delete_rol($rolCode){
            try {
                $sql = 'DELETE FROM ROLES WHERE rol_code = :rolCode';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('rolCode', $rolCode);
                $stmt->execute();
            } catch (Exception $e) {
                die($e->getMessage());
            }

  }
}