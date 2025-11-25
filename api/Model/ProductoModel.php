<?php

class ProductoModel {

    private $db;

    public function __construct() {
        $this->db = new PDO('mysql:host=localhost;dbname=tienda;charset=utf8', 'root', '1234');
    }

    public function getAll() {
        $query = $this->db->prepare("SELECT * FROM producto");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function get($id) {
        $query = $this->db->prepare("SELECT * FROM producto WHERE id_producto = ?");
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function insert($nombre, $precio, $descripcion) {
        $query = $this->db->prepare("INSERT INTO producto(nombre, precio, descripcion) VALUES(?,?,?)");
        $query->execute([$nombre, $precio, $descripcion]);
        return $this->db->lastInsertId();
    }

    public function update($id, $nombre, $precio, $descripcion) {
        $query = $this->db->prepare("UPDATE producto SET nombre=?, precio=?, descripcion=? WHERE id_producto=?");
        $query->execute([$nombre, $precio, $descripcion, $id]);
    }
}
