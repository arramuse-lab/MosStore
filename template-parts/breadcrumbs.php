<?php
/**
 * Accessible breadcrumb trail template part.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

$mosstore_crumbs = mosstore_get_breadcrumb_items();
if ( empty( $mosstore_crumbs ) ) {
	return;
}
$mosstore_total = count( $mosstore_crumbs );
?>
<nav class="ms-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'mosstore' ); ?>">
	<ol class="ms-breadcrumb-list">
		<?php foreach ( $mosstore_crumbs as $mosstore_i => $mosstore_crumb ) : ?>
			<?php $mosstore_is_last = ( $mosstore_i === $mosstore_total - 1 ); ?>
			<li class="ms-breadcrumb-item">
				<?php if ( ! $mosstore_is_last && ! empty( $mosstore_crumb['url'] ) ) : ?>
					<a href="<?php echo esc_url( $mosstore_crumb['url'] ); ?>"><?php echo esc_html( $mosstore_crumb['label'] ); ?></a>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $mosstore_crumb['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
