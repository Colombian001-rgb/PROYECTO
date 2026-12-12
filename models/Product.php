<?php
class Product {
  private $dbh;
  private Category $category;
  private $product_Code;
  private $product_Name;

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

  # Constructor: Nombre y categoría
  public function __construct2($productName, Category $category){
    $this->product_Name = $productName;
    $this->category = $category;
  }


  # Código Producto
  public function setProductCode($product_Code){
    $this->product_Code = $product_Code;
  }
  public function getProductCode() {
    return $this->product_Code;
  }
  # Nombre Producto
  public function setProductName($product_Name){
    $this->product_Name = $product_Name;
  }
  public function getProductName(){
    return $this->product_Name;
  }
    public function getCategory(): Category{
    return $this->category;
  }
    public function setCategory(Category $category): void{
        $this->category = $category;
  }

     /// Metodos De Persistencia A La Base De Datos (CRUD)
public function create_product() {
    try {
        $sql = 'INSERT INTO PRODUCTS (product_name, category_code) VALUES (:productName, :categoryCode)';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue('productName', $this->getProductName());
        $stmt->bindValue('categoryCode', $this->getCategory()->getCategoryCode());
        $stmt->execute();
    } catch (Exception $e) {
        die($e->getMessage());
    }
}



      // R: (Read) Consultar Productos
  public function read_products() {
    try {
        $productList = [];
        $sql = 'SELECT * FROM PRODUCTS';
        $stmt = $this->dbh->query($sql);
        foreach ($stmt->fetchAll() as $product) {
            $category = new Category();
            $category = $category->getcategory_bycode($product['category_code']);
            
            //  OBJETO Y LOS SETTERS
            $productObj = new Product();
            $productObj->setProductCode($product['product_code']);
            $productObj->setProductName($product['product_name']);
            $productObj->setCategory($category);
            
            array_push($productList, $productObj);
        }
        return $productList;
    } catch (Exception $e) {
        die($e->getMessage());
    }
}


          // R: (Read) Consultar Categoría por Código
  public function getproduct_bycode($productCode){
            try {
                $sql = "SELECT * FROM PRODUCTS WHERE product_code=:productCode";
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('productCode', $productCode);
                $stmt->execute();
                $productDb = $stmt->fetch();
                $product = new Product();
                $product->setProductCode($productDb['product_code']);
                $product->setProductName($productDb['product_name']);
                $category = new Category();
                $category = $category->getcategory_bycode($productDb['category_code']);
                $product->setCategory($category);
                return $product;
            } catch (Exception $e) {
                die($e->getMessage());
            }
        }


              // U: (Update) Actualizar Categoría
         public function update_product(){
            try {
                $sql = 'UPDATE PRODUCTS SET
                            product_code = :productCode,
                            product_name = :productName
                        WHERE product_code = :productCode';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('productCode', $this->getProductCode());
                $stmt->bindValue('productName', $this->getProductName());
                $stmt->execute();
            } catch (Exception $e) {
                die($e->getMessage());
            }
        }

              // D: (Delete) Eliminar Categoría
         public function delete_product($productCode){
            try {
                $sql = 'DELETE FROM PRODUCTS WHERE product_code = :productCode';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('productCode', $productCode);
                $stmt->execute();
            } catch (Exception $e) {
                die($e->getMessage());
            }

  }
}