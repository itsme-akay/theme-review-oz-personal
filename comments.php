<?php
/**
 * Comments + comment form.
 *
 * @package OZ_Personal
 */

if ( post_password_required() ) {
	return;
}

$oz_field     = 'mt-2 block w-full rounded-md border border-zinc-900/10 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:border-accent focus:outline-none dark:border-white/10 dark:bg-zinc-800/80 dark:text-zinc-100';
$oz_label     = 'block text-sm font-medium text-zinc-700 dark:text-zinc-300';
$oz_commenter = wp_get_current_commenter();
$oz_req       = (bool) get_option( 'require_name_email' );
$oz_star      = $oz_req ? ' <span aria-hidden="true">*</span>' : '';
?>
<section id="comments" class="oz-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="font-display text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">
			<?php
			$oz_n = get_comments_number();
			/* translators: %s: comment count */
			printf( esc_html( _n( '%s comment', '%s comments', $oz_n, 'oz-personal' ) ), esc_html( number_format_i18n( $oz_n ) ) );
			?>
		</h2>

		<ol class="oz-comment-list mt-6 space-y-6">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'callback'    => 'oz_comment_item',
				'avatar_size' => 44,
			) );
			?>
		</ol>

		<?php
		the_comments_pagination( array(
			'class'     => 'mt-8 flex flex-wrap justify-center gap-2',
			'prev_text' => '←',
			'next_text' => '→',
		) );
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="mt-6 text-sm text-zinc-500 dark:text-zinc-400"><?php esc_html_e( 'Comments are closed.', 'oz-personal' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'class_form'           => 'mt-10 max-w-2xl space-y-5',
		'title_reply_before'   => '<h3 class="mt-14 text-lg font-semibold text-zinc-800 dark:text-zinc-100">',
		'title_reply_after'    => '</h3>',
		'comment_notes_before' => '<p class="mb-2 text-sm text-zinc-500 dark:text-zinc-400">' . esc_html__( 'Your email address will not be published.', 'oz-personal' ) . '</p>',
		'comment_field'        => '<div><label class="' . esc_attr( $oz_label ) . '" for="comment">' . esc_html__( 'Comment', 'oz-personal' ) . ' <span aria-hidden="true">*</span></label><textarea id="comment" name="comment" rows="5" required class="' . esc_attr( $oz_field ) . '"></textarea></div>',
		'fields'               => array(
			'author'  => '<div><label class="' . esc_attr( $oz_label ) . '" for="author">' . esc_html__( 'Name', 'oz-personal' ) . $oz_star . '</label><input id="author" name="author" type="text" value="' . esc_attr( $oz_commenter['comment_author'] ) . '" ' . ( $oz_req ? 'required' : '' ) . ' class="' . esc_attr( $oz_field ) . '" /></div>',
			'email'   => '<div><label class="' . esc_attr( $oz_label ) . '" for="email">' . esc_html__( 'Email', 'oz-personal' ) . $oz_star . '</label><input id="email" name="email" type="email" value="' . esc_attr( $oz_commenter['comment_author_email'] ) . '" ' . ( $oz_req ? 'required' : '' ) . ' class="' . esc_attr( $oz_field ) . '" /></div>',
			'url'     => '<div><label class="' . esc_attr( $oz_label ) . '" for="url">' . esc_html__( 'Website', 'oz-personal' ) . '</label><input id="url" name="url" type="url" value="' . esc_attr( $oz_commenter['comment_author_url'] ) . '" class="' . esc_attr( $oz_field ) . '" /></div>',
			'cookies' => '<p class="flex items-start gap-2 text-sm text-zinc-600 dark:text-zinc-400"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes" class="mt-1" /> <label for="wp-comment-cookies-consent">' . esc_html__( 'Save my name and email in this browser for the next time I comment.', 'oz-personal' ) . '</label></p>',
		),
		'class_submit'         => 'inline-flex items-center justify-center rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-strong',
		'submit_button'        => '<button type="submit" id="%2$s" class="%3$s">%4$s</button>',
	) );
	?>
</section>
