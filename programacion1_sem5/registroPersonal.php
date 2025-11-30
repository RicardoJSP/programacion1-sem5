<!DOCTYPE html>
<html lang="es">
<head>
<title>Módulo de acceso</title>
</head>
<body>
  <style>
        body {
            background-color: lightgray;
            color: black;
            font-family: Arial, Helvetica, sans-serif;
            text-align: center;
        }

        label {
            display: block;
        }

        input,
        textarea {
            padding: 5px;
            margin: 5px 0;
        }

        button {
            padding: 10px 20px;
            background-color: lightslategray;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: green;
        }
    </style>
</body>
<h1>Registro personal clinica Bienestar</h1>
<form action="" method="POST">
<label>
   Nombres
   <input type="text" name="nombres" required>
</label>
<br>
<label>
   Apellidos
   <input type="text" name="apellidos" required>
</label>
<br>
<label>
   Usuario
   <input 
    type="text" 
    name="user" 
    maxlength="10" 
    style="text-transform: uppercase;"
    required>
</label>
<br>
<label>
    Contraseña
    <input 
    type="password" 
    name="password" 
    minlength="8"
    style="text-transform: lowercase;"
    required>
</label>
<br>
<label>
   Selecciona el módulo:
   <select name="modulos">
    <option value="">--Selecciona una opción--</option>
    <option value="Administración">Administración</option>
    <option value="Secretaria">Secretaria</option>
    </select>
</label>
<br>
    <button type="submit" name="registro">Registrar usuario</button>

</form>
</html>

<?php

if (isset($_POST["registro"])) {
//Recibimos los datos del usuario y los guardamos en variables.
$nombres=$_POST["nombres"];
$apellidos=$_POST["apellidos"];
$usuario=strtoupper($_POST["user"]); //Convertimos a mayuscula
$contraseña=strtolower($_POST["password"]); //Convertimos a minuscula
$modulos=$_POST["modulos"];
//Creamos un array vacio para guardar errores:
$errores=[];
//Empezamos a validar los datos con funciones.
//Aqui validamos con la funcion strlen, la cual nos muestra la longitud de una cadena:
if (strlen($usuario) > 10) {
$errores[] = "El nombre de usuario no debe exceder los 10 caracteres";
}

if (strlen($contraseña) < 8) {
$errores[] = "La contraseña es de minimo 8 caracteres";
}

if (empty($modulos)){
$errores[] = "Debes seleccionar un módulo";
}

//Luego, si no hay errores, continuamos con el registro exitoso:
if (empty($errores)) {
   echo "<h3 style='text-align: center; margin-top: 200px;'>¡Registro exitoso!</h3>";
   echo "<p style='text-align: center;'>Bienvenido(a) ".$nombres." ".$apellidos."</p>";
   echo "<p style='text-align: center;'>Has entrado al modulo: ".$modulos."</p>";
//Si existen errores, los mostramos en pantalla:
}else{
   echo "<p style=text-align:center;'>Los siguientes datos contienen error:</p>";
foreach ($errores as $error){
   echo "<p>".$error."</p>";
}
}
}
?>