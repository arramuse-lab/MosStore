<?php
/**
 * Curated editorial stories strip displayed above footer on single posts.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

$mosstore_current_id = get_the_ID();
$mosstore_more_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => $mosstore_current_id ? array( $mosstore_current_id ) : array(),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $mosstore_more_query->have_posts() ) {
	return;
}
?>
<section class="ms-more-stories" aria-labelledby="ms-more-stories-title">
	<div class="ms-container">
		<h2 id="ms-more-stories-title" class="ms-section-heading"><?php esc_html_e( 'More From The Journal', 'mosstore' ); ?></h2>
		<div class="ms-stories-grid">
			<?php
			while ( $mosstore_more_query->have_posts() ) :
				$mosstore_more_query->the_post();
				$mosstore_story_title = mosstore_get_post_title();
				?>
				<article <?php post_class( 'ms-story-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="ms-story-media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $mosstore_story_title ); ?>">
							<?php
							the_post_thumbnail(
								'mosstore-card',
								array(
									'class'    => 'ms-story-img',
									'loading'  => 'lazy',
									'decoding' => 'async',
								)
							);
							?>
						</a>
					<?php endif; ?>
					<div class="ms-story-body">
						<a class="ms-story-date" href="<?php the_permalink(); ?>">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( '' ) ); ?></time>
						</a>
						<h3 class="ms-story-title">
							<a href="<?php the_permalink(); ?>"><?php echo esc_html( $mosstore_story_title ); ?></a>
						</h3>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
