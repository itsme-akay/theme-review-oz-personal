<?php
/**
 * 404.
 *
 * @package OZ_Personal
 */

get_header();
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 text-center sm:px-8">
		<p class="text-sm font-semibold uppercase tracking-widest text-accent">404</p>
		<h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php esc_html_e( 'Page not found', 'oz-personal' ); ?></h1>
		<p class="mx-auto mt-6 max-w-md text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'The page you’re looking for doesn’t exist or has moved.', 'oz-personal' ); ?></p>
		<div class="mx-auto mt-8 max-w-md"><?php get_search_form(); ?></div>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mt-8 inline-flex items-center rounded-full bg-accent px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-strong"><?php esc_html_e( 'Back home', 'oz-personal' ); ?></a>
	</div>
</section>
<?php
get_footer();
