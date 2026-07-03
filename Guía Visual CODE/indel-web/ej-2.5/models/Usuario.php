<?php
class Usuario
{
    public function registrar(string $email, string $clave, string $nombre): void
    {
        $hash = password_hash($clave, PASSWORD_DEFAULT);

        $stmt = getDB()->prepare(
            'INSERT INTO usuarios (email, password_hash, nombre) VALUES (?, ?, ?)'
        );
        $stmt->execute([$email, $hash, $nombre]);
    }

    public function buscarPorEmail(string $email): ?array
    {
        $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $fila = $stmt->fetch();

        return $fila ?: null;
    }

    public function registrarLogin(int $id): void
    {
        getDB()->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?')
                ->execute([$id]);
    }
}
