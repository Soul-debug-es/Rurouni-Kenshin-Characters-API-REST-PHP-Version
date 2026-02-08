<?php
class Connection {
    protected $dbh;
    protected function Connect() {
        try {
            $connection = $this->dbh = new PDO("mysql:host=localhost;dbname=personajes", "root", "");
            return $connection;
        } catch(Exception $e) {
            print "¡Error de conexión!: ". $e->getMessage() ."<br/>";
            die();
        } 
    }

    public function set_names() {
        return $this->dbh->query("SET NAMES 'utf8'");
    }
}
?>