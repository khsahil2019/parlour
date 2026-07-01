<?php
/**
 * Aura Premium Salon & Spa - Database Connection
 * Uses PDO for secure parameterized queries.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'salon_db';
$db_port = '3306';

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};port={$db_port};charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    $pdo = null;
}

/**
 * Execute a query with parameters and return the statement
 */
function db_query(string $sql, array $params = []): PDOStatement {
    global $pdo;
    if (!$pdo) {
        throw new Exception("Database is not initialized.");
    }
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        throw new Exception("Query failed: " . $e->getMessage());
    }
}

/**
 * Get all rows for a query
 */
function db_get_all(string $sql, array $params = []): array {
    try {
        return db_query($sql, $params)->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get a single row for a query
 */
function db_get_row(string $sql, array $params = []): ?array {
    try {
        $result = db_query($sql, $params)->fetch();
        return $result ?: null;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Get a single column value from a query
 */
function db_get_val(string $sql, array $params = []) {
    try {
        $result = db_query($sql, $params)->fetch(PDO::FETCH_NUM);
        return $result ? $result[0] : null;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Insert a record and return the last insert ID
 */
function db_insert(string $table, array $data): int {
    global $pdo;
    if (!$pdo) {
        throw new Exception("Database is not initialized.");
    }
    $columns = implode(', ', array_map(fn($col) => "`{$col}`", array_keys($data)));
    $placeholders = implode(', ', array_fill(0, count($data), '?'));
    $sql = "INSERT INTO `{$table}` ({$columns}) VALUES ({$placeholders})";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array_values($data));
        return (int)$pdo->lastInsertId();
    } catch (PDOException $e) {
        throw new Exception("Insert into {$table} failed: " . $e->getMessage());
    }
}

/**
 * Update a record in a table
 */
function db_update(string $table, array $data, string $where, array $where_params = []): int {
    global $pdo;
    if (!$pdo) {
        throw new Exception("Database is not initialized.");
    }
    $fields = [];
    foreach (array_keys($data) as $col) {
        $fields[] = "`{$col}` = ?";
    }
    $fields_str = implode(', ', $fields);
    $sql = "UPDATE `{$table}` SET {$fields_str} WHERE {$where}";
    
    try {
        $stmt = $pdo->prepare($sql);
        $params = array_merge(array_values($data), $where_params);
        $stmt->execute($params);
        return $stmt->rowCount();
    } catch (PDOException $e) {
        throw new Exception("Update on {$table} failed: " . $e->getMessage());
    }
}

/**
 * Delete a record from a table
 */
function db_delete(string $table, string $where, array $params = []): int {
    global $pdo;
    if (!$pdo) {
        throw new Exception("Database is not initialized.");
    }
    $sql = "DELETE FROM `{$table}` WHERE {$where}";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    } catch (PDOException $e) {
        throw new Exception("Delete from {$table} failed: " . $e->getMessage());
    }
}

/**
 * Get dynamic Unsplash image URL for beautiful luxury photography
 */
function get_image_url(string $filename): string {
    $mapping = [
        'hero_main.webp' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=1600',
        'hair_services.webp' => 'https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&q=80&w=600',
        'skin_care.webp' => 'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&q=80&w=600',
        'spa_services.webp' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&q=80&w=600',
        'nail_services.webp' => 'https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&q=80&w=600',
        'bridal_services.webp' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&q=80&w=600',
        'hair_cut.webp' => 'https://images.unsplash.com/photo-1593350923211-318e4e23cf3a?auto=format&fit=crop&q=80&w=600',
        'hair_spa.webp' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=600',
        'hair_color.webp' => 'https://images.unsplash.com/photo-1605497746444-051d3b37a6bd?auto=format&fit=crop&q=80&w=600',
        'keratin.webp' => 'https://images.unsplash.com/photo-1595853035070-59a39fe84de3?auto=format&fit=crop&q=80&w=600',
        'hydra_facial.webp' => 'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&q=80&w=600',
        'gold_facial.webp' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&q=80&w=600',
        'diamond_facial.webp' => 'https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?auto=format&fit=crop&q=80&w=600',
        'spa_massage.webp' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&q=80&w=600',
        'swedish_spa.webp' => 'https://images.unsplash.com/photo-1600334089648-b0d9d3028eb2?auto=format&fit=crop&q=80&w=600',
        'mani_pedi.webp' => 'https://images.unsplash.com/photo-1519014816548-bf5fe059798b?auto=format&fit=crop&q=80&w=600',
        'gel_extensions.webp' => 'https://images.unsplash.com/photo-1632345031435-8797b2d58045?auto=format&fit=crop&q=80&w=600',
        'bridal_makeup.webp' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&q=80&w=600',
        'party_makeup.webp' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=600',
        'alexander.webp' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=600',
        'sophia.webp' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=600',
        'elena.webp' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=600',
        'marcus.webp' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=600',
        'prod_shampoo.webp' => 'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?auto=format&fit=crop&q=80&w=600',
        'prod_mask.webp' => 'https://images.unsplash.com/photo-1608248597481-496100c8c836?auto=format&fit=crop&q=80&w=600',
        'prod_oil.webp' => 'https://images.unsplash.com/photo-1601049676099-e7ed07d825b0?auto=format&fit=crop&q=80&w=600',
        'prod_serum.webp' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&q=80&w=600',
        'offer_bridal.webp' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=600',
        'offer_first.webp' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=600',
        'offer_spa.webp' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&q=80&w=600',
        'review_1.webp' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=150',
        'review_2.webp' => 'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&q=80&w=150',
        'review_3.webp' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&q=80&w=150',
        'gal_hair1.webp' => 'https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&q=80&w=600',
        'gal_bridal1.webp' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&q=80&w=600',
        'gal_interior1.webp' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=600',
        'gal_nails1.webp' => 'https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&q=80&w=600',
        'gal_skin1.webp' => 'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&q=80&w=600',
        'gal_nails2.webp' => 'https://images.unsplash.com/photo-1519014816548-bf5fe059798b?auto=format&fit=crop&q=80&w=600',
        'gal_interior2.webp' => 'https://images.unsplash.com/photo-1600334089648-b0d9d3028eb2?auto=format&fit=crop&q=80&w=600',
        'blog_skin.webp' => 'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&q=80&w=600',
        'blog_makeup.webp' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&q=80&w=600',
        'blog_hair.webp' => 'https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&q=80&w=600'
    ];
    return $mapping[$filename] ?? 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=600';
}

/**
 * Sanitize text output for prevention of XSS
 */
function s($text): string {
    return htmlspecialchars((string)($text ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
