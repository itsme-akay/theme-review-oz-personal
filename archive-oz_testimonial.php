<?php
/**
 * Testimonials archive.
 *
 * @package OZ_Personal
 */

get_header();
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>
		<header class="max-w-2xl">
			<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php esc_html_e( 'Kind words.', 'oz-personal' ); ?></h1>
			<p class="mt-6 text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'I’ve been lucky to work alongside thoughtful, generous people. Here’s some of what they’ve said about our time building things together.', 'oz-personal' ); ?></p>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="mt-16 grid grid-cols-1 gap-8 sm:mt-20 lg:grid-cols-2">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/cards/testimonial' ); endwhile; ?>
			</div>
			<?php oz_posts_pagination(); ?>
		<?php else : ?>
			<p class="mt-12 text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'No testimonials yet.', 'oz-personal' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
