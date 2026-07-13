<?php

// Importa el DAO
require_once __DIR__ . '/dao/UsuarioDAO.php';

// Indica que la respuesta será JSON
header('Content-Type: application/json');

// Obtiene el parámetro action de la URL
$action = $_GET['action'] ?? '';

// Estructura de control principal
switch ($action) {

case 'usuarios':
      // Devuelve todos los usuarios
    echo json_encode(getUsuarios());
    break;

case 'usuario':
      // Verifica si viene el ID
    if (isset($_GET['id'])) {

        echo json_encode(getUsuario($_GET['id']));

    } else {
        echo json_encode(["error" => "Falta id"]);
    }
    break;

    case 'agregar_usuario':

    $nombre = $_GET['nombre'] ?? '';

    $correo = $_GET['correo'] ?? '';

    if ($nombre && $correo) {

        $ok = agregar_usuario($nombre, $correo);

        echo json_encode($ok);

    } else {

        echo json_encode(false);

    }
    break;

    case 'eliminar_usuario':
        if (isset($_GET['id'])) {
            $ok = eliminar_usuario($_GET['id']);
            echo json_encode($ok);
        } else {
            echo json_encode(["error" => "Falta id"]);
        }
        break;

        case 'editar_usuario':
            $id = $_GET['id'] ?? '';
            $nombre = $_GET['nombre'] ?? '';
            $correo = $_GET['correo'] ?? '';

            if ($id && $nombre && $correo) {
                // Aquí deberías implementar la función editar_usuario en tu DAO
                $ok = editar_usuario($id, $nombre, $correo);
                echo json_encode($ok);
            } else {
                echo json_encode(["error" => "Faltan parámetros"]);
            }
            break;
    default:
    echo json_encode(["error" => "Ruta no válida"]);

        }   