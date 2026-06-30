<?php
/**
 * Template Name: About
 *
 * Bio grid + timeline (from the Timeline CPT).
 *
 * @package OZ_Personal
 */

get_header();
the_post();
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-10"><?php oz_breadcrumbs(); ?></nav>
		<div class="grid grid-cols-1 gap-y-16 lg:grid-cols-2 lg:grid-rows-[auto_1fr] lg:gap-y-12">
			<div class="lg:pl-20">
				<div class="max-w-xs px-2.5 lg:max-w-none">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large', array( 'class' => 'aspect-square w-full rotate-3 rounded-2xl object-cover' ) ); ?>
					<?php else : ?>
						<div class="ph aspect-square w-full rotate-3 rounded-2xl text-lg"><?php esc_html_e( 'Portrait', 'oz-personal' ); ?></div>
					<?php endif; ?>
				</div>
			</div>

			<div class="lg:order-first lg:row-span-2">
				<?php the_title( '<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100">', '</h1>' ); ?>
				<div class="prose-body mt-6 space-y-7 text-base text-zinc-600 dark:text-zinc-400">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
$oz_ms = new WP_Query( array( 'post_type' => 'oz_milestone', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
if ( $oz_ms->have_posts() ) :
	?>
	<section class="mt-24 sm:mt-32">
		<div class="mx-auto max-w-container px-4 sm:px-8">
			<div class="mx-auto max-w-2xl lg:text-center">
				<h2 class="font-display text-3xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100"><?php esc_html_e( 'A short history', 'oz-personal' ); ?></h2>
				<p class="mt-4 text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'The path that got me here, roughly in order.', 'oz-personal' ); ?></p>
			</div>
			<ol class="mx-auto mt-12 max-w-2xl border-l border-zinc-200 dark:border-zinc-700/60">
				<?php while ( $oz_ms->have_posts() ) : $oz_ms->the_post(); ?>
					<li class="relative pl-8 pb-10 last:pb-0">
						<span class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-accent ring-4 ring-white dark:ring-zinc-900"></span>
						<time class="text-sm font-semibold text-accent"><?php echo esc_html( oz_meta( 'oz_year' ) ); ?></time>
						<h3 class="mt-1 text-base font-semibold text-zinc-800 dark:text-zinc-100"><?php the_title(); ?></h3>
						<p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?></p>
					</li>
				<?php endwhile; wp_reset_postdata(); ?>
			</ol>
		</div>
	</section>
<?php endif; ?>
<?php
get_footer();
