<?php
declare(strict_types=1);

/**
 * Modelo Titulo (libro): encapsula el CRUD de la tabla `titulos`
 * y la carga de editoriales desde `publicadores`.
 */
class Titulo
{
    private PDO $db;

    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $total_ventas = null;
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '1';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ---------- Getters ---------- */
    public function getIdTitulo(): string { return $this->id_titulo; }
    public function getTitulo(): string { return $this->titulo; }
    public function getTipo(): string { return $this->tipo; }
    public function getIdPub(): string { return $this->id_pub; }
    public function getPrecio(): ?float { return $this->precio; }
    public function getAvance(): ?float { return $this->avance; }
    public function getTotalVentas(): ?int { return $this->total_ventas; }
    public function getNotas(): string { return $this->notas; }
    public function getFechaPub(): string { return $this->fecha_pub; }
    public function getContrato(): string { return $this->contrato; }

    /* ---------- Setters ---------- */
    public function setIdTitulo(string $v): void { $this->id_titulo = strtoupper(trim($v)); }
    public function setTitulo(string $v): void { $this->titulo = trim($v); }
    public function setTipo(string $v): void { $this->tipo = trim($v); }
    public function setIdPub(string $v): void { $this->id_pub = trim($v); }
    public function setPrecio(?float $v): void { $this->precio = $v; }
    public function setAvance(?float $v): void { $this->avance = $v; }
    public function setTotalVentas(?int $v): void { $this->total_ventas = $v; }
    public function setNotas(string $v): void { $this->notas = trim($v); }
    public function setFechaPub(string $v): void { $this->fecha_pub = trim($v); }
    public function setContrato(string $v): void { $this->contrato = trim($v); }

    /** Convierte '' en null y el resto en número (o null si no es numérico). */
    private static function numero(mixed $v): ?float
    {
        $v = trim((string)$v);
        return ($v !== '' && is_numeric($v)) ? (float)$v : null;
    }

    private function cargar(array $d): void
    {
        $this->setIdTitulo((string)($d['id_titulo'] ?? $this->id_titulo));
        $this->setTitulo((string)($d['titulo'] ?? ''));
        $this->setTipo((string)($d['tipo'] ?? ''));
        $this->setIdPub((string)($d['id_pub'] ?? ''));
        $this->setPrecio(self::numero($d['precio'] ?? ''));
        $this->setAvance(self::numero($d['avance'] ?? ''));
        $ventas = self::numero($d['total_ventas'] ?? '');
        $this->setTotalVentas($ventas === null ? null : (int)$ventas);
        $this->setNotas((string)($d['notas'] ?? ''));
        $this->setFechaPub((string)($d['fecha_pub'] ?? ''));
        $this->setContrato((string)($d['contrato'] ?? '1'));
    }

    /** Devuelve la lista de errores de validación (vacía si todo es correcto). */
    public function validar(array $d, bool $esNuevo = true): array
    {
        $this->cargar($d);
        $e = [];

        if ($esNuevo) {
            if ($this->id_titulo === '') {
                $e[] = 'El ID del título es obligatorio.';
            } elseif (mb_strlen($this->id_titulo) > 6) {
                $e[] = 'El ID del título no puede tener más de 6 caracteres.';
            } elseif ($this->getById($this->id_titulo) !== null) {
                $e[] = 'Ya existe un título con ese ID.';
            }
        }

        if ($this->titulo === '') {
            $e[] = 'El título no puede estar vacío.';
        } elseif (mb_strlen($this->titulo) > 60) {
            $e[] = 'El título no puede superar 60 caracteres.';
        }

        if ($this->tipo === '') {
            $e[] = 'El tipo es obligatorio.';
        } elseif (mb_strlen($this->tipo) > 15) {
            $e[] = 'El tipo no puede superar 15 caracteres.';
        }

        if ($this->id_pub === '' || !$this->existeEditorial($this->id_pub)) {
            $e[] = 'Selecciona una editorial válida.';
        }

        // Los campos numéricos son opcionales, pero si vienen deben ser válidos.
        foreach (['precio' => 'El precio', 'avance' => 'El avance', 'total_ventas' => 'El total de ventas'] as $campo => $etq) {
            $crudo = trim((string)($d[$campo] ?? ''));
            if ($crudo !== '' && !is_numeric($crudo)) {
                $e[] = "$etq debe ser un número.";
            }
        }
        if ($this->precio !== null && $this->precio < 0) {
            $e[] = 'El precio no puede ser negativo.';
        }
        if ($this->avance !== null && $this->avance < 0) {
            $e[] = 'El avance no puede ser negativo.';
        }
        if ($this->total_ventas !== null && $this->total_ventas < 0) {
            $e[] = 'El total de ventas no puede ser negativo.';
        }

        if (mb_strlen($this->notas) > 255) {
            $e[] = 'Las notas no pueden superar 255 caracteres.';
        }

        $fecha = DateTime::createFromFormat('Y-m-d', $this->fecha_pub);
        if ($fecha === false || $fecha->format('Y-m-d') !== $this->fecha_pub) {
            $e[] = 'La fecha de publicación no es válida.';
        }

        if (!in_array($this->contrato, ['0', '1'], true)) {
            $e[] = 'El contrato debe ser Sí o No.';
        }

        return $e;
    }

    /* ---------- CRUD ---------- */

    /** Lista de títulos con el nombre de su editorial. */
    public function getAll(): array
    {
        $sql = 'SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.titulo ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    public function create(array $datos): bool
    {
        $this->cargar($datos);
        $sql = 'INSERT INTO titulos
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                    (:id, :titulo, :tipo, :pub, :precio, :avance, :ventas, :notas, :fecha, :contrato)';
        return $this->db->prepare($sql)->execute($this->parametros(true));
    }

    public function update(string $id, array $datos): bool
    {
        $this->cargar($datos);
        $this->id_titulo = $id;
        $sql = 'UPDATE titulos SET
                    titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha,
                    contrato     = :contrato
                WHERE id_titulo = :id';
        return $this->db->prepare($sql)->execute($this->parametros(true));
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute([':id' => $id]);
    }

    /** Parámetros comunes para INSERT/UPDATE, con tipos correctos para NULL y números. */
    private function parametros(bool $conId): array
    {
        return [
            ':id'       => $this->id_titulo,
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':pub'      => $this->id_pub,
            ':precio'   => $this->precio,
            ':avance'   => $this->avance,
            ':ventas'   => $this->total_ventas,
            ':notas'    => $this->notas,
            ':fecha'    => $this->fecha_pub . ' 12:00:00',
            ':contrato' => $this->contrato,
        ];
    }

    /* ---------- Apoyo para formularios y relaciones ---------- */

    /** Editoriales para el <select> de id_pub (reto de la semana 2). */
    public function getEditoriales(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function existeEditorial(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Tipos ya existentes, para sugerirlos en el formulario. */
    public function getTipos(): array
    {
        $stmt = $this->db->prepare('SELECT DISTINCT tipo FROM titulos ORDER BY tipo ASC');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Registros relacionados (ventas, autores, derechos) que impiden borrar sin dejar huérfanos. */
    public function contarRelaciones(string $id): int
    {
        $total = 0;
        foreach (['detalle_venta', 'titulo_autor', 'derechos'] as $tabla) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM $tabla WHERE id_titulo = :id");
            $stmt->execute([':id' => $id]);
            $total += (int)$stmt->fetchColumn();
        }
        return $total;
    }

    public function contar(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos');
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
