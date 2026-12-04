<?php
class Tienda {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    
    public function obtenerTodas() {
        $sql = "SELECT 
                    ti.*,
                    COUNT(DISTINCT dv.id_titulo) AS total_libros
                FROM tiendas ti
                LEFT JOIN detalle_venta dv ON ti.id_tienda = dv.id_tienda
                GROUP BY ti.id_tienda
                ORDER BY ti.nombre_tienda ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

   
    public function obtenerPorId($id_tienda) {
        $sql = "SELECT * FROM tiendas WHERE id_tienda = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id_tienda]);
        return $stmt->fetch();
    }

    // CREAR: Inserta una nueva tienda
    public function crear($datos) {
        $sql = "INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) 
                VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id_tienda'     => $datos['id_tienda'],
            ':nombre_tienda' => $datos['nombre_tienda'],
            ':direcc_tienda' => $datos['direcc_tienda'],
            ':ciudad'        => $datos['ciudad'],
            ':estado'        => $datos['estado'],
            ':pais'          => $datos['pais'],
            ':cod_postal'    => $datos['cod_postal'],
            ':terminos'      => $datos['terminos']
        ]);
    }

    
    public function actualizar($id_tienda, $datos) {
        $sql = "UPDATE tiendas SET 
                    nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id_tienda";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nombre_tienda' => $datos['nombre_tienda'],
            ':direcc_tienda' => $datos['direcc_tienda'],
            ':ciudad'        => $datos['ciudad'],
            ':estado'        => $datos['estado'],
            ':pais'          => $datos['pais'],
            ':cod_postal'    => $datos['cod_postal'],
            ':terminos'      => $datos['terminos'],
            ':id_tienda'     => $id_tienda
        ]);
    }

    
    public function eliminar($id_tienda) {
        $sql = "DELETE FROM tiendas WHERE id_tienda = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id_tienda]);
    }
}
?>
