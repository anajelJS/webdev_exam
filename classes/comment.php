<?php

class Comment
{
    private PDO $database;

    public function __construct(PDO $database)
    {
        $this->database = $database;
    }
    public function addComment(
    int $userId,
    int $postId,
    string $content,
    ?int $parentCommentId = null
): void
{
    $query = $this->database->prepare(
        "INSERT INTO postComment 
            (user_id, post_id, content, parent_comment_id)
         VALUES (?, ?, ?, ?)"
    );

    $query->execute([
        $userId,
        $postId,
        $content,
        $parentCommentId
    ]);
}
public function isValidParentComment(
    int $parentCommentId,
    int $postId
): bool
{
    $query = $this->database->prepare(
        "SELECT id FROM postComment
         WHERE id = ?
         AND post_id = ?
         AND parent_comment_id IS NULL"
    );

    $query->execute([$parentCommentId, $postId]);

    return $query->fetchColumn() !== false;
}
public function getComments(int $postId): array
{
    $query = $this->database->prepare(
        "SELECT postComment.id,
                postComment.user_id,
                postComment.content,
                postComment.createdAt,
                userAccount.username,
                userAccount.profilePicture
         FROM postComment
         INNER JOIN userAccount
             ON postComment.user_id = userAccount.id
         WHERE postComment.post_id = ?
           AND postComment.parent_comment_id IS NULL
         ORDER BY postComment.createdAt ASC, postComment.id ASC"
    );

    $query->execute([$postId]);

    return $query->fetchAll(PDO::FETCH_ASSOC);
}

public function getReplies(int $parentCommentId): array
{
    $query = $this->database->prepare(
        "SELECT postComment.id,
                postComment.user_id,
                postComment.content,
                postComment.createdAt,
                userAccount.username,
                userAccount.profilePicture
         FROM postComment
         INNER JOIN userAccount
             ON postComment.user_id = userAccount.id
         WHERE postComment.parent_comment_id = ?
         ORDER BY postComment.createdAt ASC,
                  postComment.id ASC"
    );

    $query->execute([$parentCommentId]);

    return $query->fetchAll(PDO::FETCH_ASSOC);
}

public function getLatestComments(int $limit = 5): array
{
    $limit = max(1, $limit);

    $query = $this->database->prepare(
        "SELECT postComment.id,
                postComment.post_id,
                postComment.user_id,
                postComment.content,
                postComment.createdAt,
                userAccount.username
         FROM postComment
         INNER JOIN post
             ON postComment.post_id = post.id
         INNER JOIN userAccount
             ON postComment.user_id = userAccount.id
         ORDER BY postComment.createdAt DESC, postComment.id DESC
         LIMIT {$limit}"
    );

    $query->execute();

    return $query->fetchAll(PDO::FETCH_ASSOC);
}

public function getLatestStickyComments(int $limit = 5): array
{
    $limit = max(1, $limit);

    $query = $this->database->prepare(
        "SELECT postComment.id,
                postComment.post_id,
                postComment.user_id,
                postComment.content,
                postComment.createdAt,
                userAccount.username
         FROM postComment
         INNER JOIN post
             ON postComment.post_id = post.id
         INNER JOIN userAccount
             ON postComment.user_id = userAccount.id
         WHERE post.isSticky = 1
           AND post.image IS NOT NULL
           AND TRIM(post.image) <> ''
         ORDER BY postComment.createdAt DESC, postComment.id DESC
         LIMIT {$limit}"
    );

    $query->execute();

    return $query->fetchAll(PDO::FETCH_ASSOC);
}

public function deleteComment(int $commentId, int $userId): bool
{
    $query = $this->database->prepare(
        "DELETE FROM postComment
         WHERE id = ? AND user_id = ?"
    );

    $query->execute([$commentId, $userId]);

    return $query->rowCount() > 0;
}
}