<?php
require_once __DIR__ . '/db.php';

function fetch_news_paginated(int $limit, int $offset): array {
    $stmt = get_pdo()->prepare('SELECT id, date, title, announce, image FROM news ORDER BY date DESC LIMIT :limit OFFSET :offset');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function fetch_news_count(): int {
    return (int)get_pdo()->query('SELECT COUNT(*) FROM news')->fetchColumn();
}

function fetch_news_by_id(int $id): ?array {
    $stmt = get_pdo()->prepare('SELECT id, date, title, announce, content, image FROM news WHERE id = :id LIMIT 1');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch() ?: null;
}

function fetch_latest_news(): ?array {
    return get_pdo()->query('SELECT id, date, title, announce, image FROM news ORDER BY date DESC LIMIT 1')->fetch() ?: null;
}


