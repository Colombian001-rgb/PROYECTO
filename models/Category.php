<?php
class Category {
  private $dbh;
  private $category_Code;
  private $category_Name;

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
  public function __construct2($category_Code, $category_Name){
    $this->category_Code = $category_Code;
    $this->category_Name = $category_Name;
  }

  # Código Categoría
  public function setCategoryCode($category_Code){
    $this->category_Code = $category_Code;
  }
  public function getCategoryCode() {
    return $this->category_Code;
  }
  # Nombre Categoría
  public function setCategoryName($category_Name){
    $this->category_Name = $category_Name;
  }
  public function getCategoryName(){
    return $this->category_Name;
  }

     /// Metodos De Persistencia A La Base De Datos (CRUD)
public function create_category() {
    try {
        $sql = 'INSERT INTO CATEGORIES VALUES (:category_Code, :category_Name)';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue('category_Code', $this->getCategoryCode());
        $stmt->bindValue('category_Name', $this->getCategoryName());
        $stmt->execute();
    } catch (Exception $e) {
        die($e->getMessage());
    }
}

      // R: (Read) Consultar Categorías
  public function read_categories() {
    try {
      $categoryList = [];
      $sql = 'SELECT * FROM CATEGORIES';
      $stmt = $this->dbh->query($sql);
      foreach ($stmt->fetchAll() as $category) {
              $categoryObj = new Category;
              $categoryObj->setCategoryCode($category['category_code']);
              $categoryObj->setCategoryName($category['category_name']);
              array_push($categoryList, $categoryObj);
              }
              return $categoryList;
          } catch (Exception $e) {
            die($e->getMessage());
          }
    }

          // R: (Read) Consultar Categoría por Código
public function getcategory_bycode($categoryCode){
    try {
        $sql = "SELECT * FROM categories WHERE category_code=:categoryCode";
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue('categoryCode', $categoryCode);
        $stmt->execute();
        $categoryDb = $stmt->fetch();
        
        if (!$categoryDb) {
            return null;
        }

        $category = new Category();
        $category->setCategoryCode($categoryDb['category_code']);
        $category->setCategoryName($categoryDb['category_name']);
        return $category;
    } catch (Exception $e) {
        die($e->getMessage());
    }
}



              // U: (Update) Actualizar Categoría
         public function update_category(){
            try {
                $sql = 'UPDATE CATEGORIES SET
                            category_code = :categoryCode,
                            category_name = :categoryName
                        WHERE category_code = :categoryCode';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('categoryCode', $this->getCategoryCode());
                $stmt->bindValue('categoryName', $this->getCategoryName());
                $stmt->execute();
            } catch (Exception $e) {
                die($e->getMessage());
            }
        }

              // D: (Delete) Eliminar Categoría
         public function delete_category($categoryCode){
            try {
                $sql = 'DELETE FROM CATEGORIES WHERE category_code = :categoryCode';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('categoryCode', $categoryCode);
                $stmt->execute();
            } catch (Exception $e) {
                die($e->getMessage());
            }

  }
}