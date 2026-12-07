<?php
/**
 * Modelo Titulo (libro)
 * Lógica de negocio y acceso a la tabla `titulos`.
 * Todas las consultas usan sentencias preparadas (PDO).
 */
class Titulo
{
    private PDO $db;
    private string $tabla = 'titulos';

    // Valores de `tipo` que existen en la base de datos del profesor
    public const TIPOS = ['business', 'mod_cook', 'popular_comp', 'psychology', 'trad_cook', 'UNDECIDED'];

    // Propiedades privadas (encapsulamiento)
    private string  $id_titulo    = '';
    private string  $titulo       = '';
    private string  $tipo         = '';
    private string  $id_pub       = '';
    private ?float  $precio       = null;
    private ?float  $avance       = null;
    private ?int    $total_ventas = null;
    private string  $notas        = '';
    private string  $fecha_pub    = '';
    private string  $contrato     = '0';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // ---------- Getters ----------
    public function getIdTitulo(): string   { return $this->id_titulo; }
    public function getTitulo(): string     { return $this->titulo; }
    public function getTipo(): string       { return $this->tipo; }
    public function getIdPub(): string      { return $this->id_pub; }
    public function getPrecio(): ?float     { return $this->precio; }
    public function getAvance(): ?float     { return $this->avance; }
    public function getTotalVentas(): ?int  { return $this->total_ventas; }
    public function getNotas(): string      { return $this->notas; }
    public function getFechaPub(): string   { return $this->fecha_pub; }
    public function getContrato(): string   { return $this->contrato; }

    /** Convierte texto del formulario a número (o null si viene vacío). */
    private function aNumero(mixed $valor): ?string
    {
        $valor = trim((string) $valor);
        return $valor === '' ? null : $valor;
    }

    /** Llena las propiedades con un arreglo (por ejemplo $_POST). */
    public function fill(array $datos): void
    {
        $this->id_titulo = strtoupper(trim($datos['id_titulo'] ?? ''));
        $this->titulo    = trim($datos['titulo'] ?? '');
        $this->tipo      = trim($datos['tipo'] ?? '');
        $this->id_pub    = trim($datos['id_pub'] ?? '');
        $this->notas     = trim($datos['notas'] ?? '');
        $this->contrato  = trim($datos['contrato'] ?? '0');

        // Se guardan como texto validado; la conversión final se hace en parametros()
        $this->precio       = null;
        $this->avance       = null;
        $this->total_ventas = null;
        $this->raw = [
            'precio'       => $this->aNumero($datos['precio'] ?? ''),
            'avance'       => $this->aNumero($datos['avance'] ?? ''),
            'total_ventas' => $this->aNumero($datos['total_ventas'] ?? ''),
        ];

        // El input datetime-local manda "2024-05-30T10:00"
        $f = trim($datos['fecha_pub'] ?? '');
        $this->fecha_pub = str_replace('T', ' ', $f);
    }

    private array $raw = [];

    /** Validaciones. Devuelve un arreglo de errores (vacío si todo está bien). */
    public function validar(bool $esNuevo): array
    {
        $errores = [];

        if ($this->id_titulo === '') {
            $errores[] = 'El ID del título es obligatorio.';
        } elseif (mb_strlen($this->id_titulo) > 6) {
            $errores[] = 'El ID del título no puede tener más de 6 caracteres.';
        } elseif ($esNuevo && $this->existe($this->id_titulo)) {
            $errores[] = 'Ya existe un título con ese ID.';
        }

        if ($this->titulo === '') {
            $errores[] = 'El nombre del título no puede estar vacío.';
        } elseif (mb_strlen($this->titulo) > 60) {
            $errores[] = 'El título no puede tener más de 60 caracteres.';
        }

        if (!in_array($this->tipo, self::TIPOS, true)) {
            $errores[] = 'Selecciona un tipo válido.';
        }

        if ($this->id_pub === '' || !$this->existeEditorial($this->id_pub)) {
            $errores[] = 'Selecciona una editorial válida.';
        }

        // Precio, avance y ventas: opcionales, pero si vienen no pueden ser negativos
        foreach (['precio' => 'El precio', 'avance' => 'El avance'] as $campo => $etiqueta) {
            $valor = $this->raw[$campo] ?? null;
            if ($valor !== null) {
                if (!is_numeric($valor)) {
                    $errores[] = "$etiqueta debe ser un número.";
                } elseif ((float) $valor < 0) {
                    $errores[] = "$etiqueta no puede ser negativo.";
                } else {
                    $this->$campo = (float) $valor;
                }
            }
        }

        $ventas = $this->raw['total_ventas'] ?? null;
        if ($ventas !== null) {
            if (!ctype_digit($ventas)) {
                $errores[] = 'Las ventas totales deben ser un número entero no negativo.';
            } else {
                $this->total_ventas = (int) $ventas;
            }
        }

        if (mb_strlen($this->notas) > 255) {
            $errores[] = 'Las notas no pueden tener más de 255 caracteres.';
        }

        if ($this->fecha_pub === '') {
            $errores[] = 'La fecha de publicación es obligatoria.';
        } else {
            $d = DateTime::createFromFormat('Y-m-d H:i', substr($this->fecha_pub, 0, 16))
              ?: DateTime::createFromFormat('Y-m-d H:i:s', $this->fecha_pub);
            if (!$d) {
                $errores[] = 'La fecha de publicación no es válida.';
            } else {
                $this->fecha_pub = $d->format('Y-m-d H:i:s');
            }
        }

        if (!in_array($this->contrato, ['0', '1'], true)) {
            $errores[] = 'El contrato debe ser Sí (1) o No (0).';
        }

        return $errores;
    }

    // ---------- Lecturas ----------

    /** Lista todos los títulos con el nombre de su editorial. */
    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM {$this->tabla} t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.titulo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    /** Editoriales para el <select> del formulario (reto de la Semana 2). */
    public function getEditoriales(): array
    {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla} WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function existeEditorial(string $idPub): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM publicadores WHERE id_pub = :id");
        $stmt->execute([':id' => $idPub]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Cuenta ventas asociadas al título (para avisar antes de eliminar). */
    public function contarVentas(string $id): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM detalle_venta WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    // ---------- CRUD ----------

    /** Crea un título. Devuelve errores (vacío = creado). */
    public function create(array $datos): array
    {
        $this->fill($datos);
        $errores = $this->validar(true);
        if (!empty($errores)) {
            return $errores;
        }

        $sql = "INSERT INTO {$this->tabla}
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                    (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->parametros());
        return [];
    }

    /** Actualiza un título. Devuelve errores (vacío = ok). */
    public function update(string $id, array $datos): array
    {
        $datos['id_titulo'] = $id; // el ID no se modifica
        $this->fill($datos);
        $errores = $this->validar(false);
        if (!empty($errores)) {
            return $errores;
        }

        $sql = "UPDATE {$this->tabla} SET
                    titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :id_pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :total_ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha_pub,
                    contrato     = :contrato
                WHERE id_titulo = :id_titulo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->parametros());
        return [];
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE id_titulo = :id");
        return $stmt->execute([':id' => $id]);
    }

    private function parametros(): array
    {
        return [
            ':id_titulo'    => $this->id_titulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
        ];
    }
}
