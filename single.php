<?php
/**
 * Single post template for MosStore.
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

		<div class="ms-layout-grid<?php echo $mosstore_has_sidebar ? ' has-sidebar' : ''; ?>">
			<div class="ms-primary-column">
				<?php
				while ( have_posts() ) :
					the_post();
					$mosstore_cats      = get_the_category();
					$mosstore_author_id = (int) get_the_author_meta( 'ID' );
					$mosstore_bio       = get_the_author_meta( 'description' );
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'ms-single-article' ); ?>>
						<header class="ms-article-header">
							<?php if ( ! empty( $mosstore_cats ) ) : ?>
								<div class="ms-article-cats">
									<?php foreach ( $mosstore_cats as $mosstore_cat ) : ?>
										<a class="ms-cat-pill" href="<?php echo esc_url( get_category_link( $mosstore_cat->term_id ) ); ?>">
											<?php echo esc_html( $mosstore_cat->name ); ?>
										</a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<h1 class="ms-article-title"><?php echo esc_html( mosstore_get_post_title() ); ?></h1>

							<div class="ms-article-meta">
								<?php
								$mosstore_author_name = get_the_author();
								if ( '' !== trim( (string) $mosstore_author_name ) ) :
									?>
									<span class="ms-meta-author">
										<a href="<?php echo esc_url( get_author_posts_url( $mosstore_author_id ) ); ?>">
											<?php echo esc_html( $mosstore_author_name ); ?>
										</a>
									</span>
									<span class="ms-meta-sep" aria-hidden="true">/</span>
								<?php endif; ?>
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
									<?php echo esc_html( get_the_date( '' ) ); ?>
								</time>
							</div>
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
								<?php if ( get_the_post_thumbnail_caption() ) : ?>
									<figcaption class="ms-article-hero-caption"><?php echo wp_kses_post( get_the_post_thumbnail_caption() ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>

						<div class="entry-content">
							<?php
							the_content();
							wp_link_pages(
								array(
									'before'      => '<nav class="ms-page-links" aria-label="' . esc_attr__( 'Post pages', 'mosstore' ) . '"><span class="ms-page-links-label">' . esc_html__( 'Pages:', 'mosstore' ) . '</span>',
									'after'       => '</nav>',
									'link_before' => '<span class="ms-page-num">',
									'link_after'  => '</span>',
								)
							);
							?>
						</div>

						<?php
						$mosstore_tags = get_the_tags();
						if ( ! empty( $mosstore_tags ) ) :
							?>
							<footer class="ms-article-tags">
								<span class="ms-tags-label"><?php esc_html_e( 'Tagged:', 'mosstore' ); ?></span>
								<?php foreach ( $mosstore_tags as $mosstore_tag ) : ?>
									<a class="ms-tag-chip" href="<?php echo esc_url( get_tag_link( $mosstore_tag->term_id ) ); ?>">
										<?php echo esc_html( $mosstore_tag->name ); ?>
									</a>
								<?php endforeach; ?>
							</footer>
						<?php endif; ?>

						<section class="ms-author-box" aria-label="<?php esc_attr_e( 'About the author', 'mosstore' ); ?>">
							<div class="ms-author-avatar">
								<?php
								$mosstore_avatar = get_avatar(
									$mosstore_author_id,
									64,
									'',
									get_the_author(),
									array(
										'loading' => 'lazy',
										'class'   => 'ms-avatar-img',
									)
								);
								if ( $mosstore_avatar ) {
									echo wp_kses_post( $mosstore_avatar );
								} else {
									echo '<img class="ms-avatar-img" src="' . esc_url( get_template_directory_uri() . '/assets/images/default-avatar.svg' ) . '" width="64" height="64" loading="lazy" alt="' . esc_attr( get_the_author() ) . '">';
								}
								?>
							</div>
							<div class="ms-author-info">
								<h2 class="ms-author-name">
									<a href="<?php echo esc_url( get_author_posts_url( $mosstore_author_id ) ); ?>">
										<?php echo esc_html( get_the_author() ); ?>
									</a>
								</h2>
								<?php if ( $mosstore_bio ) : ?>
									<p class="ms-author-bio"><?php echo esc_html( $mosstore_bio ); ?></p>
								<?php endif; ?>
							</div>
						</section>
					</article>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="ms-nav-kicker">' . esc_html__( 'Previous Story', 'mosstore' ) . '</span><span class="ms-nav-title">%title</span>',
							'next_text' => '<span class="ms-nav-kicker">' . esc_html__( 'Next Story', 'mosstore' ) . '</span><span class="ms-nav-title">%title</span>',
						)
					);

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
get_template_part( 'template-parts/more-stories' );
get_footer();
