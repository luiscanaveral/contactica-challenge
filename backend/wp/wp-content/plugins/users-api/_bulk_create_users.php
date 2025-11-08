<?php
require_once '/var/www/html/wp-load.php';

global $wpdb;
$batch_size = 10000;
$total = 1000000;

for ($i = 1; $i <= $total; $i++) {
    $user_login = "user$i";
    $user_email = "user$i@example.com";
    $password = wp_hash_password("pass$i");

    $wpdb->insert($wpdb->users, [
        'user_login' => $user_login,
        'user_pass' => $password,
        'user_email' => $user_email,
        'user_registered' => current_time('mysql'),
    ]);

    if ($i % $batch_size === 0) {
        echo "Inserted $i users\n";
    }
}