<?php
require_once "/var/www/html/wp-load.php";

global $wpdb;

$total = 1000000; // total users
$batch = 10000; // insert N at once
$prefix = $wpdb->prefix;

// Fast bcrypt hash (can reuse for test users)
$password_hash = wp_hash_password("password");

$start_time = microtime(true);

for ($i = 1; $i <= $total; $i += $batch) {
    $end = min($i + $batch - 1, $total);
    $values = [];

    for ($j = $i; $j <= $end; $j++) {
        $user_login = "user{$j}";
        $user_email = "{$user_login}@example.com";
        $user_nicename = sanitize_title($user_login);
        $display_name = ucfirst($user_login);
        $values[] = $wpdb->prepare(
            "(%s, %s, NOW(), '', %s, '', '', %s, 0, 'subscriber')",
            $user_login,
            $password_hash,
            $user_email,
            $display_name,
        );
    }

    // Insert batch into wp_users
    $sql =
        "INSERT INTO {$prefix}users
        (user_login, user_pass, user_registered, user_email, user_url, user_nicename, display_name, spam, deleted, user_status)
        VALUES " . implode(",", $values);
    $wpdb->query($sql);

    // Insert usermeta (minimal)
    $last_id = $wpdb->insert_id;
    $rows = [];
    for ($uid = $last_id - ($end - $i); $uid <= $last_id; $uid++) {
        $rows[] = $wpdb->prepare(
            "(%d, 'wp_capabilities', %s)",
            $uid,
            serialize(["subscriber" => true]),
        );
        $rows[] = $wpdb->prepare("(%d, 'wp_user_level', %s)", $uid, "0");
    }
    $wpdb->query(
        "INSERT INTO {$prefix}usermeta (user_id, meta_key, meta_value) VALUES " .
            implode(",", $rows),
    );

    printf("✅ Inserted %d users (up to #%d)\n", $end - $i + 1, $end);
    @ob_flush();
    @flush();
}

$total_time = microtime(true) - $start_time;
printf("🎉 Done! Created %d users in %.2f seconds\n", $total, $total_time);
