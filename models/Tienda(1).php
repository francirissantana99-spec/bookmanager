<?php
/**
 * Modelo Tienda
 * Contiene la lógica de negocio y el acceso a la tabla `tiendas`.
 * Todas las consultas usan sentencias preparadas (PDO).
 */
class Tienda
{
    private PDO $db;
    private string $tabla = 'tiendas';

    // Propiedades privadas (encapsulamiento): una por cada columna
    private string $id_tienda     = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad        = '';
    private string $estado        = '';
    private string $pais          = '';
    private string $cod_postal    = '';
    private string $terminos      = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // ---------- Getters ----------
    public function getIdTienda(): string     { return $this->id_tienda; }
    public function getNombreTienda(): string { return $this->nombre_tienda; }
    public function getDireccTienda(): string { return $this->direcc_tienda; }
    public function getCiudad(): string       { return $this->ciudad; }
    public function getEstado(): string       { return $this->estado; }
    public function getPais(): string         { return $this->pais; }
    public function getCodPostal(): string    { return $this->cod_postal; }
    public function getTerminos(): string     { return $this->terminos; }

    /**
     * Llena las propiedades del objeto con un arreglo (por ejemplo $_POST).
     */
    public function fill(array $datos): void
    {
        $this->id_tienda     = trim($datos['id_tienda']     ?? '');
        $this->nombre_tienda = trim($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($datos['direcc_tienda'] ?? '');
        $this->ciudad        = trim($datos['ciudad']        ?? '');
        $this->estado        = strtoupper(trim($datos['estado'] ?? ''));
        $this->pais          = strtoupper(trim($datos['pais']   ?? ''));
        $this->cod_postal    = trim($datos['cod_postal']    ?? '');
        $this->terminos      = trim($datos['terminos']      ?? '');
    }

    /**
     * Validaciones básicas. Devuelve un arreglo de errores (vacío si todo está bien).
     */
    public function validar(bool $esNueva): array
    {
        $errores = [];

        if ($this->id_tienda === '') {
            $errores[] = 'El ID de la tienda es obligatorio.';
        } elseif (mb_strlen($this->id_tienda) > 4) {
            $errores[] = 'El ID de la tienda no puede tener más de 4 caracteres.';
        } elseif ($esNueva && $this->existe($this->id_tienda)) {
            $errores[] = 'Ya existe una tienda con ese ID.';
        }

        if ($this->nombre_tienda === '') {
            $errores[] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (mb_strlen($this->nombre_tienda) > 40) {
            $errores[] = 'El nombre de la tienda no puede tener más de 40 caracteres.';
        }

        if ($this->direcc_tienda === '') {
            $errores[] = 'La dirección es obligatoria.';
        } elseif (mb_strlen($this->direcc_tienda) > 40) {
            $errores[] = 'La dirección no puede tener más de 40 caracteres.';
        }

        if ($this->ciudad === '') {
            $errores[] = 'La ciudad es obligatoria.';
        } elseif (mb_strlen($this->ciudad) > 15) {
            $errores[] = 'La ciudad no puede tener más de 15 caracteres.';
        }

        if ($this->estado === '' || mb_strlen($this->estado) > 2) {
            $errores[] = 'El estado es obligatorio y debe tener máximo 2 caracteres (ej. CA).';
        }

        if ($this->pais === '' || mb_strlen($this->pais) > 3) {
            $errores[] = 'El país es obligatorio y debe tener máximo 3 caracteres (ej. USA).';
        }

        if ($this->cod_postal === '' || mb_strlen($this->cod_postal) > 5) {
            $errores[] = 'El código postal es obligatorio y debe tener máximo 5 caracteres.';
        }

        if ($this->terminos === '' || mb_strlen($this->terminos) > 6) {
            $errores[] = 'Los términos son obligatorios y deben tener máximo 6 caracteres (ej. Net 30).';
        }

        return $errores;
    }

    // ---------- CRUD ----------

    /** Lista todas las tiendas. */
    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} ORDER BY nombre_tienda ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Busca una tienda por ID. Devuelve null si no existe. */
    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    /** Indica si ya existe una tienda con ese ID. */
    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla} WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Cuenta las ventas registradas de una tienda (para avisar antes de eliminar). */
    public function contarVentas(string $id): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM ventas WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Crea una tienda. Devuelve un arreglo de errores (vacío = se creó bien).
     */
    public function create(array $datos): array
    {
        $this->fill($datos);
        $errores = $this->validar(true);
        if (!empty($errores)) {
            return $errores;
        }

        $sql = "INSERT INTO {$this->tabla}
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                    (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->parametros());

        return [];
    }

    /**
     * Actualiza una tienda existente. Devuelve un arreglo de errores (vacío = ok).
     */
    public function update(string $id, array $datos): array
    {
        $datos['id_tienda'] = $id; // el ID no se modifica
        $this->fill($datos);
        $errores = $this->validar(false);
        if (!empty($errores)) {
            return $errores;
        }

        $sql = "UPDATE {$this->tabla} SET
                    nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad        = :ciudad,
                    estado        = :estado,
                    pais          = :pais,
                    cod_postal    = :cod_postal,
                    terminos      = :terminos
                WHERE id_tienda = :id_tienda";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->parametros());

        return [];
    }

    /** Elimina una tienda por ID. */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE id_tienda = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** Parámetros para las sentencias preparadas. */
    private function parametros(): array
    {
        return [
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
        ];
    }
}
