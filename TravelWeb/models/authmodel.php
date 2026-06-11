<?php
// ============================================================
//  models/authmodel.php
// ============================================================
class AuthModel
{
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function obtenerUsuarioPorEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nombre, password_hash, es_admin FROM usuarios WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function actualizarUltimoLogin(int $id): void
    {
        $this->pdo->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = :id')
                  ->execute([':id' => $id]);
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE email = :email');
        $stmt->execute([':email' => $email]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function registrarUsuario(string $nombre, string $email, string $hash): int
    {
        $this->pdo->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash, es_admin) VALUES (:nombre, :email, :hash, 0)'
        )->execute([':nombre' => $nombre, ':email' => $email, ':hash' => $hash]);
        return (int)$this->pdo->lastInsertId();
    }
}
