<?php
declare(strict_types=1);

/**
 * Modelo Tienda: encapsula el CRUD de la tabla `tiendas`.
 * Todas las consultas usan sentencias preparadas.
 */
class Tienda
{
    private PDO $db;

    // Propiedades privadas que reflejan las columnas de la tabla.
    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ---------- Getters ---------- */
    public function getIdTienda(): string { return $this->id_tienda; }
    public function getNombreTienda(): string { return $this->nombre_tienda; }
    public function getDireccTienda(): string { return $this->direcc_tienda; }
    public function getCiudad(): string { return $this->ciudad; }
    public function getEstado(): string { return $this->estado; }
    public function getPais(): string { return $this->pais; }
    public function getCodPostal(): string { return $this->cod_postal; }
    public function getTerminos(): string { return $this->terminos; }

    /* ---------- Setters ---------- */
    public function setIdTienda(string $v): void { $this->id_tienda = trim($v); }
    public function setNombreTienda(string $v): void { $this->nombre_tienda = trim($v); }
    public function setDireccTienda(string $v): void { $this->direcc_tienda = trim($v); }
    public function setCiudad(string $v): void { $this->ciudad = trim($v); }
    public function setEstado(string $v): void { $this->estado = strtoupper(trim($v)); }
    public function setPais(string $v): void { $this->pais = strtoupper(trim($v)); }
    public function setCodPostal(string $v): void { $this->cod_postal = trim($v); }
    public function setTerminos(string $v): void { $this->terminos = trim($v); }

    /** Carga las propiedades del objeto desde un arreglo (por ejemplo $_POST). */
    private function cargar(array $d): void
    {
        $this->setIdTienda((string)($d['id_tienda'] ?? $this->id_tienda));
        $this->setNombreTienda((string)($d['nombre_tienda'] ?? ''));
        $this->setDireccTienda((string)($d['direcc_tienda'] ?? ''));
        $this->setCiudad((string)($d['ciudad'] ?? ''));
        $this->setEstado((string)($d['estado'] ?? ''));
        $this->setPais((string)($d['pais'] ?? ''));
        $this->setCodPostal((string)($d['cod_postal'] ?? ''));
        $this->setTerminos((string)($d['terminos'] ?? ''));
    }

    /**
     * Validaciones básicas. Devuelve un arreglo de errores (vacío si todo está bien).
     */
    public function validar(array $d, bool $esNuevo = true): array
    {
        $this->cargar($d);
        $e = [];

        if ($esNuevo) {
            if ($this->id_tienda === '') {
                $e[] = 'El ID de la tienda es obligatorio.';
            } elseif (mb_strlen($this->id_tienda) > 4) {
                $e[] = 'El ID de la tienda no puede tener más de 4 caracteres.';
            } elseif ($this->getById($this->id_tienda) !== null) {
                $e[] = 'Ya existe una tienda con ese ID.';
            }
        }

        $campos = [
            ['nombre_tienda', 'El nombre de la tienda', 40],
            ['direcc_tienda', 'La dirección', 40],
            ['ciudad', 'La ciudad', 15],
            ['estado', 'El estado', 2],
            ['pais', 'El país', 3],
            ['cod_postal', 'El código postal', 5],
            ['terminos', 'Los términos', 6],
        ];
        foreach ($campos as [$prop, $etiqueta, $max]) {
            $valor = $this->$prop;
            if ($valor === '') {
                $e[] = "$etiqueta no puede estar vacío.";
            } elseif (mb_strlen($valor) > $max) {
                $e[] = "$etiqueta no puede superar $max caracteres.";
            }
        }

        return $e;
    }

    /* ---------- CRUD ---------- */

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY nombre_tienda ASC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    public function create(array $datos): bool
    {
        $this->cargar($datos);
        $sql = 'INSERT INTO tiendas
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                    (:id, :nombre, :direcc, :ciudad, :estado, :pais, :cp, :terminos)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'       => $this->id_tienda,
            ':nombre'   => $this->nombre_tienda,
            ':direcc'   => $this->direcc_tienda,
            ':ciudad'   => $this->ciudad,
            ':estado'   => $this->estado,
            ':pais'     => $this->pais,
            ':cp'       => $this->cod_postal,
            ':terminos' => $this->terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->cargar($datos);
        $sql = 'UPDATE tiendas SET
                    nombre_tienda = :nombre,
                    direcc_tienda = :direcc,
                    ciudad        = :ciudad,
                    estado        = :estado,
                    pais          = :pais,
                    cod_postal    = :cp,
                    terminos      = :terminos
                WHERE id_tienda = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'       => $id,
            ':nombre'   => $this->nombre_tienda,
            ':direcc'   => $this->direcc_tienda,
            ':ciudad'   => $this->ciudad,
            ':estado'   => $this->estado,
            ':pais'     => $this->pais,
            ':cp'       => $this->cod_postal,
            ':terminos' => $this->terminos,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute([':id' => $id]);
    }

    /** Cantidad de registros de ventas asociados (la BD es MyISAM, sin llaves foráneas). */
    public function contarVentas(string $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM ventas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        $ventas = (int)$stmt->fetchColumn();

        $stmt = $this->db->prepare('SELECT COUNT(*) FROM detalle_venta WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        return $ventas + (int)$stmt->fetchColumn();
    }

    public function contar(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas');
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
