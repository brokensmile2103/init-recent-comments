<?php
/**
 * Uninstall handler for Init Recent Comments.
 *
 * @package InitRecentComments
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

// Xóa option settings chính.
// Lưu ý: uninstall.php chạy độc lập, KHÔNG include file chính của plugin,
// nên các constant như INIT_PLUGIN_SUITE_IRC_OPTION sẽ KHÔNG tồn tại ở đây.
// Phải dùng đúng tên option key thực tế (khớp với hàm register_setting() trong settings-page.php).
delete_option( 'init_plugin_suite_init_recent_comments_settings' );

// 2.0.3: phiên bản dữ liệu dùng cho cache khi site không có object cache bền + transient cache danh sách.
delete_option( 'init_plugin_suite_recent_comments_data_version' );

global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Dọn transient của plugin khi gỡ.
$wpdb->query(
	"DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_irc\\_%' OR option_name LIKE '\\_transient\\_timeout\\_irc\\_%'"
);
