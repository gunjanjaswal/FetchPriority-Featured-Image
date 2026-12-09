<?php
/**
 * Per-post override: pick the hero image for one post, or turn the plugin off
 * on that post. Stored as post meta (_fpfi_hero_id, _fpfi_disable).
 *
 * @package fetchpriority-featured-image
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Post types that get the meta box: every public type except attachments.
 *
 * @return string[]
 */
function fpfi_post_meta_types()
{
    $types = get_post_types(array('public' => true));
    unset($types['attachment']);
    return array_values($types);
}

function fpfi_add_post_meta_box()
{
    add_meta_box(
        'fpfi-post-override',
        __('FetchPriority', 'fetchpriority-featured-image'),
        'fpfi_render_post_meta_box',
        fpfi_post_meta_types(),
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'fpfi_add_post_meta_box');

/**
 * @param WP_Post $post
 */
function fpfi_render_post_meta_box($post)
{
    $hero_id = (int) get_post_meta($post->ID, '_fpfi_hero_id', true);
    $disable = (bool) get_post_meta($post->ID, '_fpfi_disable', true);
    $preview = $hero_id ? wp_get_attachment_image($hero_id, 'medium', false, array('style' => 'max-width:100%;height:auto;')) : '';

    wp_nonce_field('fpfi_post_meta', 'fpfi_post_meta_nonce');
    ?>
    <div class="fpfi-hero-picker">
        <p><strong><?php esc_html_e('Hero image', 'fetchpriority-featured-image'); ?></strong></p>
        <div class="fpfi-hero-preview"><?php echo $preview; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output. ?></div>
        <input type="hidden" name="fpfi_hero_id" class="fpfi-hero-id" value="<?php echo esc_attr($hero_id ? $hero_id : ''); ?>">
        <p>
            <button type="button" class="button fpfi-hero-choose"><?php esc_html_e('Choose image', 'fetchpriority-featured-image'); ?></button>
            <button type="button" class="button-link fpfi-hero-remove"<?php echo $hero_id ? '' : ' style="display:none;"'; ?>><?php esc_html_e('Remove', 'fetchpriority-featured-image'); ?></button>
        </p>
        <p class="description"><?php esc_html_e('Gets fetchpriority="high" and a preload on this post, ahead of the learned or template target. Leave empty to keep the automatic behaviour.', 'fetchpriority-featured-image'); ?></p>
    </div>
    <p>
        <label><input type="checkbox" name="fpfi_disable" value="1" <?php checked($disable); ?>> <?php esc_html_e('Turn off FetchPriority on this post', 'fetchpriority-featured-image'); ?></label>
    </p>
    <?php
}

/**
 * Save the meta box fields.
 *
 * @param int $post_id
 */
function fpfi_save_post_meta_box($post_id)
{
    if (!isset($_POST['fpfi_post_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fpfi_post_meta_nonce'])), 'fpfi_post_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (wp_is_post_revision($post_id)) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $hero_id = isset($_POST['fpfi_hero_id']) ? absint(wp_unslash($_POST['fpfi_hero_id'])) : 0;
    if ($hero_id && wp_attachment_is_image($hero_id)) {
        update_post_meta($post_id, '_fpfi_hero_id', $hero_id);
    } else {
        delete_post_meta($post_id, '_fpfi_hero_id');
    }

    if (!empty($_POST['fpfi_disable'])) {
        update_post_meta($post_id, '_fpfi_disable', 1);
    } else {
        delete_post_meta($post_id, '_fpfi_disable');
    }
}
add_action('save_post', 'fpfi_save_post_meta_box');

/**
 * Media picker script, only on post edit screens of the supported types.
 *
 * @param string $hook
 */
function fpfi_enqueue_post_meta_assets($hook)
{
    if ('post.php' !== $hook && 'post-new.php' !== $hook) {
        return;
    }
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || !in_array($screen->post_type, fpfi_post_meta_types(), true)) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script(
        'fpfi-post-hero',
        plugins_url('assets/js/post-hero.js', FPFI_PLUGIN_FILE),
        array('jquery'),
        FETCHPRIORITY_FEATURED_IMAGE_VERSION,
        true
    );
    wp_localize_script('fpfi-post-hero', 'FPFI_POST_HERO', array(
        'title'  => __('Choose hero image', 'fetchpriority-featured-image'),
        'button' => __('Use as hero image', 'fetchpriority-featured-image'),
    ));
}
add_action('admin_enqueue_scripts', 'fpfi_enqueue_post_meta_assets');
