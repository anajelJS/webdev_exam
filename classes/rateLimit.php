<?php

class RateLimit
{
    private PDO $pdo;

    private ?bool $loginTableReady = null;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function countUserPosts(int $userId, int $withinMinutes): int
    {
        $withinMinutes = max(1, $withinMinutes);

        // Only rows that still exist are counted. Deleting a post removes it
        // from this limit. The count and the later insert are separate, so two
        // requests at the same moment can both be allowed.
        $query = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM post
             WHERE user_id = ?
               AND createdAt > NOW() - INTERVAL {$withinMinutes} MINUTE"
        );

        $query->execute([$userId]);

        return (int) $query->fetchColumn();
    }

    public function countUserComments(int $userId, int $withinMinutes): int
    {
        $withinMinutes = max(1, $withinMinutes);

        // Replies are rows in postComment, so they share this count.
        // A deleted comment or reply no longer counts. Two requests at the
        // same moment can both pass this check.
        $query = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM postComment
             WHERE user_id = ?
               AND createdAt > NOW() - INTERVAL {$withinMinutes} MINUTE"
        );

        $query->execute([$userId]);

        return (int) $query->fetchColumn();
    }

    public function countLoginFailuresByIp(string $ipAddress, int $withinMinutes): int
    {
        if (!$this->loginTableExists()) {
            return 0;
        }

        $withinMinutes = max(1, $withinMinutes);

        $query = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM loginAttempt
             WHERE ipAddress = ?
               AND attemptedAt > NOW() - INTERVAL {$withinMinutes} MINUTE"
        );

        $query->execute([$ipAddress]);

        return (int) $query->fetchColumn();
    }

    public function countLoginFailuresByUsernameAndIp(
        string $ipAddress,
        string $username,
        int $withinMinutes
    ): int {
        if (!$this->loginTableExists()) {
            return 0;
        }

        $withinMinutes = max(1, $withinMinutes);

        $query = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM loginAttempt
             WHERE ipAddress = ?
               AND username = ?
               AND attemptedAt > NOW() - INTERVAL {$withinMinutes} MINUTE"
        );

        $query->execute([$ipAddress, $username]);

        return (int) $query->fetchColumn();
    }

    public function recordLoginFailure(string $ipAddress, string $username): bool
    {
        if (!$this->loginTableExists()) {
            return false;
        }

        $query = $this->pdo->prepare(
            "INSERT INTO loginAttempt (ipAddress, username)
             VALUES (?, ?)"
        );

        if ($query === false) {
            return false;
        }

        return $query->execute([$ipAddress, $username]);
    }

    private function loginTableExists(): bool
    {
        if ($this->loginTableReady !== null) {
            return $this->loginTableReady;
        }

        $query = $this->pdo->prepare("SHOW TABLES LIKE ?");

        if ($query === false || $query->execute(['loginAttempt']) === false) {
            $this->loginTableReady = false;

            return false;
        }

        $this->loginTableReady = $query->fetch() !== false;

        return $this->loginTableReady;
    }
}
