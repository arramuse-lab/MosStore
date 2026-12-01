<?php
/**
 * Archive template for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mosstore_opts        = mosstore_get_options();
$mosstore_has_sidebar = ( 'none' !== $mosstore_opts['sidebar_position'] );
?>

<section class="ms-page-section">
	<div class="ms-container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="ms-page-header">
			<?php the_archive_title( '<h1 class="ms-page-title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="ms-archive-desc">', '</div>' ); ?>
		</header>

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
									'is_lcp' => ( 0 === $mosstore_idx ),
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
						<h2><?php esc_html_e( 'No Entries Found', 'mosstore' ); ?></h2>
						<p><?php esc_html_e( 'There are currently no published items in this archive.', 'mosstore' ); ?></p>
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
