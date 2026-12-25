<?php

// REST API: remove the batch endpoint, and the users endpoints for visitors. The admin reads /wp/v2/users/me.
add_filter('rest_endpoints', function (array $endpoints) {
    $removed = is_user_logged_in() ? ['/batch/v1'] : ['/wp/v2/users', '/batch/v1'];

    foreach (array_keys($endpoints) as $route) {
        foreach ($removed as $prefix) {
            if (str_starts_with($route, $prefix)) {
                unset($endpoints[$route]);
            }
        }
    }

    return $endpoints;
});

// Application passwords: not used, and their UI relies on the users endpoints.
add_filter('wp_is_application_passwords_available', '__return_false');

// Author archives, ?author=N and embeds: always 404, before redirect_canonical reveals the user slug.
add_action('template_redirect', function () {
    if (is_author() || is_embed()) {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        nocache_headers();
    }
}, 1);

// No users in the sitemap.
add_filter('wp_sitemaps_add_provider', function ($provider, string $name) {
    return $name === 'users' ? false : $provider;
}, 10, 2);

// XML-RPC: nothing uses it, and it's a common target for password guessing.
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', '__return_empty_array');

// Other sites can't embed the posts, which exposed the author. Embedding videos in the posts still works.
remove_action('rest_api_init', 'wp_oembed_register_route');

// No WordPress version in the feeds.
add_filter('the_generator', '__return_empty_string');

// ?ver= on scripts and styles: a hash instead of the WordPress or plugin version, so caching still works.
$hide_version = function (string $src): string {
    parse_str((string) parse_url($src, PHP_URL_QUERY), $query);

    if (empty($query['ver'])) {
        return $src;
    }

    return add_query_arg('ver', substr(md5($query['ver'].wp_salt('nonce')), 0, 8), $src);
};

add_filter('script_loader_src', $hide_version);
add_filter('style_loader_src', $hide_version);

// Login: same error for a wrong username and a wrong password.
add_filter('login_errors', function () {
    return __('<strong>Error:</strong> The username or password you entered is incorrect.', 'package_slug');
});
