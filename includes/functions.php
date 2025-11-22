<?php
// Helper function to get blog settings
function get_setting($pdo, $key, $default = '') {
    static $cache = [];
    
    if (!isset($cache[$key])) {
        try {
            $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
            $stmt->execute([$key]);
            $value = $stmt->fetchColumn();
            $cache[$key] = $value !== false ? $value : $default;
        } catch (PDOException $e) {
            $cache[$key] = $default;
        }
    }
    
    return $cache[$key];
}

function get_blog_name($pdo) {
    return get_setting($pdo, 'blog_name', 'Anter Blog');
}
