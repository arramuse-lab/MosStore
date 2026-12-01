<?php
/**
 * Signature 4-band boutique storefront showcase template part.
 *
 * Bands:
 * 1. Full-bleed Hero Campaign Banner (LCP eager)
 * 2. 4-column Square NEW ARRIVAL Showcase Grid + View All CTA
 * 3. Full-bleed Editorial Campaign Lookbook Banner with oversized wordmark
 * 4. Horizontal BEST SELLER Carousel Strip with Sold Out badges and scroll controls
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

$mosstore_opts            = mosstore_get_options();
$mosstore_svg_allowed     = mosstore_allowed_svg_tags();
$mosstore_hero_uses_h1    = ! empty( $args['hero_h1'] );
$mosstore_wc_ready        = class_exists( 'WooCommerce' ) && function_exists( 'mosstore_get_storefront_products' );
$mosstore_shop_permalink  = ( function_exists( 'wc_get_page_permalink' ) && wc_get_page_permalink( 'shop' ) ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$mosstore_view_all_url    = ! empty( $mosstore_opts['new_arrivals_url'] ) ? $mosstore_opts['new_arrivals_url'] : $mosstore_shop_permalink;
$mosstore_campaign_url    = ! empty( $mosstore_opts['campaign_cta_url'] ) ? $mosstore_opts['campaign_cta_url'] : $mosstore_shop_permalink;
$mosstore_watermark_text  = ! empty( $mosstore_opts['campaign_watermark'] ) ? $mosstore_opts['campaign_watermark'] : get_bloginfo( 'name' );
$mosstore_hero_img_id     = absint( $mosstore_opts['hero_image_id'] );
$mosstore_campaign_img_id = absint( $mosstore_opts['campaign_image_id'] );
?>

<?php if ( ! empty( $mosstore_opts['show_hero'] ) ) : ?>
	<section class="ms-hero" aria-label="<?php esc_attr_e( 'Featured Campaign', 'mosstore' ); ?>">
		<div class="ms-hero-media">
			<?php if ( $mosstore_hero_img_id > 0 ) : ?>
				<?php
				echo wp_get_attachment_image(
					$mosstore_hero_img_id,
					'mosstore-hero',
					false,
					array(
						'class'         => 'ms-hero-img',
						'loading'       => 'eager',
						'decoding'      => 'sync',
						'fetchpriority' => 'high',
					)
				);
				?>
			<?php else : ?>
				<div class="ms-hero-ambient" aria-hidden="true"></div>
			<?php endif; ?>
			<div class="ms-hero-scrim" aria-hidden="true"></div>
		</div>

		<div class="ms-hero-content">
			<?php if ( ! empty( $mosstore_opts['hero_eyebrow'] ) ) : ?>
				<p class="ms-hero-eyebrow"><?php echo esc_html( $mosstore_opts['hero_eyebrow'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $mosstore_opts['hero_title'] ) ) : ?>
				<?php if ( $mosstore_hero_uses_h1 ) : ?>
					<h1 class="ms-hero-title"><?php echo esc_html( $mosstore_opts['hero_title'] ); ?></h1>
				<?php else : ?>
					<h2 class="ms-hero-title"><?php echo esc_html( $mosstore_opts['hero_title'] ); ?></h2>
				<?php endif; ?>
			<?php elseif ( $mosstore_hero_uses_h1 ) : ?>
				<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>
			<?php endif; ?>

			<?php if ( ! empty( $mosstore_opts['hero_subtitle'] ) ) : ?>
				<p class="ms-hero-subtitle"><?php echo esc_html( $mosstore_opts['hero_subtitle'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $mosstore_opts['hero_cta_label'] ) && ! empty( $mosstore_opts['hero_cta_url'] ) ) : ?>
				<div class="ms-hero-cta-wrap">
					<a class="ms-btn ms-btn-hero" href="<?php echo esc_url( $mosstore_opts['hero_cta_url'] ); ?>">
						<?php echo esc_html( $mosstore_opts['hero_cta_label'] ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php elseif ( $mosstore_hero_uses_h1 ) : ?>
	<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>
<?php endif; ?>

<?php if ( ! empty( $mosstore_opts['show_new_arrivals'] ) ) : ?>
	<?php
	$mosstore_new_products = $mosstore_wc_ready ? mosstore_get_storefront_products( 'new', 4 ) : array();
	?>
	<?php if ( ! empty( $mosstore_new_products ) ) : ?>
		<section id="ms-new-arrivals" class="ms-showcase-section" aria-labelledby="ms-new-arrivals-heading">
			<div class="ms-container">
				<h2 id="ms-new-arrivals-heading" class="ms-section-heading">
					<?php echo esc_html( ! empty( $mosstore_opts['new_arrivals_title'] ) ? $mosstore_opts['new_arrivals_title'] : __( 'NEW ARRIVAL', 'mosstore' ) ); ?>
				</h2>

				<div class="ms-arrival-grid">
					<?php foreach ( $mosstore_new_products as $mosstore_idx => $mosstore_product ) : ?>
						<?php
						$mosstore_prod_id    = $mosstore_product->get_id();
						$mosstore_prod_url   = get_permalink( $mosstore_prod_id );
						$mosstore_prod_name  = $mosstore_product->get_name();
						$mosstore_prod_img   = $mosstore_product->get_image_id();
						$mosstore_is_soldout = ! $mosstore_product->is_in_stock();
						?>
						<article class="ms-arrival-card<?php echo $mosstore_is_soldout ? ' ms-is-soldout' : ''; ?>">
							<a class="ms-arrival-link" href="<?php echo esc_url( $mosstore_prod_url ); ?>" aria-label="<?php echo esc_attr( $mosstore_prod_name ); ?>">
								<div class="ms-arrival-media">
									<?php if ( $mosstore_prod_img ) : ?>
										<?php
										echo wp_get_attachment_image(
											$mosstore_prod_img,
											'mosstore-square',
											false,
											array(
												'class'         => 'ms-arrival-img',
												'loading'       => 'eager',
												'decoding'      => ( 0 === $mosstore_idx && 0 === $mosstore_hero_img_id ) ? 'sync' : 'async',
												'fetchpriority' => ( 0 === $mosstore_idx && 0 === $mosstore_hero_img_id ) ? 'high' : 'auto',
											)
										);
										?>
									<?php else : ?>
										<div class="ms-media-placeholder" aria-hidden="true"><span><?php echo esc_html( $mosstore_prod_name ); ?></span></div>
									<?php endif; ?>
									<?php if ( $mosstore_is_soldout ) : ?>
										<span class="ms-badge-soldout"><?php esc_html_e( 'Sold Out', 'mosstore' ); ?></span>
									<?php endif; ?>
								</div>
								<div class="ms-arrival-caption">
									<span class="ms-arrival-name"><?php echo esc_html( $mosstore_prod_name ); ?></span>
									<span class="ms-arrival-price"><?php echo wp_kses_post( $mosstore_product->get_price_html() ); ?></span>
								</div>
							</a>
						</article>
					<?php endforeach; ?>
				</div>

				<div class="ms-section-action">
					<a class="ms-btn ms-btn-accent" href="<?php echo esc_url( $mosstore_view_all_url ); ?>">
						<?php esc_html_e( 'View All', 'mosstore' ); ?>
					</a>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>

<?php if ( ! empty( $mosstore_opts['show_campaign'] ) ) : ?>
	<section class="ms-campaign-band" aria-label="<?php esc_attr_e( 'Editorial Lookbook', 'mosstore' ); ?>">
		<div class="ms-campaign-media">
			<?php if ( $mosstore_campaign_img_id > 0 ) : ?>
				<?php
				echo wp_get_attachment_image(
					$mosstore_campaign_img_id,
					'mosstore-campaign',
					false,
					array(
						'class'    => 'ms-campaign-img',
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			<?php else : ?>
				<div class="ms-campaign-ambient" aria-hidden="true"></div>
			<?php endif; ?>
			<div class="ms-campaign-scrim" aria-hidden="true"></div>
		</div>

		<?php if ( '' !== trim( (string) $mosstore_watermark_text ) ) : ?>
			<p class="ms-campaign-watermark" aria-hidden="true"><?php echo esc_html( strtoupper( $mosstore_watermark_text ) ); ?></p>
		<?php endif; ?>

		<div class="ms-campaign-overlay">
			<?php if ( ! empty( $mosstore_opts['campaign_caption'] ) ) : ?>
				<p class="ms-campaign-caption"><?php echo esc_html( $mosstore_opts['campaign_caption'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $mosstore_opts['campaign_cta_label'] ) && ! empty( $mosstore_campaign_url ) ) : ?>
				<a class="ms-btn ms-btn-hero" href="<?php echo esc_url( $mosstore_campaign_url ); ?>">
					<?php echo esc_html( $mosstore_opts['campaign_cta_label'] ); ?>
				</a>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( ! empty( $mosstore_opts['show_bestsellers'] ) ) : ?>
	<?php
	$mosstore_best_products = $mosstore_wc_ready ? mosstore_get_storefront_products( 'bestseller', 10 ) : array();
	?>
	<?php if ( ! empty( $mosstore_best_products ) ) : ?>
		<section class="ms-showcase-section ms-bestseller-section" aria-labelledby="ms-bestseller-heading">
			<div class="ms-container">
				<h2 id="ms-bestseller-heading" class="ms-section-heading">
					<?php echo esc_html( ! empty( $mosstore_opts['bestsellers_title'] ) ? $mosstore_opts['bestsellers_title'] : __( 'BEST SELLER', 'mosstore' ) ); ?>
				</h2>

				<div class="ms-carousel-shell" data-ms-carousel>
					<button
						type="button"
						class="ms-carousel-arrow ms-carousel-prev"
						data-ms-carousel-prev
						aria-label="<?php esc_attr_e( 'Scroll best sellers left', 'mosstore' ); ?>"
					>
						<?php echo wp_kses( mosstore_icon_svg( 'chevron-left' ), $mosstore_svg_allowed ); ?>
					</button>

					<div class="ms-carousel-track" data-ms-carousel-track tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Best selling products', 'mosstore' ); ?>">
						<?php foreach ( $mosstore_best_products as $mosstore_bs_product ) : ?>
							<?php
							$mosstore_bs_id      = $mosstore_bs_product->get_id();
							$mosstore_bs_url     = get_permalink( $mosstore_bs_id );
							$mosstore_bs_name    = $mosstore_bs_product->get_name();
							$mosstore_bs_img     = $mosstore_bs_product->get_image_id();
							$mosstore_bs_soldout = ! $mosstore_bs_product->is_in_stock();
							?>
							<article class="ms-bestseller-card<?php echo $mosstore_bs_soldout ? ' ms-is-soldout' : ''; ?>">
								<a class="ms-bestseller-link" href="<?php echo esc_url( $mosstore_bs_url ); ?>">
									<div class="ms-bestseller-media">
										<?php if ( $mosstore_bs_img ) : ?>
											<?php
											echo wp_get_attachment_image(
												$mosstore_bs_img,
												'mosstore-square',
												false,
												array(
													'class'    => 'ms-bestseller-img',
													'loading'  => 'lazy',
													'decoding' => 'async',
												)
											);
											?>
										<?php else : ?>
											<div class="ms-media-placeholder" aria-hidden="true"><span><?php echo esc_html( $mosstore_bs_name ); ?></span></div>
										<?php endif; ?>
										<?php if ( $mosstore_bs_soldout ) : ?>
											<span class="ms-badge-soldout"><?php esc_html_e( 'Sold Out', 'mosstore' ); ?></span>
										<?php endif; ?>
									</div>
									<div class="ms-bestseller-info">
										<h3 class="ms-bestseller-title"><?php echo esc_html( $mosstore_bs_name ); ?></h3>
										<div class="ms-bestseller-price"><?php echo wp_kses_post( $mosstore_bs_product->get_price_html() ); ?></div>
									</div>
								</a>
							</article>
						<?php endforeach; ?>
					</div>

					<button
						type="button"
						class="ms-carousel-arrow ms-carousel-next"
						data-ms-carousel-next
						aria-label="<?php esc_attr_e( 'Scroll best sellers right', 'mosstore' ); ?>"
					>
						<?php echo wp_kses( mosstore_icon_svg( 'chevron-right' ), $mosstore_svg_allowed ); ?>
					</button>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>
