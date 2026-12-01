<?php
// Include after wp-load with the plugin active, in a disposable site.
$old_exclude = get_theme_mod('wprt_page_exclude', '');
$old_sort = get_theme_mod('table_column_sort', 0);
try {
    set_theme_mod('wprt_page_exclude', '');
    set_theme_mod('table_column_sort', 0);
    do_action('wp');
    $table = '<table><tr><td>Example</td></tr></table>';
    $content = apply_filters('the_content', $table);
    if (strpos($content, 'class="wprt-container"') === false || strpos($content, '<table>') === false) throw new Exception('content wrapper missing');
    do_action('wp_enqueue_scripts');
    if (!wp_script_is('wprt-script', 'enqueued')) throw new Exception('responsive script missing');
    $script = wp_scripts()->registered['wprt-script'];
    if (strpos($script->src, 'wprt-script.js') === false) throw new Exception('wrong unsorted script');
    ob_start(); do_action('wp_head'); $head = ob_get_clean();
    if (strpos($head, '.table-responsive') === false || strpos($head, 'overflow-x: auto') === false) throw new Exception('responsive styles missing');
    set_theme_mod('table_column_sort', 1);
    wp_deregister_script('wprt-script');
    do_action('wp_enqueue_scripts');
    if (!str_contains(wp_scripts()->registered['wprt-script']->src, 'wprt-sort-script.js')) throw new Exception('sorting asset missing');
    ob_start(); do_action('wp_head'); $sorted_head = ob_get_clean();
    foreach (['polygon(50% 0, 100% 100%, 0 100%)', 'polygon(0 0, 100% 0, 50% 100%)'] as $triangle) {
        if (!str_contains($sorted_head, $triangle)) throw new Exception('sort direction style missing');
    }
    echo "wp-responsive-table WP hooks OK\n";
} finally {
    set_theme_mod('wprt_page_exclude', $old_exclude);
    set_theme_mod('table_column_sort', $old_sort);
}
