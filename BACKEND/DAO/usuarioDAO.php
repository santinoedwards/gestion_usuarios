<?php

// Importa la conexión a la base de datos
require_once __DIR__ . '/../config/database.php';

// Obtener todos los usuarios
function getUsuarios() {

  // Se conecta a la base
  $conn = conectar();

  // Ejecuta la consulta
  $res = $conn->query("SELECT * FROM usuarios");

  // Devuelve los datos en formato array
  return $res->fetch_all(MYSQLI_ASSOC);
}

// Obtener un usuario por ID
function getUsuario($id) {

  $conn = conectar();

  // Consulta preparada (más segura)
  $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");

  // Vincula el parámetro
  $stmt->bind_param("i", $id);

  // Ejecuta la consulta
  $stmt->execute();

  // Devuelve un solo registro
  return $stmt->get_result()->fetch_assoc();
}

function agregar_usuario($nombre,$correo){

  $conn = conectar();

  $stmt=$conn->prepare("INSERT into usuarios (nombre,email) values (?,?);");

  $stmt->bind_param("ss", $nombre, $correo);

  return $stmt->execute();
}

    function eliminar_usuario($id){

      $conn = conectar();
    
      $stmt=$conn->prepare("DELETE from usuarios where id=?;");
    
      $stmt->bind_param("i", $id);
    
      return $stmt->execute();
    }

    function modificar_usuario($id,$nombre,$correo){

    $conn = conectar();

    $stmt=$conn->prepare("UPDATE usuarios set nombre=?, email=? where id=?;");

    $stmt->bind_param("ssi", $nombre, $correo, $id);

    return $stmt->execute();
    }