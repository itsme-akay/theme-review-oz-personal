<?php
/**
 * Service card (cards variant).
 *
 * @package OZ_Personal
 */

?>
<li class="group relative flex flex-col items-start rounded-2xl border border-zinc-100 p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-zinc-700/40">
	<h2 class="text-base font-semibold text-zinc-800 dark:text-zinc-100">
		<a href="<?php the_permalink(); ?>" class="transition group-hover:text-accent"><span class="absolute inset-0 rounded-2xl"></span><?php the_title(); ?></a>
	</h2>
	<p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
	<span class="mt-6 inline-flex items-center text-sm font-medium text-accent" aria-hidden="true">
		<?php esc_html_e( 'Learn more', 'oz-personal' ); ?>
		<svg aria-hidden="true" class="ml-1 h-4 w-4 stroke-current transition group-hover:translate-x-0.5" viewBox="0 0 16 16" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="M6.75 5.75 9.25 8l-2.5 2.25"/></svg>
	</span>
</li>
