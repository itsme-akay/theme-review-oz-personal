<?php
/**
 * Projects archive.
 *
 * @package OZ_Personal
 */

get_header();
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>
		<header class="max-w-2xl">
			<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php esc_html_e( 'Things I’ve made, broken, and shipped.', 'oz-personal' ); ?></h1>
			<p class="mt-6 text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'A selection of products and side projects. Some are still alive, some are fondly retired, and all of them taught me something worth keeping.', 'oz-personal' ); ?></p>
		</header>

		<?php if ( have_posts() ) : ?>
			<ul role="list" class="mt-16 grid grid-cols-1 gap-x-12 gap-y-16 sm:grid-cols-2 lg:grid-cols-3">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/cards/project' ); endwhile; ?>
			</ul>
			<?php oz_posts_pagination(); ?>
		<?php else : ?>
			<p class="mt-12 text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'No projects yet.', 'oz-personal' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
