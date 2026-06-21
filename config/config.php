<?php
/**
 * Global application configuration.
 */

return [
    'app_name'   => 'PeopleHub HR',
    'base_path'  => rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/'))), '/'),
    'db_path'    => __DIR__ . '/../storage/database.sqlite',
    'session_name' => 'peoplehub_session',

    // Password policy (enforced server-side and mirrored in JS).
    'password_policy' => [
        'min_length'   => 8,
        'require_upper'=> true,
        'require_lower'=> true,
        'require_digit'=> true,
        'require_symbol'=> true,
    ],
];
