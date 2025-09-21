<?php

function codekaizen_add_additional_team_member_fields($user)
{
    $moniker = get_user_meta($user->ID, 'moniker', true);
    $github_user_id = get_user_meta($user->ID, 'github_user_id', true);
    $selected_team_member = get_user_meta($user->ID, 'team_member_post_id', true);
    $team_members = get_posts([
        'post_type' => 'team_member',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
    $preview_description = get_user_meta($user->ID, 'preview_description', true);
?>
    <h3>Additional Team Member Info</h3>
    <table class="form-table">
        <tr>
            <th><label for="moniker">Moniker</label></th>
            <td>
                <input type="text" name="moniker" id="moniker" value="<?php echo esc_attr($moniker); ?>" class="regular-text" />
                <br />
                <span class="description">Enter a role or nickname for this user.</span>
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
            <th><label for="team_member_post_id">Team Member Post</label></th>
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
        <tr>
            <th><label for="preview_description">Preview Description</label></th>
            <td style="position:relative;">
                <div style="max-width:500px;">
                    <div style="float: right; color:white; margin-bottom: 0.5rem;">
                        <span id="preview_description_count" style="padding: 0.25rem 0.5rem; border-radius: 20px; background-color: green;"></span>
                    </div>
                    <textarea name="preview_description" id="preview_description" rows="3" class="large-text" maxlength="150" oninput="updatePreviewDescCount()"><?php echo esc_textarea($preview_description); ?></textarea>
                    <br />
                    <span class="description">A short preview description (max 150 characters).</span>
                </div>
                <script type="text/javascript">
                    function updatePreviewDescCount() {
                        var textarea = document.getElementById('preview_description');
                        var countSpan = document.getElementById('preview_description_count');
                        var max = 150;
                        var current = textarea.value.length;
                        countSpan.textContent = max - current;
                        // if within 20 characters of limit, turn orange; if at limit, turn red
                        if (current >= max) {
                            countSpan.style.backgroundColor = 'red';
                        } else if (current >= max - 20) {
                            countSpan.style.backgroundColor = 'orange';
                        } else {
                            countSpan.style.backgroundColor = 'green';
                        }
                    }
                    document.addEventListener('DOMContentLoaded', updatePreviewDescCount);
                </script>
            </td>
        </tr>
    </table>
<?php
}
add_action('show_user_profile', 'codekaizen_add_additional_team_member_fields');
add_action('edit_user_profile', 'codekaizen_add_additional_team_member_fields');

function codekaizen_save_additional_team_member_fields($user_id)
{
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
    if (isset($_POST['preview_description'])) {
        update_user_meta($user_id, 'preview_description', mb_substr(sanitize_text_field($_POST['preview_description']), 0, 150));
    }
}
add_action('personal_options_update', 'codekaizen_save_additional_team_member_fields');
add_action('edit_user_profile_update', 'codekaizen_save_additional_team_member_fields');


// register GraphQL fields for User
add_action('graphql_register_types', function () {
    // User fields
    register_graphql_field('User', 'moniker', [
        'type' => 'String',
        'description' => 'User moniker or nickname',
        'resolve' => function ($user) {
            return get_user_meta($user->userId, 'moniker', true);
        }
    ]);
    register_graphql_field('User', 'github_user_id', [
        'type' => 'String',
        'description' => 'GitHub User ID',
        'resolve' => function ($user) {
            return get_user_meta($user->userId, 'github_user_id', true);
        }
    ]);
    register_graphql_field('User', 'team_member_post_id', [
        'type' => 'Int',
        'description' => 'Team Member Post',
        'resolve' => function ($user) {
            return intval(get_user_meta($user->userId, 'team_member_post_id', true));
        }
    ]);
    register_graphql_field('User', 'teamMemberPost', [
        'type' => 'TeamMember',
        'description' => 'The Team Member post object associated with the user',
        'resolve' => function ($user) {
            $post_id = get_user_meta($user->databaseId, 'team_member_post_id', true);
            if ($post_id) {
                $post = get_post($post_id);
                if ($post && $post->post_type === 'team_member' && $post->post_status === 'publish') {
                    // debug_log(__FILE__, __LINE__, 'Found team_member post', $post);
                    return $post;
                }
            }
            return null;
        }
    ]);
    register_graphql_field('User', 'preview_description', [
        'type' => 'String',
        'description' => 'Preview Description',
        'resolve' => function ($user) {
            return get_user_meta($user->userId, 'preview_description', true);
        }
    ]);
});
