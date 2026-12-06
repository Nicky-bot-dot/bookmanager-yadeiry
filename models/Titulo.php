<?php

class Titulo
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $sql = "
            SELECT
                t.*,
                p.nombre_pub
            FROM titulos t
            LEFT JOIN publicadores p
                ON t.id_pub = p.id_pub
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM titulos
                WHERE id_titulo = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "
        INSERT INTO titulos
        (
            id_titulo,
            titulo,
            tipo,
            id_pub,
            precio,
            avance,
            total_ventas,
            notas,
            fecha_pub,
            contrato
        )
        VALUES (?,?,?,?,?,?,?,?,?,?)
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data['id_titulo'],
            $data['titulo'],
            $data['tipo'],
            $data['id_pub'],
            $data['precio'],
            $data['avance'],
            $data['total_ventas'],
            $data['notas'],
            $data['fecha_pub'],
            $data['contrato']
        ]);
    }

    public function update($id,$data)
    {
        $sql = "
        UPDATE titulos
        SET
            titulo=?,
            tipo=?,
            id_pub=?,
            precio=?,
            avance=?,
            total_ventas=?,
            notas=?,
            fecha_pub=?,
            contrato=?
        WHERE id_titulo=?
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $data['titulo'],
            $data['tipo'],
            $data['id_pub'],
            $data['precio'],
            $data['avance'],
            $data['total_ventas'],
            $data['notas'],
            $data['fecha_pub'],
            $data['contrato'],
            $id
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM titulos
                WHERE id_titulo=?";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([$id]);
    }
}