<?php
require_once "models/Category.php";
require_once "models/Product.php";

class Products {
    public function main () {}

    //C: (CREATE). Registrar Producto
public function productRegister(){
    if ($_SERVER['REQUEST_METHOD'] == 'GET'){
        $categoryObj = new Category();
        $categories = $categoryObj->read_categories(); 
        require_once "views/productRegister.view.php";
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $categoryObj = new Category();
    $category = $categoryObj->getcategory_bycode($_POST['category_code']);
    
    if ($category === null) {
        die("No se encontró la categoría");
    }
    
    // Creamos el objeto vacío y USAMOS LOS SETTERS
    $product = new Product();
    $product->setProductName($_POST['nameProduct']);
    $product->setCategory($category);
    
    $product->create_product();
    header("Location: ?c=Products&a=getAllProducts");
}
    }
}


    //R: (READ). Consultar Productos
    public function getAllProducts(){
    $products = new Product();
    $productList = $products->read_Products();
    require_once "views/getAllProducts.view.php";
}


    //R: (READ). Consultar Producto por código
    public function getProductById(){
        $product = new Product ();
        $product = $product->getproduct_bycode($_GET['idProduct']);
        require_once "views/getProductsById.view.php";
    }

    //U: (UPDATE). Actualizar Producto
    public function productsUpdate(){
        if ($_SERVER['REQUEST_METHOD'] == 'GET'){
            require_once "models/Category.php";
            $categoryObj = new Category();
            $categories = $categoryObj->read_categories();
            
            $product = new Product ();
            $product = $product->getproduct_bycode($_GET['idProduct']);
            require_once "views/productUpdate.view.php";
        } 

        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    // ✅ PRIMERO VALIDAMOS
    if (!isset($_POST['category_code']) || empty($_POST['category_code'])) {
        die("⚠️ Debes seleccionar una categoría");
    }
    
    $categoryObj = new Category();
    $category = $categoryObj->getcategory_bycode($_POST['category_code']);
    
    if ($category === null) {
        die("⚠️ La categoría no fue encontrada");
    }
    
    $productUpdate = new Product();
    $productUpdate->setCategory($category);
    $productUpdate->setProductCode($_POST['product_code']);
    $productUpdate->setProductName($_POST['nameProduct']);
    $productUpdate->update_product();
    header("Location: ?c=Products&a=getAllProducts");
    }
}

    //D: (DELETE). Eliminar Producto
    public function productDelete(){
        $product = new Product();
        $product->delete_product($_GET['idProduct']);
        header("Location: ?c=Products&a=getAllProducts");
    }
}
?>
