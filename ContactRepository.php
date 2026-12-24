<?php
class ContactRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(string $vardas, string $pavarde, string $telefonas): int {
        $stmt = $this->pdo->prepare(
            "INSERT INTO contacts (vardas, pavarde, telefonas) VALUES (:vardas, :pavarde, :telefonas)"
        );
        $stmt->execute([
            ':vardas'    => trim($vardas),
            ':pavarde'   => trim($pavarde),
            ':telefonas' => trim($telefonas),
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT id, vardas, pavarde, telefonas FROM contacts ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT id, vardas, pavarde, telefonas FROM contacts WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function update(int $id, string $vardas, string $pavarde, string $telefonas): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE contacts SET vardas = :vardas, pavarde = :pavarde, telefonas = :telefonas WHERE id = :id"
        );
        return $stmt->execute([
            ':id'        => $id,
            ':vardas'    => trim($vardas),
            ':pavarde'   => trim($pavarde),
            ':telefonas' => trim($telefonas),
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM contacts WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}