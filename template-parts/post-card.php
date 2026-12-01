<?php
/**
 * LCP-aware editorial post card template part.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

$mosstore_is_lcp = ! empty( $args['is_lcp'] );
$mosstore_cats   = get_the_category();
$mosstore_title  = mosstore_get_post_title();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ms-post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="ms-post-card-media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $mosstore_title ); ?>">
			<?php
			the_post_thumbnail(
				'mosstore-card',
				array(
					'class'         => 'ms-post-card-img',
					'loading'       => $mosstore_is_lcp ? 'eager' : 'lazy',
					'decoding'      => $mosstore_is_lcp ? 'sync' : 'async',
					'fetchpriority' => $mosstore_is_lcp ? 'high' : 'auto',
				)
			);
			?>
			<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="ms-sticky-badge"><?php esc_html_e( 'Featured', 'mosstore' ); ?></span>
			<?php endif; ?>
		</a>
	<?php endif; ?>

	<div class="ms-post-card-body">
		<div class="ms-post-card-meta">
			<?php if ( ! has_post_thumbnail() && is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="ms-sticky-badge ms-sticky-inline"><?php esc_html_e( 'Featured', 'mosstore' ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $mosstore_cats ) ) : ?>
				<a class="ms-post-card-cat" href="<?php echo esc_url( get_category_link( $mosstore_cats[0]->term_id ) ); ?>">
					<?php echo esc_html( $mosstore_cats[0]->name ); ?>
				</a>
				<span class="ms-meta-sep" aria-hidden="true">/</span>
			<?php endif; ?>

			<a class="ms-post-card-date" href="<?php the_permalink(); ?>">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
					<?php echo esc_html( get_the_date( '' ) ); ?>
				</time>
			</a>
		</div>

		<h2 class="ms-post-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( $mosstore_title ); ?></a>
		</h2>

		<div class="ms-post-card-excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>
