<?php

function codekaizen_add_additional_team_member_fields($user) {
    $moniker = get_user_meta($user->ID, 'moniker', true);
    $github_user_id = get_user_meta($user->ID, 'github_user_id', true);
    $selected_team_member = get_user_meta($user->ID, 'team_member_post_id', true);
    $team_members = get_posts([
        'post_type' => 'team_member',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
    ?>
    <h3>Additional Team Member Info</h3>
    <table class="form-table">
        <tr>
            <th><label for="moniker">Moniker</label></th>
            <td>
                <input type="text" name="moniker" id="moniker" value="<?php echo esc_attr($moniker); ?>" class="regular-text" />
                <br />
                <span class="description">Enter a moniker or nickname for this user.</span>
            </td>
        </tr>
        <tr>
            <th><label for="github_user_id">GitHub User ID</label></th>
            <td>
                <input type="text" name="github_user_id" id="github_user_id" value="<?php echo esc_attr($github_user_id); ?>" class="regular-text" />
                <br />
                <span class="description">Enter the numeric GitHub User ID for this user.</span>
            </td>
        </tr>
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
add_action('show_user_profile', 'codekaizen_add_additional_team_member_fields');
add_action('edit_user_profile', 'codekaizen_add_additional_team_member_fields');

function codekaizen_save_additional_team_member_fields($user_id) {
    if (!current_user_can('edit_user', $user_id)) return false;
    if (isset($_POST['moniker'])) {
        update_user_meta($user_id, 'moniker', sanitize_text_field($_POST['moniker']));
    }
    if (isset($_POST['github_user_id'])) {
        update_user_meta($user_id, 'github_user_id', sanitize_text_field($_POST['github_user_id']));
    }
    if (isset($_POST['team_member_post_id'])) {
        update_user_meta($user_id, 'team_member_post_id', intval($_POST['team_member_post_id']));
    }
}
add_action('personal_options_update', 'codekaizen_save_additional_team_member_fields');
add_action('edit_user_profile_update', 'codekaizen_save_additional_team_member_fields');
