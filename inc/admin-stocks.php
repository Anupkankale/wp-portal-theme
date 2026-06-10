<?php
/**
 * Admin customizations for Stock Portfolio - Improved UI & Bug Fixes.
 */

// 1. Add custom columns to Client Stocks list
function anup_theme_set_client_stock_columns($columns) {
    $new_columns = array();
    $new_columns['cb'] = $columns['cb'];
    $new_columns['title'] = $columns['title'];
    $new_columns['stock_symbol'] = 'Symbol';
    $new_columns['signal_type'] = 'Signal';
    $new_columns['price_data'] = 'Entry / Target / SL';
    $new_columns['assigned_to'] = 'Assigned To';
    $new_columns['date'] = $columns['date'];
    return $new_columns;
}
add_filter('manage_wpf_client_stock_posts_columns', 'anup_theme_set_client_stock_columns');

// 2. Fill custom columns with data
function anup_theme_fill_client_stock_columns($column, $post_id) {
    switch ($column) {
        case 'stock_symbol':
            echo '<strong style="color:#2563eb;">' . esc_html(get_post_meta($post_id, 'stock_symbol', true)) . '</strong>';
            break;
        case 'signal_type':
            $type = get_post_meta($post_id, 'signal_type', true) ?: 'BUY';
            $color = ($type === 'SELL') ? '#dc2626' : '#16a34a';
            echo '<span class="badge" style="background:'.$color.'; color:#fff; padding:2px 8px; border-radius:4px; font-weight:bold; font-size:10px;">' . esc_html($type) . '</span>';
            break;
        case 'price_data':
            // FIX: Cast to float to avoid Fatal Error on empty/string values
            $buy = (float) get_post_meta($post_id, 'buy_price', true);
            $target = (float) get_post_meta($post_id, 'target_price', true);
            $sl = (float) get_post_meta($post_id, 'stop_loss', true);
            echo '<div style="font-size:11px; line-height:1.4;">';
            echo 'Entry: <strong>₹' . number_format($buy, 2) . '</strong><br>';
            echo 'Target: <span style="color:#16a34a;">₹' . number_format($target, 2) . '</span><br>';
            echo 'SL: <span style="color:#dc2626;">₹' . number_format($sl, 2) . '</span>';
            echo '</div>';
            break;
        case 'assigned_to':
            $is_public = get_post_meta($post_id, 'is_public_suggestion', true);
            if ($is_public === '1') {
                echo '<span style="color:#2563eb; font-weight:bold;">★ ALL MEMBERS</span>';
            } else {
                $user_id = get_post_meta($post_id, 'client_user_id', true);
                $user = get_userdata($user_id);
                if ($user) {
                    echo '<strong>' . esc_html($user->display_name) . '</strong>';
                } else {
                    echo '<span style="color:#94a3b8;">Unassigned</span>';
                }
            }
            // Add row actions for better discoverability
            $edit_link = get_edit_post_link($post_id);
            $delete_link = get_delete_post_link($post_id);
            echo '<div class="row-actions">';
            echo '<span class="edit"><a href="'.$edit_link.'">Edit Details</a> | </span>';
            echo '<span class="trash"><a href="'.$delete_link.'" style="color:#dc2626;" onclick="return confirm(\'Are you sure you want to delete this stock suggestion?\')">Delete</a></span>';
            echo '</div>';
            break;
    }
}
add_action('manage_wpf_client_stock_posts_custom_column', 'anup_theme_fill_client_stock_columns', 10, 2);

// 3. Add Custom Meta Box for "Easy Stock Entry"
function anup_theme_add_stock_meta_box() {
    add_meta_box(
        'anup_stock_details',
        'Stock Signal Details',
        'anup_theme_render_stock_meta_box',
        'wpf_client_stock',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'anup_theme_add_stock_meta_box');

function anup_theme_render_stock_meta_box($post) {
    $symbol = get_post_meta($post->ID, 'stock_symbol', true);
    $signal = get_post_meta($post->ID, 'signal_type', true) ?: 'BUY';
    $buy = get_post_meta($post->ID, 'buy_price', true);
    $target = get_post_meta($post->ID, 'target_price', true);
    $sl = get_post_meta($post->ID, 'stop_loss', true);
    $risk = get_post_meta($post->ID, 'risk_level', true ) ?: 'Medium';
    $is_public = get_post_meta($post->ID, 'is_public_suggestion', true);
    $is_bonus = get_post_meta($post->ID, 'is_bonus_pick', true);
    $client_id = get_post_meta($post->ID, 'client_user_id', true);

    // Get all clients and admins for the dropdown
    $users = get_users(array('role__in' => array('client', 'administrator', 'stock_member')));

    wp_nonce_field('anup_stock_save', 'anup_stock_nonce');
    ?>
    <style>
        .stock-admin-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding: 10px; }
        .stock-field { margin-bottom: 15px; }
        .stock-field label { display: block; font-weight: bold; margin-bottom: 5px; }
        .stock-field input, .stock-field select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .stock-highlight { background: #f0f6ff; padding: 15px; border-radius: 4px; border: 1px solid #c2d9ff; margin-top: 10px; }
        .bonus-highlight { background: #fffbeb; border: 1px solid #fde68a; padding: 10px; border-radius: 4px; margin-top: 10px; }
    </style>
    <div class="stock-admin-grid">
        <div class="stock-field">
            <label>Stock Symbol (e.g. COLPAL)</label>
            <input type="text" name="stock_symbol" value="<?php echo esc_attr($symbol); ?>" placeholder="COLPAL">
        </div>
        <div class="stock-field">
            <label>Signal Type</label>
            <select name="signal_type">
                <option value="BUY" <?php selected($signal, 'BUY'); ?>>BUY SIGNAL</option>
                <option value="SELL" <?php selected($signal, 'SELL'); ?>>SELL SIGNAL</option>
            </select>
        </div>
        <div class="stock-field">
            <label>Entry Price (₹)</label>
            <input type="number" step="0.01" name="buy_price" value="<?php echo esc_attr($buy); ?>">
        </div>
        <div class="stock-field">
            <label>Target Price (₹)</label>
            <input type="number" step="0.01" name="target_price" value="<?php echo esc_attr($target); ?>">
        </div>
        <div class="stock-field">
            <label>Stop Loss (₹)</label>
            <input type="number" step="0.01" name="stop_loss" value="<?php echo esc_attr($sl); ?>">
        </div>
        <div class="stock-field">
            <label>Risk Level</label>
            <select name="risk_level">
                <option value="Low" <?php selected($risk, 'Low'); ?>>Low Risk</option>
                <option value="Medium" <?php selected($risk, 'Medium'); ?>>Medium Risk</option>
                <option value="High" <?php selected($risk, 'High'); ?>>High Risk</option>
            </select>
        </div>
    </div>

    <div class="bonus-highlight">
        <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
            <input type="checkbox" name="is_bonus_pick" value="1" <?php checked($is_bonus, '1'); ?> style="width:auto;">
            <strong style="color: #b45309;">🎁 MARK AS BONUS PICK</strong>
        </label>
        <p class="description" style="margin-left: 25px;">Bonus picks are highlighted with a gold badge in the user portal.</p>
    </div>

    <div class="stock-highlight">

        <h4 style="margin-top:0;">Member Assignment</h4>
        <div class="stock-field" style="margin-bottom:15px;">
            <label style="display:flex; align-items:center; gap:10px;">
                <input type="checkbox" name="is_public_suggestion" value="1" <?php checked($is_public, '1'); ?> style="width:auto;">
                <strong>Assign to ALL MEMBERS (Suggested Portfolio)</strong>
            </label>
        </div>
        <div class="stock-field">
            <label>Or Assign to Specific Member</label>
            <select name="client_user_id">
                <option value="">-- Select Member --</option>
                <?php foreach ($users as $user) : ?>
                    <option value="<?php echo $user->ID; ?>" <?php selected($client_id, $user->ID); ?>>
                        <?php echo esc_html($user->display_name); ?> (<?php echo esc_html($user->user_email); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="description">If "All Members" is checked above, this individual selection is ignored.</p>
        </div>
    </div>
    <?php
}

// 4. Save Meta Box Data
function anup_theme_save_stock_meta($post_id) {
    if (!isset($_POST['anup_stock_nonce']) || !wp_verify_nonce($_POST['anup_stock_nonce'], 'anup_stock_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    
    $fields = array('stock_symbol', 'signal_type', 'buy_price', 'target_price', 'stop_loss', 'risk_level', 'client_user_id');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    $public = isset($_POST['is_public_suggestion']) ? '1' : '0';
    update_post_meta($post_id, 'is_public_suggestion', $public);

    $bonus = isset($_POST['is_bonus_pick']) ? '1' : '0';
    update_post_meta($post_id, 'is_bonus_pick', $bonus);
}
add_action('save_post', 'anup_theme_save_stock_meta');
