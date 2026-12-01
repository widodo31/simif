<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/database.php';

class User extends database{
    public function findByEMail(string $email): ?array{
        $sql = "SELECT id, name, username, email, password, is_active FROM users WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }
}