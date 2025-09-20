<?php

class Database
{
    public $con;

    public function __construct()
    {
        $this->con = new mysqli(
            "localhost",
            "root",
            "",
            "db_kasir"
        );
        if ($this->con->connect_error) {
            die("Connection failed: " . $this->con->connect_error);
        }
    }
}

?>