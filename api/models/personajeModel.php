<?php
class Personaje extends Connection {
    public function get_personajes() {
        $connection = parent::connect();
        parent::set_names();
        $sql = "SELECT id, nombreCompleto, edad, altura, peso FROM personaje";
        $sql = $connection->prepare($sql);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_personaje_por_id($id) {
        $connection = parent::connect();
        parent::set_names();
        $sql = "SELECT id, nombreCompleto, edad, altura, peso FROM personaje WHERE id = ?";
        $sql = $connection->prepare($sql);
        $sql->bindValue(1, $id);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert_personaje($nombreCompleto, $edad, $altura, $peso) {
        $connection = parent::connect();
        parent::set_names();
        $sql = "INSERT INTO personaje (nombreCompleto, edad, altura, peso) VALUES (?, ?, ?, ?)";
        $sql = $connection->prepare($sql);
        $sql->bindValue(1, $nombreCompleto);
        $sql->bindValue(2, $edad);
        $sql->bindValue(3, $altura);
        $sql->bindValue(4, $peso);
        $sql->execute();
        return $connection->lastInsertId();
    }

    public function update_personaje($id, $nombreCompleto, $edad, $altura, $peso) {
        $connection = parent::connect();
        parent::set_names();
        $sql = "UPDATE personaje SET nombreCompleto = ?, edad = ?, altura = ?, peso = ? WHERE id = ?";
        $sql = $connection->prepare($sql);
        $sql->bindValue(1, $nombreCompleto);
        $sql->bindValue(2, $edad);
        $sql->bindValue(3, $altura);
        $sql->bindValue(4, $peso);
        $sql->bindValue(5, $id);
        $sql->execute();
        return $sql->rowCount();
    }

    public function delete_personaje($id) {
        $connection = parent::connect();
        parent::set_names();
        $sql = "DELETE FROM personaje WHERE id = ?";
        $sql = $connection->prepare($sql);
        $sql->bindValue(1, $id);
        $sql->execute();
        return $sql->rowCount();
    }
}
?>