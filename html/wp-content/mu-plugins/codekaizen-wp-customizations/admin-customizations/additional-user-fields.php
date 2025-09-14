<?php

function codekaizen_add_team_member_picker($user) {
    // Get current value
    $selected_team_member = get_user_meta($user->ID, 'team_member_post_id', true);
    // Query all Team Member posts
    $team_members = get_posts([
        'post_type' => 'team_member',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
    ?>
    <h3>Team Member Link</h3>
    <table class="form-table">
        <tr>
            <th><label for="team_member_post_id">Linked Team Member</label></th>
            <td>
                <select name="team_member_post_id" id="team_member_post_id">
                    <option value="">— Select —</option>
                    <?php foreach ($team_members as $tm): ?>
                        <option value="<?php echo esc_attr($tm->ID); ?>" <?php selected($selected_team_member, $tm->ID); ?>><?php echo esc_html($tm->post_title); ?></option>
                    <?php endforeach; ?>
                </select>
                <br />
                <span class="description">Select a Team Member post to link to this user.</span>
            </td>
        </tr>
    </table>
    <?php
}
add_action('show_user_profile', 'codekaizen_add_team_member_picker');
add_action('edit_user_profile', 'codekaizen_add_team_member_picker');

function codekaizen_save_team_member_picker($user_id) {
    if (!current_user_can('edit_user', $user_id)) return false;
    if (isset($_POST['team_member_post_id'])) {
        update_user_meta($user_id, 'team_member_post_id', intval($_POST['team_member_post_id']));
    }
}
add_action('personal_options_update', 'codekaizen_save_team_member_picker');
add_action('edit_user_profile_update', 'codekaizen_save_team_member_picker');
