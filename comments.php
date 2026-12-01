<?php
/**
 * Comments template for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="ms-comments-area" aria-label="<?php esc_attr_e( 'Comments', 'mosstore' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="ms-comments-title">
			<?php
			$mosstore_comment_count = (int) get_comments_number();
			echo esc_html(
				sprintf(
					/* translators: 1: comment count, 2: post title */
					_n(
						'%1$s Comment on "%2$s"',
						'%1$s Comments on "%2$s"',
						$mosstore_comment_count,
						'mosstore'
					),
					number_format_i18n( $mosstore_comment_count ),
					mosstore_get_post_title()
				)
			);
			?>
		</h2>

		<ol class="ms-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( 'Older Comments', 'mosstore' ),
				'next_text' => esc_html__( 'Newer Comments', 'mosstore' ),
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="ms-comments-closed"><?php esc_html_e( 'Comments are closed.', 'mosstore' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply_before' => '<h2 id="reply-title" class="ms-comment-reply-title">',
			'title_reply_after'  => '</h2>',
			'class_submit'       => 'ms-btn ms-btn-accent',
		)
	);
	?>
</section>
