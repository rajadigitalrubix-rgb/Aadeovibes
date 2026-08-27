<?php
declare(strict_types=1);

namespace AadeoVibes\App\Repositories;

use AadeoVibes\App\Core\Database;

/**
 * UserRepository
 * All database operations for the users table.
 */
class UserRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            'SELECT * FROM users WHERE id = ? LIMIT 1',
            [$id]
        );
    }

    public function findByEmail(string $email): ?array
    {
        return $this->db->fetchOne(
            'SELECT * FROM users WHERE email = ? LIMIT 1',
            [strtolower(trim($email))]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            'INSERT INTO users (email, phone, password_hash, first_name, last_name, role, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW())',
            [
                strtolower(trim($data['email'])),
                $data['phone']      ?? null,
                $data['password_hash'],
                trim($data['first_name']),
                trim($data['last_name']),
                $data['role']       ?? 'customer',
                $data['status']     ?? 'active',
            ]
        );
    }

    public function updatePassword(int $userId, string $passwordHash): bool
    {
        return $this->db->execute(
            'UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?',
            [$passwordHash, $userId]
        ) > 0;
    }

    public function updateProfile(int $userId, array $data): bool
    {
        return $this->db->execute(
            'UPDATE users SET first_name = ?, last_name = ?, phone = ?, updated_at = NOW() WHERE id = ?',
            [trim($data['first_name']), trim($data['last_name']), $data['phone'] ?? null, $userId]
        ) > 0;
    }

    public function updateStatus(int $userId, string $status): bool
    {
        return $this->db->execute(
            'UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?',
            [$status, $userId]
        ) > 0;
    }

    public function markEmailVerified(int $userId): void
    {
        $this->db->execute(
            'UPDATE users SET email_verified_at = NOW() WHERE id = ?',
            [$userId]
        );
    }

    // Password Reset Tokens ──────────────────────────────────

    public function createPasswordResetToken(string $email, string $token): void
    {
        // Delete any existing tokens for this email
        $this->db->execute(
            'DELETE FROM password_resets WHERE email = ?',
            [strtolower(trim($email))]
        );

        $this->db->insert(
            'INSERT INTO password_resets (email, token, created_at) VALUES (?, ?, NOW())',
            [strtolower(trim($email)), $token]
        );
    }

    public function findPasswordReset(string $token): ?array
    {
        return $this->db->fetchOne(
            'SELECT * FROM password_resets WHERE token = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR) LIMIT 1',
            [$token]
        );
    }

    public function deletePasswordReset(string $token): void
    {
        $this->db->execute(
            'DELETE FROM password_resets WHERE token = ?',
            [$token]
        );
    }

    public function deleteExpiredPasswordResets(): void
    {
        $this->db->execute(
            'DELETE FROM password_resets WHERE created_at < DATE_SUB(NOW(), INTERVAL 2 HOUR)'
        );
    }
}
