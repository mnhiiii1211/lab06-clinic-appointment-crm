<?php
class PatientRepository
{
    private array $sortWhitelist = [
        'id' => 'id',
        'name' => 'name',
        'email' => 'email',
        'status' => 'status',
        'specialty' => 'specialty',
        'created_at' => 'created_at',
    ];

    public function __construct(private PDO $db) {}

    public function countAll(string $keyword = ''): int
    {
        $sql = "SELECT COUNT(*) AS total FROM patients";
        $params = [];
        if ($keyword !== '') {
            $sql .= " WHERE name LIKE :keyword OR email LIKE :keyword OR phone LIKE :keyword OR specialty LIKE :keyword";
            $params['keyword'] = '%' . $keyword . '%';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)($stmt->fetch()['total'] ?? 0);
    }

    public function getPaginated(string $keyword, int $limit, int $offset, string $sort, string $direction): array
    {
        $sortColumn = $this->sortWhitelist[$sort] ?? 'created_at';
        $directionSql = strtolower($direction) === 'asc' ? 'ASC' : 'DESC';

        $sql = "SELECT id, name, email, phone, specialty, status, created_at FROM patients";
        $params = [];
        if ($keyword !== '') {
            $sql .= " WHERE name LIKE :keyword OR email LIKE :keyword OR phone LIKE :keyword OR specialty LIKE :keyword";
            $params['keyword'] = '%' . $keyword . '%';
        }
        $sql .= " ORDER BY {$sortColumn} {$directionSql} LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $patient = $stmt->fetch();
        return $patient ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO patients (name, email, phone, specialty, status, note)
                VALUES (:name, :email, :phone, :specialty, :status, :note)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Duplicate patient email.');
            }
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $sql = "UPDATE patients
                SET name=:name, email=:email, phone=:phone, specialty=:specialty,
                    status=:status, note=:note, updated_at=NOW()
                WHERE id=:id";
        try {
            return $this->db->prepare($sql)->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Duplicate patient email.');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM patients WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM patients WHERE status = :status");
        $stmt->execute(['status' => $status]);
        return (int)($stmt->fetch()['total'] ?? 0);
    }
}
