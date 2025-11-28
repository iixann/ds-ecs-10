<?php
namespace App\Models;

use App\Database\Database;

class AutoModel {
    private const NOMBRE_CLASE = AutoModel::class;
    
    public $Id;
    public $Marca;
    public $Modelo;
    public $Version;
    public $Anio;
    
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function obtenerTodos() {
        $stmt = $this->db->prepare("SELECT * FROM autos");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::NOMBRE_CLASE);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM autos WHERE Id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchObject(self::NOMBRE_CLASE);
    }

    public function agregar($data) {
        $stmt = $this->db->prepare("INSERT INTO autos (Marca, Modelo, Version, Anio) VALUES (:marca, :modelo, :version, :anio)");
        return $stmt->execute([
            'marca' => $data['marca'],
            'modelo' => $data['modelo'],
            'version' => $data['version'],
            'anio' => $data['anio']
        ]);
    }

    public function actualizar($id, $data) {
        $stmt = $this->db->prepare("UPDATE autos SET Marca = :marca, Modelo = :modelo,
        Version = :version, Anio = :anio WHERE Id = :id");
        return $stmt->execute([
            'id' => $id,
            'marca' => $data['marca'],
            'modelo' => $data['modelo'],
            'version' => $data['version'],
            'anio' => $data['anio']
        ]);
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM autos WHERE Id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
