<?php
/**
 * Project card (archive grid).
 *
 * @package OZ_Personal
 */

$oz_link = oz_meta( 'oz_link' );
?>
<li class="group relative flex flex-col items-start rounded-2xl border border-zinc-100 p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-zinc-700/40">
	<h2 class="text-base font-semibold text-zinc-800 dark:text-zinc-100">
		<a href="<?php the_permalink(); ?>" class="transition group-hover:text-accent"><span class="absolute inset-0 rounded-2xl"></span><?php the_title(); ?></a>
	</h2>
	<p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
	<?php if ( $oz_link ) : ?>
		<p class="mt-6 flex items-center text-sm font-medium text-zinc-400 transition group-hover:text-accent dark:text-zinc-500">
			<svg aria-hidden="true" class="h-5 w-5 flex-none fill-current" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M15.7 7.3a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l.7-.7a1 1 0 0 0-1.4-1.4l-.7.7a2.5 2.5 0 0 1-3.6-3.6l3-3a2.5 2.5 0 0 1 3.6 0 1 1 0 0 0 1.4-1.4Zm-7.4 9.4a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-.7.7a1 1 0 0 0 1.4 1.4l.7-.7a2.5 2.5 0 0 1 3.6 3.6l-3 3a2.5 2.5 0 0 1-3.6 0 1 1 0 0 0-1.4 1.4Z" clip-rule="evenodd"/></svg>
			<span class="ml-2"><?php echo esc_html( $oz_link ); ?></span>
		</p>
	<?php endif; ?>
</li>
