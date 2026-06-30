<?php
/**
 * Testimonial card.
 *
 * @package OZ_Personal
 */

// "Name — Title" is stored in oz_role; fall back to the post title for the name.
$oz_meta_role = oz_meta( 'oz_role' );
?>
<figure class="flex flex-col rounded-2xl border border-zinc-100 p-8 transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-zinc-700/40">
	<svg aria-hidden="true" class="h-8 w-8 flex-none fill-accent/20" viewBox="0 0 24 24"><path d="M9.6 6C6.5 7.6 4.8 10.4 4.8 14c0 2.6 1.5 4 3.4 4 1.7 0 3-1.3 3-3 0-1.6-1.1-2.9-2.7-2.9-.3 0-.7 0-.9.1.3-1.7 1.8-3.4 3.6-4.3L9.6 6Zm8.4 0c-3.1 1.6-4.8 4.4-4.8 8 0 2.6 1.5 4 3.4 4 1.7 0 3-1.3 3-3 0-1.6-1.1-2.9-2.7-2.9-.3 0-.7 0-.9.1.3-1.7 1.8-3.4 3.6-4.3L18 6Z"/></svg>
	<blockquote class="mt-6 flex-auto text-base text-zinc-700 dark:text-zinc-300"><?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?></blockquote>
	<figcaption class="mt-6 flex items-center gap-4 border-t border-zinc-100 pt-6 dark:border-zinc-700/40">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'thumbnail', array( 'class' => 'h-11 w-11 flex-none rounded-full object-cover', 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<div class="ph h-11 w-11 flex-none rounded-full text-sm">”</div>
		<?php endif; ?>
		<div>
			<div class="text-sm font-semibold text-zinc-800 dark:text-zinc-100"><?php the_title(); ?></div>
			<?php if ( $oz_meta_role ) : ?>
				<div class="text-sm text-zinc-500 dark:text-zinc-400"><?php echo esc_html( $oz_meta_role ); ?></div>
			<?php endif; ?>
		</div>
	</figcaption>
</figure>
