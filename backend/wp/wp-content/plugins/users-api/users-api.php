<?php
/**
 * Plugin Name: Dashboard User CRUD
 * Description: Provides REST API endpoints for managing WordPress users externally.
 * Version: 1.0
 */

add_action("rest_api_init", function () {
    error_log("✅ Users API plugin loaded");
    register_rest_route("external/v1", "/users(?:/(?P<id>\d+))?", [
        [
            "methods" => "GET",
            "callback" => "external_list_or_get_users",
            "permission_callback" => "external_user_permission",
        ],
        [
            "methods" => "POST",
            "callback" => "external_create_user",
            "permission_callback" => "external_user_permission",
        ],
        [
            "methods" => "PUT",
            "callback" => "external_update_user",
            "permission_callback" => "external_user_permission",
        ],
        [
            "methods" => "DELETE",
            "callback" => "external_delete_user",
            "permission_callback" => "external_user_permission",
        ],
    ]);
});

function external_user_permission()
{
    // Allow only admins (you can change the role here)
    return true; //current_user_can("manage_options");
}

/**
 * GET /wp-json/external/v1/users
 * GET /wp-json/external/v1/users/{id}
 */
function external_list_or_get_users(WP_REST_Request $request)
{
    $id = $request->get_param("id");
    if ($id) {
        $user = get_userdata($id);
        if (!$user) {
            return new WP_Error("not_found", "User not found", [
                "status" => 404,
            ]);
        }
        return [
            "id" => $user->ID,
            "username" => $user->user_login,
            "email" => $user->user_email,
            "roles" => $user->roles,
        ];
    } else {
        $users = get_users();
        $data = [];
        foreach ($users as $user) {
            $data[] = [
                "id" => $user->ID,
                "username" => $user->user_login,
                "email" => $user->user_email,
                "roles" => $user->roles,
            ];
        }
        return $data;
    }
}

/**
 * POST /wp-json/external/v1/users
 */
function external_create_user(WP_REST_Request $request)
{
    $data = $request->get_json_params();

    $username = sanitize_user($data["username"] ?? "");
    $email = sanitize_email($data["email"] ?? "");
    $password = $data["password"] ?? $username;

    if (empty($username) || empty($email)) {
        return new WP_Error("missing_fields", "username, email are required", [
            "status" => 400,
        ]);
    }

    $user_id = wp_create_user($username, $password, $email);
    if (is_wp_error($user_id)) {
        return $user_id;
    }

    return ["created" => true, "user_id" => $user_id];
}

/**
 * PUT /wp-json/external/v1/users/{id}
 */
function external_update_user(WP_REST_Request $request)
{
    $id = $request->get_param("id");
    $data = $request->get_json_params();

    $userdata = ["ID" => intval($id)];
    if (!empty($data["username"])) {
        $userdata["user_login"] = sanitize_user($data["username"], true);
    }
    if (!empty($data["email"])) {
        $userdata["user_email"] = sanitize_email($data["email"]);
    }
    if (!empty($data["password"])) {
        $userdata["user_pass"] = $data["password"];
    }

    $result = wp_update_user($userdata);
    if (is_wp_error($result)) {
        return $result;
    }

    return ["updated" => true, "user_id" => $id];
}

/**
 * DELETE /wp-json/external/v1/users/{id}
 */
function external_delete_user(WP_REST_Request $request)
{
    $id = $request->get_param("id");
    if (!get_userdata($id)) {
        return new WP_Error("not_found", "User not found", ["status" => 404]);
    }
    require_once ABSPATH . "wp-admin/includes/user.php";
    wp_delete_user($id);
    return ["deleted" => true, "user_id" => $id];
}
