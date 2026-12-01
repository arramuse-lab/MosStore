<?php
/**
 * Editorial sidebar template for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;
?>
<aside class="ms-sidebar" aria-label="<?php esc_attr_e( 'Editorial Sidebar', 'mosstore' ); ?>">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<section class="ms-widget">
			<h2 class="ms-widget-title"><?php esc_html_e( 'Search', 'mosstore' ); ?></h2>
			<?php get_search_form(); ?>
		</section>

		<?php
		$mosstore_recent_posts = get_posts(
			array(
				'numberposts'         => 5,
				'post_status'         => 'publish',
				'ignore_sticky_posts' => true,
			)
		);
		if ( ! empty( $mosstore_recent_posts ) ) :
			?>
			<section class="ms-widget">
				<h2 class="ms-widget-title"><?php esc_html_e( 'Recent Stories', 'mosstore' ); ?></h2>
				<ul class="ms-widget-list">
					<?php foreach ( $mosstore_recent_posts as $mosstore_rpost ) : ?>
						<li>
							<a href="<?php echo esc_url( get_permalink( $mosstore_rpost->ID ) ); ?>">
								<?php echo esc_html( mosstore_get_post_title( $mosstore_rpost->ID ) ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php
		$mosstore_sidebar_cats = get_categories(
			array(
				'number'     => 8,
				'hide_empty' => true,
			)
		);
		if ( ! empty( $mosstore_sidebar_cats ) ) :
			?>
			<section class="ms-widget">
				<h2 class="ms-widget-title"><?php esc_html_e( 'Categories', 'mosstore' ); ?></h2>
				<ul class="ms-widget-list">
					<?php foreach ( $mosstore_sidebar_cats as $mosstore_scat ) : ?>
						<li>
							<a href="<?php echo esc_url( get_category_link( $mosstore_scat->term_id ) ); ?>">
								<?php echo esc_html( $mosstore_scat->name ); ?>
							</a>
							<span class="ms-count-badge"><?php echo esc_html( (string) $mosstore_scat->count ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>
	<?php endif; ?>
</aside>
