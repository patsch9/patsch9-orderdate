<?php
/** Explicit settings cleanup; order dates, proposals and history remain. @package Patsch9Orderdate */
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
wp_clear_scheduled_hook( 'p9od_index_orders' );
if ( 'yes' !== get_option( 'p9od_delete_data_on_uninstall', 'no' ) ) {
	return;
}
foreach ( array( 'p9od_settings', 'p9od_index_progress', 'p9od_delete_data_on_uninstall', 'woocommerce_p9od_pay_on_pickup_settings' ) as $p9od_option ) {
	delete_option( $p9od_option );
}
foreach ( array( '_p9od_rules', '_p9od_order_deadline', '_p9od_order_available_from', '_p9od_pay_on_pickup' ) as $p9od_key ) {
	delete_post_meta_by_key( $p9od_key );
}

delete_metadata( 'term', 0, 'p9od_pay_on_pickup', '', true );
