<?php
/** Pure structural regressions for supported and customized checkout layouts. */
define( 'ABSPATH', __DIR__ );
require dirname( __DIR__ ) . '/includes/class-blocks.php';
use Patsch9\Orderdate\Blocks;
$node = static fn( $name, $children = array(), $content = array() ) => array( 'blockName' => $name, 'innerBlocks' => $children, 'innerContent' => $content );
$actions = $node( 'woocommerce/checkout-actions-block' );
$root = $node( 'woocommerce/checkout-fields-block', array( $actions ), array( '<div>', null, '</div>' ) );
$inserted = Blocks::insert_block( $root );
if ( 'patsch9-orderdate/pickup-date' !== $inserted['innerBlocks'][0]['blockName'] || $inserted !== Blocks::insert_block( $inserted ) ) {
    throw new RuntimeException( 'Insertion must precede checkout actions and be idempotent.' );
}
$custom = $node( 'woocommerce/checkout-fields-block', array( $node( 'core/group', array( $node( 'patsch9-orderdate/pickup-date' ) ), array( null ) ), $actions ), array( null, null ) );
if ( $custom !== Blocks::insert_block( $custom ) ) {
    throw new RuntimeException( 'A nested editor-provided pickup field must not be duplicated.' );
}
$malformed = $root;
$malformed['innerContent'] = array( '<div></div>' );
if ( $malformed !== Blocks::insert_block( $malformed ) ) {
    throw new RuntimeException( 'Unknown structures must not be corrupted.' );
}
echo "PASS: Checkout block placement, nested deduplication and unknown layouts.\n";
