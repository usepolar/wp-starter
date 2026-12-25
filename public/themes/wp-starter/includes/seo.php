<?php

// Pages hidden from search engines (see SEOFields): noindex, and out of the sitemap.
add_filter('wp_robots', function (array $robots) {
    if (is_singular() && get_field('robots_no_index')) {
        $robots['noindex'] = true;
    }

    return $robots;
});

add_filter('wp_sitemaps_posts_query_args', function (array $args) {
    $args['meta_query'][] = [
        'relation' => 'OR',
        ['key' => 'robots_no_index', 'compare' => 'NOT EXISTS'],
        ['key' => 'robots_no_index', 'value' => '1', 'compare' => '!='],
    ];

    return $args;
});
