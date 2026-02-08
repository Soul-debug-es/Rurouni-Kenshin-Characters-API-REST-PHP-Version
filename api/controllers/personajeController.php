<?php
header('Content-Type: application/json');

require_once("../config/connection.php");
require_once("../models/personajeModel.php");

$personaje = new Personaje();
$body = json_decode(file_get_contents("php://input"), true);

switch ($_GET["op"]) {
    case "GetAll":
        $datos = $personaje->get_personajes();
        if ($datos === false) {
            echo json_encode(["error" => "Error al obtener los personajes."]);
        } else {
            echo json_encode(["data" => $datos]);
        }
        break;

    case "GetById":
        $id = isset($body["id"]) ? $body["id"] : null;
        if (!$id) {
            echo json_encode(["error" => "El ID es requerido."]);
            break;
        }
        $datos = $personaje->get_personaje_por_id($id);
        if ($datos === false) {
            echo json_encode(["error" => "Error al buscar el personaje."]);
        } elseif (empty($datos)) {
            echo json_encode(["message" => "Personaje no encontrado."]);
        } else {
            echo json_encode(["data" => $datos]);
        }
        break;

    case "Insert":
        $nombreCompleto = $body["nombreCompleto"] ?? null;
        $edad = $body["edad"] ?? null;
        $altura = $body["altura"] ?? null;
        $peso = $body["peso"] ?? null;

        if (!$nombreCompleto || !$edad || !$altura || !$peso) {
            echo json_encode(["error" => "Todos los campos son obligatorios."]);
            break;
        }

        $resultado = $personaje->insert_personaje($nombreCompleto, $edad, $altura, $peso);
        if ($resultado) {
            echo json_encode(["message" => "Personaje creado correctamente.", "data" => ["idInsertado" => $resultado]]);
        } else {
            echo json_encode(["error" => "Error al crear el personaje."]);
        }
        break;

    case "Update":
        $id = $body["id"] ?? null;
        $nombreCompleto = $body["nombreCompleto"] ?? null;
        $edad = $body["edad"] ?? null;
        $altura = $body["altura"] ?? null;
        $peso = $body["peso"] ?? null;

        if (!$id || !$nombreCompleto || !$edad || !$altura || !$peso) {
            echo json_encode(["error" => "Todos los campos son obligatorios."]);
            break;
        }

        $resultado = $personaje->update_personaje($id, $nombreCompleto, $edad, $altura, $peso);
        if ($resultado) {
            echo json_encode(["message" => "Personaje actualizado correctamente."]);
        } else {
            echo json_encode(["error" => "Personaje no encontrado o no se pudo actualizar."]);
        }
        break;

    case "Delete":
        $id = $body["id"] ?? null;

        if (!$id) {
            echo json_encode(["error" => "El ID es requerido."]);
            break;
        }

        $resultado = $personaje->delete_personaje($id);
        if ($resultado) {
            echo json_encode(["message" => "Personaje eliminado correctamente."]);
        } else {
            echo json_encode(["error" => "Personaje no encontrado o no se pudo eliminar."]);
        }
        break;

    default:
        echo json_encode(["error" => "Operación no válida."]);
        break;
}
?>