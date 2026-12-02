<?php

class PlatformInfo
{
    private const ROW_ID = 1;

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function get(): ?array
    {
        if (!$this->tableExists()) {
            return null;
        }

        $query = $this->pdo->prepare(
            "SELECT description, mission, rules, contact
             FROM platformInfo
             WHERE id = ?"
        );

        if ($query === false || $query->execute([self::ROW_ID]) === false) {
            return null;
        }

        $row = $query->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return $row;
    }

    public function update(
        string $description,
        string $mission,
        string $rules,
        string $contact
    ): bool {
        if (!$this->tableExists()) {
            return false;
        }

        $query = $this->pdo->prepare(
            "UPDATE platformInfo
             SET description = ?,
                 mission = ?,
                 rules = ?,
                 contact = ?
             WHERE id = ?"
        );

        if ($query === false) {
            return false;
        }

        return $query->execute([
            $description,
            $mission,
            $rules,
            $contact,
            self::ROW_ID
        ]);
    }

    public function getTheme(): string
    {
        if (!$this->tableExists()) {
            return 'light';
        }

        try {
            $query = $this->pdo->prepare(
                "SELECT theme
                 FROM platformInfo
                 WHERE id = ?"
            );

            if ($query === false || $query->execute([self::ROW_ID]) === false) {
                return 'light';
            }

            $theme = $query->fetchColumn();
        } catch (PDOException $e) {
            return 'light';
        }

        if ($theme === 'dark') {
            return 'dark';
        }

        return 'light';
    }

    public function updateTheme(string $theme): bool
    {
        if ($theme !== 'light' && $theme !== 'dark') {
            return false;
        }

        if (!$this->tableExists()) {
            return false;
        }

        $query = $this->pdo->prepare(
            "UPDATE platformInfo
             SET theme = ?
             WHERE id = ?"
        );

        if ($query === false) {
            return false;
        }

        return $query->execute([$theme, self::ROW_ID]);
    }

    private function tableExists(): bool
    {
        $query = $this->pdo->prepare("SHOW TABLES LIKE ?");

        if ($query === false || $query->execute(['platformInfo']) === false) {
            return false;
        }

        return $query->fetch() !== false;
    }
}
