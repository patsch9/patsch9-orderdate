<?php
/** Scheduled work and portable order statuses at deactivation. @package Patsch9Orderdate */
namespace Patsch9\Orderdate;
defined( 'ABSPATH' ) || exit;

final class Lifecycle {
	public static function deactivate(): void {
		wp_clear_scheduled_hook( 'p9od_index_orders' );
		if ( function_exists( 'as_unschedule_all_actions' ) ) {
			as_unschedule_all_actions( 'p9od_index_orders' );
		}
		if ( ! function_exists( 'wc_get_orders' ) ) {
			self::fallback_statuses();
			return;
		}
		do {
			$orders = wc_get_orders( array( 'type' => 'shop_order', 'status' => array( 'p9od-ready', 'p9od-collected' ), 'limit' => 100 ) );
			$changed = 0;
			foreach ( $orders as $order ) {
				$previous = $order->get_status();
				$order->update_meta_data( '_p9od_deactivated_status', $previous );
				$paid = $order->get_date_paid() || (float) $order->get_total() <= 0;
				$target = 'p9od-collected' === $previous && $paid ? 'completed' : ( $paid ? 'processing' : 'on-hold' );
				$paid_at = $order->get_date_paid( 'edit' );
				$completed_at = $order->get_date_completed( 'edit' );
				$order->set_status( $target );
				$order->set_date_paid( $paid_at );
				$order->set_date_completed( $completed_at );
				// This is storage maintenance, not a new fulfilment/payment event.
				// Persist through the active WooCommerce store without WC_Order::save()'s
				// status-transition emails, invoice triggers or new completion dates.
				$order->get_data_store()->update( $order );
				++$changed;
			}
		} while ( count( $orders ) === 100 && $changed );
		if ( $orders && ! $changed ) {
			self::fallback_statuses();
		}
	}

	/** WooCommerce may already be inactive; retain visibility in both storage engines. */
	private static function fallback_statuses(): void {
		global $wpdb;
		foreach ( array( 'wc-p9od-ready' => 'wc-on-hold', 'wc-p9od-collected' => 'wc-on-hold' ) as $source => $target ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- WooCommerce CRUD is unavailable; map only this plugin's statuses during deactivation.
			$wpdb->query( $wpdb->prepare( 'UPDATE %i SET post_status=%s WHERE post_type=%s AND post_status=%s', $wpdb->posts, $target, 'shop_order', $source ) );
		}
		$table = $wpdb->prefix . 'wc_orders';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Detect optional HPOS storage without loading WooCommerce.
		if ( $table === $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) ) {
			foreach ( array( 'wc-p9od-ready' => 'wc-on-hold', 'wc-p9od-collected' => 'wc-on-hold' ) as $source => $target ) {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Preserve access to orders if WooCommerce was deactivated first.
				$wpdb->query( $wpdb->prepare( 'UPDATE %i SET status=%s WHERE type=%s AND status=%s', $table, $target, 'shop_order', $source ) );
			}
		}
		wp_cache_flush();
	}
}
