<?php
/**
 * Services archive — cards or plans variant (Customizer) + FAQ accordion.
 *
 * @package OZ_Personal
 */

get_header();
$oz_layout = oz_services_layout();
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>
		<header class="max-w-2xl">
			<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php esc_html_e( 'Ways we can work together.', 'oz-personal' ); ?></h1>
			<p class="mt-6 text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'Whether you need a second opinion, a focused burst of design, or a steady long-term partner, there’s a way to start. Pick the shape that fits.', 'oz-personal' ); ?></p>
		</header>
	</div>
</section>

<section class="mt-16">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<?php if ( have_posts() ) : ?>
			<ul role="list" class="grid grid-cols-1 gap-8 <?php echo 'plans' === $oz_layout ? 'lg:grid-cols-3' : 'sm:grid-cols-2 lg:grid-cols-3'; ?>">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'plans' === $oz_layout ? 'template-parts/cards/service-plan' : 'template-parts/cards/service-card' );
				endwhile;
				?>
			</ul>
		<?php else : ?>
			<p class="text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'No services yet.', 'oz-personal' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
$oz_faq = new WP_Query( array( 'post_type' => 'oz_faq', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
if ( $oz_faq->have_posts() ) :
	?>
	<section class="mt-24 sm:mt-32">
		<div class="mx-auto max-w-container px-4 sm:px-8">
			<div class="mx-auto max-w-3xl">
				<h2 class="text-center font-display text-3xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100"><?php esc_html_e( 'Frequently asked questions', 'oz-personal' ); ?></h2>
				<div class="mt-10 divide-y divide-zinc-100 border-y border-zinc-100 dark:divide-zinc-700/40 dark:border-zinc-700/40">
					<?php while ( $oz_faq->have_posts() ) : $oz_faq->the_post(); ?>
						<details data-faq class="group py-5">
							<summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base font-semibold text-zinc-800 dark:text-zinc-100">
								<span><?php the_title(); ?></span>
								<svg aria-hidden="true" class="h-5 w-5 flex-none text-zinc-400 transition-transform duration-300 group-open:rotate-45" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
							</summary>
							<div class="prose-body mt-3 text-sm text-zinc-600 dark:text-zinc-400"><?php the_content(); ?></div>
						</details>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>
<?php
get_footer();
