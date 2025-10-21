<?php 

$errores = []; 
$username_data = null;
$email_data = null;
$contrasena_data = null;


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (empty($_POST["username"])) {
        $errores[] = "El campo Usuario es obligatorio.";
    } else {
        $username_data = $_POST["username"];
    }
    
  if (empty($_POST["email"])) {
        $errores[] = "El campo Correo Electrónico es obligatorio.";
    } else {
        $email_post = $_POST["email"];
        
        $pattern = "^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$^";  
        
        if (!preg_match($pattern, $email_post)) {
            $errores[] = "El Correo Electrónico no tiene un formato válido";
        } else {
            $email_data = $email_post;
        }
    }
    

    if (empty($_POST["contrasena"])) {
        $errores[] = "El campo Contraseña es obligatorio.";
    } else {
        $contrasena_data = $_POST["contrasena"]; 
    }
   
    if (empty($errores)) {
      
        $_SESSION["username"] = $username_data;
        $_SESSION["email"] = $email_data;
        $_SESSION["contrasena"] = $contrasena_data;
    }
}
?>

