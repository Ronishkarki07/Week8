<?php

class Student
{
    private PDO $pdo;

    // Dependency Injection
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;

        // Ensure consistent fetch mode
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    public function all(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM students");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM students WHERE id = ?"
        );
        $stmt->execute([$id]);

        $student = $stmt->fetch();
        return $student ?: null;
    }

    public function create(string $name, string $email, string $course): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
        );

        return $stmt->execute([
            trim($name),
            trim($email),
            trim($course)
        ]);
    }

    public function update(int $id, string $name, string $email, string $course): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE students 
             SET name = ?, email = ?, course = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            trim($name),
            trim($email),
            trim($course),
            $id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM students WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}
