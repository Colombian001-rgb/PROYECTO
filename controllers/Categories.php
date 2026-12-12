<?php
  require_once "models/Category.php";
	class Categories{
		
    public function main(){
      echo "Bienvenido al sistema de Categorías";
    }
		
    
    //C: (CREATE). Registrar Categoría
    public function categoryRegister(){
      if ($_SERVER['REQUEST_METHOD'] == 'GET'){
        require_once "views/categoryRegister.view.php";
      }
      if ($_SERVER['REQUEST_METHOD'] == 'POST'){
      $category = new Category(null, $_POST['nameCategory']);
      $category->create_category();
      header("Location: ?c=Categories&a=getAllCategories");
    }
  }

    //R: (READ). Consultar Categorías
    public function getAllCategories(){
      $categories = new Category();
      $categories = $categories->read_categories();
      require_once "views/getAllCategories.view.php";
    }


    //R: (READ). Consultar Categoría
    public function getCategoryById(){
    $category = new Category ();
    $category = $category->getcategory_bycode($_GET['idCategory']);
    require_once "views/getCategoryById.view.php";
    }
    //return $category;
  


    //U: (UPDATE). Actualizar Categoría
    public function categoryUpdate(){

    // Obtener Categoría por ID     
    if ($_SERVER['REQUEST_METHOD'] == 'GET'){
      $category = new Category ();
      $category = $category->getcategory_bycode($_GET['idCategory']);
      require_once "views/categoryUpdate.view.php";
    } 

      if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Actualizar La Categoría
        $categoryUpdate = new Category();
        $categoryUpdate->setCategoryCode($_POST['category_code']);
        $categoryUpdate->setCategoryName($_POST['nameCategory']);
        $categoryUpdate->update_category();
        header("Location: ?c=Categories&a=getAllCategories");
      }
    }

    //D: (DELETE). Eliminar Categoría
    public function categoryDelete(){
      $category = new Category();
      $category->delete_category($_GET['idCategory']);
      header("Location: ?c=Categories&a=getAllCategories");
    }
}