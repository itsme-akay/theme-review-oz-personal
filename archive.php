<?php
/**
 * Generic archive (categories, tags, dates, authors).
 *
 * @package OZ_Personal
 */

get_header();
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>
		<header class="max-w-2xl">
			<?php the_archive_title( '<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="mt-6 text-base text-zinc-600 dark:text-zinc-400">', '</div>' ); ?>
		</header>

		<div class="mt-12 sm:mt-16">
			<?php if ( have_posts() ) : ?>
				<div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/cards/article', null, array( 'cover' => true ) );
					endwhile;
					?>
				</div>
				<?php oz_posts_pagination(); ?>
			<?php else : ?>
				<p class="text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'Nothing here yet.', 'oz-personal' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
