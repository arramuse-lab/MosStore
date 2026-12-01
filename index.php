<?php
/**
 * Main blog index and default front page template for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mosstore_opts         = mosstore_get_options();
$mosstore_has_sidebar  = ( 'none' !== $mosstore_opts['sidebar_position'] );
$mosstore_is_main_home = ( is_front_page() && is_home() && ! is_paged() );

if ( $mosstore_is_main_home ) {
	get_template_part(
		'template-parts/storefront-showcase',
		null,
		array(
			'hero_h1' => false,
		)
	);
}
?>

<section class="ms-page-section">
	<div class="ms-container">
		<?php if ( ! $mosstore_is_main_home ) : ?>
			<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
			<header class="ms-page-header">
				<h1 class="ms-page-title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} else {
						esc_html_e( 'Latest Editorial', 'mosstore' );
					}
					?>
				</h1>
			</header>
		<?php elseif ( have_posts() ) : ?>
			<header class="ms-journal-header">
				<h2 class="ms-section-heading"><?php esc_html_e( 'JOURNAL', 'mosstore' ); ?></h2>
			</header>
		<?php endif; ?>

		<div class="ms-layout-grid<?php echo $mosstore_has_sidebar ? ' has-sidebar' : ''; ?>">
			<div class="ms-primary-column">
				<?php if ( have_posts() ) : ?>
					<div class="ms-post-grid">
						<?php
						$mosstore_idx = 0;
						while ( have_posts() ) :
							the_post();
							get_template_part(
								'template-parts/post-card',
								null,
								array(
									'is_lcp' => ( 0 === $mosstore_idx && ! $mosstore_is_main_home ),
								)
							);
							++$mosstore_idx;
						endwhile;
						?>
					</div>

					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => esc_html__( 'Previous', 'mosstore' ),
							'next_text' => esc_html__( 'Next', 'mosstore' ),
						)
					);
					?>
				<?php else : ?>
					<div class="ms-empty-state">
						<h2><?php esc_html_e( 'Nothing Published Yet', 'mosstore' ); ?></h2>
						<p><?php esc_html_e( 'New editorial stories and seasonal drops will appear here soon.', 'mosstore' ); ?></p>
						<?php get_search_form(); ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $mosstore_has_sidebar ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
