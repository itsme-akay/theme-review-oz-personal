<?php
/**
 * Search results.
 *
 * @package OZ_Personal
 */

get_header();
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>
		<header class="max-w-2xl">
			<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100">
				<?php printf( esc_html__( 'Search: %s', 'oz-personal' ), '<span class="text-accent">' . esc_html( get_search_query() ) . '</span>' ); ?>
			</h1>
			<div class="mt-6 max-w-md"><?php get_search_form(); ?></div>
		</header>

		<div class="mt-12">
			<?php if ( have_posts() ) : ?>
				<ul class="divide-y divide-zinc-100 dark:divide-zinc-800">
					<?php while ( have_posts() ) : the_post(); ?>
						<li class="py-6">
							<a href="<?php the_permalink(); ?>" class="group block">
								<h2 class="text-lg font-semibold text-zinc-800 transition group-hover:text-accent dark:text-zinc-100"><?php the_title(); ?></h2>
								<p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
							</a>
						</li>
					<?php endwhile; ?>
				</ul>
				<?php oz_posts_pagination(); ?>
			<?php else : ?>
				<p class="text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'No results. Try different keywords.', 'oz-personal' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
