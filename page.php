<?php
/**
 * Standard page.
 *
 * @package OZ_Personal
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="mt-16 sm:mt-32">
		<article <?php post_class( 'mx-auto max-w-container px-4 sm:px-8' ); ?>>
			<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>
			<header class="max-w-2xl">
				<?php the_title( '<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100">', '</h1>' ); ?>
			</header>
			<div class="prose-body mt-10 max-w-content text-base text-zinc-600 dark:text-zinc-400">
				<?php the_content(); ?>
				<?php wp_link_pages( array( 'before' => '<div class="mt-6 flex gap-2">' . esc_html__( 'Pages:', 'oz-personal' ), 'after' => '</div>' ) ); ?>
			</div>
			<?php
			if ( comments_open() || get_comments_number() ) {
				echo '<div class="mt-16 max-w-content">';
				comments_template();
				echo '</div>';
			}
			?>
		</article>
	</section>
	<?php
endwhile;

get_footer();
