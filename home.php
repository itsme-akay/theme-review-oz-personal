<?php
/**
 * Blog index (Articles) — 3/2/1 responsive card grid.
 *
 * @package OZ_Personal
 */

get_header();
$oz_page_id = (int) get_option( 'page_for_posts' );
$oz_title   = $oz_page_id ? get_the_title( $oz_page_id ) : __( 'Writing on design, code, and craft.', 'oz-personal' );
$oz_intro   = $oz_page_id ? get_post_field( 'post_content', $oz_page_id ) : '';
if ( ! $oz_intro ) {
	$oz_intro = __( 'All of my long-form thinking in one place — essays on building software with intention, notes from the studio, and the occasional rabbit hole.', 'oz-personal' );
}
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>
		<header class="max-w-2xl">
			<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php echo esc_html( $oz_title ); ?></h1>
			<p class="mt-6 text-base text-zinc-600 dark:text-zinc-400"><?php echo esc_html( wp_strip_all_tags( $oz_intro ) ); ?></p>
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
				<p class="text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'No articles yet.', 'oz-personal' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
