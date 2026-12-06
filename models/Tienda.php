<?php

class Tienda
{
    private $conn;
    private $table = "tiendas";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Listar todas
    public function getAll()
    {
        $sql = "SELECT * FROM {$this->table}";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar por ID
    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE id_tienda = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear
    public function create($data)
    {
        $sql = "INSERT INTO tiendas
                (
                    id_tienda,
                    nombre_tienda,
                    direcc_tienda,
                    ciudad,
                    estado,
                    pais,
                    cod_postal,
                    terminos
                )
                VALUES (?,?,?,?,?,?,?,?)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data['id_tienda'],
            $data['nombre_tienda'],
            $data['direcc_tienda'],
            $data['ciudad'],
            $data['estado'],
            $data['pais'],
            $data['cod_postal'],
            $data['terminos']
        ]);
    }

    // Actualizar
    public function update($id,$data)
    {
        $sql = "UPDATE tiendas
                SET
                    nombre_tienda=?,
                    direcc_tienda=?,
                    ciudad=?,
                    estado=?,
                    pais=?,
                    cod_postal=?,
                    terminos=?
                WHERE id_tienda=?";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data['nombre_tienda'],
            $data['direcc_tienda'],
            $data['ciudad'],
            $data['estado'],
            $data['pais'],
            $data['cod_postal'],
            $data['terminos'],
            $id
        ]);
    }

    // Eliminar
    public function delete($id)
    {
        $sql = "DELETE FROM tiendas
                WHERE id_tienda = ?";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([$id]);
    }
}