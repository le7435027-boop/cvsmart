<?php

class BaseModel
{
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable   = [];     // cột được phép insert/update (rỗng = cho phép tất cả)
    protected $pdo;

    // Một kết nối duy nhất dùng chung cho mọi model trong một request,
    // để transaction bao được nhiều model (vd Invoice + Subscription + Notification).
    private static ?PDO $connection = null;

    // Kết nối CSDL
    public function __construct()
    {
        if (self::$connection === null) {
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);

            try {
                self::$connection = new PDO($dsn, DB_USERNAME, DB_PASSWORD, DB_OPTIONS);
            } catch (PDOException $e) {
                // Xử lý lỗi kết nối
                die("Kết nối cơ sở dữ liệu thất bại: {$e->getMessage()}. Vui lòng thử lại sau.");
            }
        }
        $this->pdo = self::$connection;
    }

    // Hủy kết nối CSDL (kết nối dùng chung sẽ tự đóng khi request kết thúc)
    public function __destruct()
    {
        $this->pdo = null;
    }

    // ---------- Truy vấn thô (luôn dùng prepared statement) ----------
    protected function run(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        return $this->run($sql, $params)->fetchAll();
    }

    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $row = $this->run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    protected function fetchValue(string $sql, array $params = [])
    {
        $v = $this->run($sql, $params)->fetchColumn();
        return $v === false ? null : $v;
    }

    /** Phân trang cho một câu SELECT bất kỳ. */
    protected function paginate(string $sql, array $params, int $page = 1, int $perPage = PER_PAGE): array
    {
        $page    = max(1, $page);
        $perPage = max(1, $perPage);
        $total   = (int) $this->fetchValue("SELECT COUNT(*) FROM ($sql) AS t", $params);
        $pages   = max(1, (int) ceil($total / $perPage));
        $page    = min($page, $pages);
        $offset  = ($page - 1) * $perPage;

        return [
            'data'     => $this->fetchAll("$sql LIMIT $perPage OFFSET $offset", $params),
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
            'pages'    => $pages,
        ];
    }

    /** Chạy $callback trong transaction. Gọi lồng nhau thì dùng chung transaction ngoài cùng. */
    public function transaction(callable $callback)
    {
        if ($this->pdo->inTransaction()) {
            return $callback();
        }

        $this->pdo->beginTransaction();
        try {
            $result = $callback();
            $this->pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    // ---------- CRUD chung ----------
    protected function safeIdentifier(string $name): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Tên cột không hợp lệ: $name");
        }
        return "`$name`";
    }

    protected function filterFillable(array $data): array
    {
        return $this->fillable ? array_intersect_key($data, array_flip($this->fillable)) : $data;
    }

    public function all(string $orderBy = 'id DESC'): array
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_.]*( (ASC|DESC))?(, ?[A-Za-z_][A-Za-z0-9_.]*( (ASC|DESC))?)*$/i', $orderBy)) {
            $orderBy = $this->primaryKey . ' DESC';
        }
        return $this->fetchAll("SELECT * FROM {$this->table} ORDER BY $orderBy");
    }

    public function find($id): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM {$this->table} WHERE " . $this->safeIdentifier($this->primaryKey) . " = ?",
            [$id]
        );
    }

    public function findBy(string $column, $value): ?array
    {
        return $this->fetchOne("SELECT * FROM {$this->table} WHERE " . $this->safeIdentifier($column) . " = ?", [$value]);
    }

    public function insert(array $data): int
    {
        $data = $this->filterFillable($data);
        if (!$data) {
            throw new InvalidArgumentException('Không có dữ liệu để thêm.');
        }
        $cols = array_map([$this, 'safeIdentifier'], array_keys($data));
        $sql  = "INSERT INTO {$this->table} (" . implode(', ', $cols) . ") VALUES (" . implode(', ', array_fill(0, count($data), '?')) . ")";
        $this->run($sql, array_values($data));
        return (int) $this->pdo->lastInsertId();
    }

    public function update($id, array $data): bool
    {
        $data = $this->filterFillable($data);
        if (!$data) {
            return false;
        }
        $sets = array_map(fn($c) => $this->safeIdentifier($c) . ' = ?', array_keys($data));
        $sql  = "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE " . $this->safeIdentifier($this->primaryKey) . " = ?";
        $this->run($sql, [...array_values($data), $id]);
        return true;
    }

    public function delete($id): bool
    {
        return $this->run(
            "DELETE FROM {$this->table} WHERE " . $this->safeIdentifier($this->primaryKey) . " = ?",
            [$id]
        )->rowCount() > 0;
    }

    public function count(string $where = '1=1', array $params = []): int
    {
        return (int) $this->fetchValue("SELECT COUNT(*) FROM {$this->table} WHERE $where", $params);
    }
}
