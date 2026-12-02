<?php

class Moderation
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function banUser(int $userId, string $reason): bool
    {
        $query = $this->pdo->prepare(
            "UPDATE userAccount
             INNER JOIN role ON userAccount.role_id = role.id
             SET userAccount.isBanned = 1,
                 userAccount.banReason = ?
             WHERE userAccount.id = ?
             AND role.name != 'admin'
             AND userAccount.isBanned = 0"
        );

        $query->execute([$reason, $userId]);

        return $query->rowCount() > 0;
    }

    public function unbanUser(int $userId): bool
    {
        $query = $this->pdo->prepare(
            "UPDATE userAccount
             INNER JOIN role ON userAccount.role_id = role.id
             SET userAccount.isBanned = 0,
                 userAccount.banReason = NULL
             WHERE userAccount.id = ?
             AND role.name != 'admin'
             AND userAccount.isBanned = 1"
        );

        $query->execute([$userId]);

        return $query->rowCount() > 0;
    }

public function deletePost(int $postId): bool
{
    $query = $this->pdo->prepare(
        "SELECT image FROM post WHERE id = ?"
    );

    $query->execute([$postId]);

    $post = $query->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        return false;
    }

    $query = $this->pdo->prepare(
        "DELETE FROM post WHERE id = ?"
    );

    $query->execute([$postId]);

    if ($query->rowCount() === 0) {
        return false;
    }

    if (!empty($post['image'])) {

        $imagePath = __DIR__ . '/../uploads/posts/' 
            . basename($post['image']);

        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }

    return true;
}
public function updatePost(int $postId, string $content): bool
{
    $query = $this->pdo->prepare(
        "UPDATE post
         SET content = ?
         WHERE id = ?"
    );

    return $query->execute([$content, $postId]);
}

public function setPostSticky(int $postId, bool $isSticky): bool
{
    if ($isSticky) {
        $query = $this->pdo->prepare(
            "UPDATE post
             SET isSticky = 1
             WHERE id = ?
               AND image IS NOT NULL
               AND TRIM(image) <> ''"
        );
    } else {
        $query = $this->pdo->prepare(
            "UPDATE post
             SET isSticky = 0
             WHERE id = ?"
        );
    }

    if ($query === false) {
        return false;
    }

    return $query->execute([$postId]);
}
public function deleteComment(int $commentId): bool
{
    $query = $this->pdo->prepare(
        "DELETE FROM postComment WHERE id = ?"
    );

    $query->execute([$commentId]);

    return $query->rowCount() > 0;
}
public function updateComment(int $commentId, string $content): bool
{
    $query = $this->pdo->prepare(
        "UPDATE postComment
         SET content = ?
         WHERE id = ?"
    );

    return $query->execute([$content, $commentId]);
}

public function updateUserBio(int $userId, int $actorId, string $bio): bool
{
    $query = $this->pdo->prepare(
        "UPDATE userAccount
         INNER JOIN role ON userAccount.role_id = role.id
         SET userAccount.bio = ?
         WHERE userAccount.id = ?
           AND userAccount.id != ?
           AND role.name != 'admin'"
    );

    if ($query === false) {
        return false;
    }

    return $query->execute([$bio, $userId, $actorId]);
}

public function updateUsername(int $userId, int $actorId, string $username): bool
{
    $query = $this->pdo->prepare(
        "UPDATE userAccount
         INNER JOIN role ON userAccount.role_id = role.id
         SET userAccount.username = ?
         WHERE userAccount.id = ?
           AND userAccount.id != ?
           AND role.name != 'admin'"
    );

    if ($query === false) {
        return false;
    }

    return $query->execute([$username, $userId, $actorId]);
}

public function removeProfilePicture(int $userId, int $actorId): bool
{
    $query = $this->pdo->prepare(
        "SELECT userAccount.profilePicture
         FROM userAccount
         INNER JOIN role ON userAccount.role_id = role.id
         WHERE userAccount.id = ?
           AND userAccount.id != ?
           AND role.name != 'admin'"
    );

    if ($query === false) {
        return false;
    }

    $query->execute([$userId, $actorId]);
    $picture = $query->fetchColumn();

    if (!is_string($picture) || $picture === '') {
        return false;
    }

    $update = $this->pdo->prepare(
        "UPDATE userAccount
         INNER JOIN role ON userAccount.role_id = role.id
         SET userAccount.profilePicture = NULL
         WHERE userAccount.id = ?
           AND userAccount.id != ?
           AND role.name != 'admin'"
    );

    if ($update === false || !$update->execute([$userId, $actorId])) {
        return false;
    }

    if ($update->rowCount() < 1) {
        return false;
    }

    $this->deleteStoredProfilePicture($picture);

    return true;
}

private function deleteStoredProfilePicture(string $storedName): void
{
    if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $storedName)) {
        return;
    }

    $uploadsDirectory = realpath(__DIR__ . '/../uploads');

    if ($uploadsDirectory === false) {
        return;
    }

    $picturePath = $uploadsDirectory . DIRECTORY_SEPARATOR . $storedName;

    if (!is_file($picturePath)) {
        return;
    }

    $resolvedPath = realpath($picturePath);

    if (
        $resolvedPath === false
        || dirname($resolvedPath) !== $uploadsDirectory
    ) {
        return;
    }

    unlink($resolvedPath);
}
}
