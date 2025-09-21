<?php
// Register Team Member custom post type
add_action('init', function() {
    $labels = array(
        'name' => 'Team Members',
        'singular_name' => 'Team Member',
        'add_new' => 'Add New',
        'add_new_item' => 'Add New Team Member',
        'edit_item' => 'Edit Team Member',
        'new_item' => 'New Team Member',
        'view_item' => 'View Team Member',
        'search_items' => 'Search Team Members',
        'not_found' => 'No Team Members found',
        'not_found_in_trash' => 'No Team Members found in Trash',
        'all_items' => 'All Team Members',
        'menu_name' => 'Team Members',
        'name_admin_bar' => 'Team Member',
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_icon' => 'dashicons-groups',
        'rewrite' => array('slug' => 'team-member'),
        'show_in_graphql' => true,
        'graphql_single_name' => 'TeamMember',
        'graphql_plural_name' => 'TeamMembers',
    );
    register_post_type('team_member', $args);
});
