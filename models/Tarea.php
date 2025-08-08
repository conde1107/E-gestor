<?php
require_once __DIR__ . '/../config/database.php';

class Tarea {
    private $db;

    public function __construct() {
        $this->db = conectar(); // Usamos conectar una sola vez
    }

    // Obtener todas las tareas sin relaciones
    public function obtenerTodas() {
        $stmt = $this->db->query("SELECT * FROM tareas");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener todas las tareas con datos de proyecto y usuario
    public function obtenerTodasConRelaciones() {
        $stmt = $this->db->query("
            SELECT 
                tareas.id,
                tareas.titulo,
                tareas.descripcion,
                tareas.estado,
                tareas.fecha_inicio,
                tareas.fecha_fin,
                proyectos.nombre AS nombre_proyecto,
                usuarios.nombre AS nombre_usuario
            FROM tareas
            LEFT JOIN proyectos ON tareas.proyecto_id = proyectos.id
            LEFT JOIN usuarios ON tareas.usuario_id = usuarios.id
            ORDER BY tareas.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener tareas asignadas a un usuario
    public function obtenerPorUsuarioConProyecto($usuario_id) {
        $stmt = $this->db->prepare("
            SELECT 
                tareas.id,
                tareas.titulo,
                tareas.descripcion,
                tareas.estado,
                tareas.fecha_inicio,
                tareas.fecha_fin,
                proyectos.nombre AS nombre_proyecto,
                usuarios.nombre AS nombre_usuario
            FROM tareas
            LEFT JOIN proyectos ON tareas.proyecto_id = proyectos.id
            LEFT JOIN usuarios ON tareas.usuario_id = usuarios.id
            WHERE tareas.usuario_id = ?
            ORDER BY tareas.id DESC
        ");
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear una nueva tarea
    public function crear($titulo, $descripcion, $proyecto_id, $usuario_id = null) {
        $stmt = $this->db->prepare("
            INSERT INTO tareas (titulo, descripcion, proyecto_id, usuario_id, estado, fecha_inicio)
            VALUES (?, ?, ?, ?, 'incompleta', NOW())
        ");
        $stmt->execute([$titulo, $descripcion, $proyecto_id, $usuario_id]);
    }

    // Obtener una tarea por ID
    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM tareas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar una tarea existente
    public function actualizar($id, $titulo, $descripcion, $proyecto_id, $usuario_id = null) {
        $stmt = $this->db->prepare("
            UPDATE tareas 
            SET titulo = ?, descripcion = ?, proyecto_id = ?, usuario_id = ?
            WHERE id = ?
        ");
        $stmt->execute([$titulo, $descripcion, $proyecto_id, $usuario_id, $id]);
    }

    // Eliminar una tarea
    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM tareas WHERE id = ?");
        $stmt->execute([$id]);
    }

    // Cambiar estado de una tarea: completa/incompleta
    public function cambiarEstado($tarea_id, $nuevoEstado) {
        if ($nuevoEstado === 'completa') {
            $stmt = $this->db->prepare("
                UPDATE tareas 
                SET estado = ?, fecha_fin = NOW() 
                WHERE id = ?
            ");
        } else {
            $stmt = $this->db->prepare("
                UPDATE tareas 
                SET estado = ?, fecha_fin = NULL 
                WHERE id = ?
            ");
        }
        $stmt->execute([$nuevoEstado, $tarea_id]);
    }
}
