<?php
/**
 * Plugin Name: CodeKaizen WP Customizations
 * Description: Customizations for CodeKaizen WordPress site.
 * Version: 1.0
 * Author: Missie Dawes
 */

// Include custom post types
require_once __DIR__ . '/custom-post-types/team-member.php';

// Include admin customizations
require_once __DIR__ . '/admin-customizations/additional-user-fields.php';
