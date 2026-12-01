<?php
/**
 * Template Name: Storefront Boutique
 * Template Post Type: page
 *
 * Full-width editorial boutique storefront template.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/storefront-showcase',
	null,
	array(
		'hero_h1' => true,
	)
);

while ( have_posts() ) :
	the_post();
	$mosstore_raw_content = trim( (string) get_the_content() );
	if ( '' !== $mosstore_raw_content ) :
		?>
		<section class="ms-storefront-editorial">
			<div class="ms-container">
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="ms-page-links" aria-label="' . esc_attr__( 'Page navigation', 'mosstore' ) . '">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
