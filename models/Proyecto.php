<?php
require_once __DIR__ . '/../config/database.php';

class Proyecto {
    private $db;

    public function __construct() {
        $this->db = conectar();
    }

    // Obtener proyectos asignados al usuario desde la tabla intermedia
    public function obtenerPorUsuario($usuario_id) {
        $stmt = $this->db->prepare("
            SELECT p.*
            FROM proyectos p
            INNER JOIN proyecto_usuario pu ON pu.proyecto_id = p.id
            WHERE pu.usuario_id = ?
        ");
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener todos los proyectos (para admins)
    public function obtenerTodos() {
        $stmt = $this->db->query("SELECT * FROM proyectos");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($nombre, $descripcion) {
        $stmt = $this->db->prepare("INSERT INTO proyectos (nombre, descripcion) VALUES (?, ?)");
        $stmt->execute([$nombre, $descripcion]);
        return $this->db->lastInsertId();
    }

    public function asignarUsuario($proyecto_id, $usuario_id) {
        $stmt = $this->db->prepare("INSERT INTO proyecto_usuario (proyecto_id, usuario_id) VALUES (?, ?)");
        return $stmt->execute([$proyecto_id, $usuario_id]);
    }

    public function eliminar($id) {
        // Elimina primero las relaciones
        $this->db->prepare("DELETE FROM proyecto_usuario WHERE proyecto_id = ?")->execute([$id]);
        return $this->db->prepare("DELETE FROM proyectos WHERE id = ?")->execute([$id]);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM proyectos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC); // Devuelve false si no encuentra
    }

    public function actualizar($id, $nombre, $descripcion) {
        $stmt = $this->db->prepare("UPDATE proyectos SET nombre = ?, descripcion = ? WHERE id = ?");
        return $stmt->execute([$nombre, $descripcion, $id]);
    }

    public function eliminarAsignaciones($proyecto_id) {
        $stmt = $this->db->prepare("DELETE FROM proyecto_usuario WHERE proyecto_id = ?");
        return $stmt->execute([$proyecto_id]);
    }

    public function obtenerUsuariosAsignados($proyecto_id) {
        $stmt = $this->db->prepare("
            SELECT u.id, u.nombre
            FROM usuarios u
            INNER JOIN proyecto_usuario pu ON pu.usuario_id = u.id
            WHERE pu.proyecto_id = ?
        ");
        $stmt->execute([$proyecto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
