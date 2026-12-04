<?php
class Titulo {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // LEER TODOS: Trae todos los libros con su editorial y autores
    public function obtenerTodos() {
        $sql = "SELECT 
                    t.*,
                    p.nombre_pub AS editorial,
                    GROUP_CONCAT(DISTINCT CONCAT(TRIM(a.nombre), ' ', TRIM(a.apellido)) SEPARATOR ', ') AS autores
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                LEFT JOIN titulo_autor ta ON t.id_titulo = ta.id_titulo
                LEFT JOIN autores a ON ta.id_autor = a.id_autor
                GROUP BY t.id_titulo
                ORDER BY t.titulo ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // LEER POR TIENDA: Filtra los libros disponibles en una librería específica
    public function obtenerPorTienda($id_tienda) {
        $sql = "SELECT 
                    t.*,
                    p.nombre_pub AS editorial,
                    GROUP_CONCAT(DISTINCT CONCAT(TRIM(a.nombre), ' ', TRIM(a.apellido)) SEPARATOR ', ') AS autores
                FROM titulos t
                INNER JOIN detalle_venta dv ON t.id_titulo = dv.id_titulo
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                LEFT JOIN titulo_autor ta ON t.id_titulo = ta.id_titulo
                LEFT JOIN autores a ON ta.id_autor = a.id_autor
                WHERE dv.id_tienda = :id_tienda
                GROUP BY t.id_titulo
                ORDER BY t.titulo ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_tienda' => $id_tienda]);
        return $stmt->fetchAll();
    }

    // LEER UNO: Busca un libro por su ID
    public function obtenerPorId($id_titulo) {
        $sql = "SELECT * FROM titulos WHERE id_titulo = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id_titulo]);
        return $stmt->fetch();
    }

    // CREAR: Inserta un nuevo libro
    public function crear($datos) {
        $sql = "INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato) 
                VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, NOW(), '1')";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id_titulo'    => $datos['id_titulo'],
            ':titulo'       => $datos['titulo'],
            ':tipo'         => $datos['tipo'],
            ':id_pub'       => $datos['id_pub'],
            ':precio'       => $datos['precio'] !== '' ? $datos['precio'] : null,
            ':avance'       => $datos['avance'] ?? 0,
            ':total_ventas' => $datos['total_ventas'] ?? 0,
            ':notas'        => $datos['notas']
        ]);
    }

    // ACTUALIZAR: Modifica un libro existente
    public function actualizar($id_titulo, $datos) {
        $sql = "UPDATE titulos SET 
                    titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    notas = :notas
                WHERE id_titulo = :id_titulo";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':titulo'    => $datos['titulo'],
            ':tipo'      => $datos['tipo'],
            ':id_pub'    => $datos['id_pub'],
            ':precio'    => $datos['precio'] !== '' ? $datos['precio'] : null,
            ':notas'     => $datos['notas'],
            ':id_titulo' => $id_titulo
        ]);
    }

    // ELIMINAR: Borra un libro por su ID
    public function eliminar($id_titulo) {
        $sql = "DELETE FROM titulos WHERE id_titulo = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id_titulo]);
    }

    // EXTRA: Trae las editoriales para llenar los <select> de crear/editar
    public function obtenerPublicadores() {
        $stmt = $this->pdo->query("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC");
        return $stmt->fetchAll();
    }
}
?>
