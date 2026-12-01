<?php
/**
 * Standard page template for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mosstore_opts        = mosstore_get_options();
$mosstore_has_sidebar = ( 'none' !== $mosstore_opts['sidebar_position'] );
$mosstore_is_wc_page  = ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) );
if ( $mosstore_is_wc_page ) {
	$mosstore_has_sidebar = false;
}
?>

<section class="ms-page-section">
	<div class="ms-container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<div class="ms-layout-grid<?php echo $mosstore_has_sidebar ? ' has-sidebar' : ''; ?>">
			<div class="ms-primary-column">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'ms-single-page' ); ?>>
						<header class="ms-page-header">
							<h1 class="ms-page-title"><?php echo esc_html( mosstore_get_post_title() ); ?></h1>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<figure class="ms-article-hero">
								<?php
								the_post_thumbnail(
									'large',
									array(
										'class'         => 'ms-article-hero-img',
										'loading'       => 'eager',
										'decoding'      => 'sync',
										'fetchpriority' => 'high',
									)
								);
								?>
							</figure>
						<?php endif; ?>

						<div class="entry-content">
							<?php
							the_content();
							wp_link_pages(
								array(
									'before'      => '<nav class="ms-page-links" aria-label="' . esc_attr__( 'Page navigation', 'mosstore' ) . '"><span class="ms-page-links-label">' . esc_html__( 'Pages:', 'mosstore' ) . '</span>',
									'after'       => '</nav>',
									'link_before' => '<span class="ms-page-num">',
									'link_after'  => '</span>',
								)
							);
							?>
						</div>
					</article>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
				?>
			</div>

			<?php if ( $mosstore_has_sidebar ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
