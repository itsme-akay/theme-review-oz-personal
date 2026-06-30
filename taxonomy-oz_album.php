<?php
/**
 * Album page (/gallery/<album>/) — masonry grid of photos linking to details.
 *
 * @package OZ_Personal
 */

get_header();
$oz_term = get_queried_object();
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>
		<header class="max-w-2xl">
			<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php echo esc_html( single_term_title( '', false ) ); ?></h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<?php
			// Masonry via PHP column buckets (round-robin) so we get a reliable
			// 1 / 2 / 3 responsive layout that keeps each photo's natural ratio —
			// CSS multicol balances by source order and can collapse columns.
			$oz_cols = array( array(), array(), array() );
			foreach ( $GLOBALS['wp_query']->posts as $oz_idx => $oz_p ) {
				$oz_cols[ $oz_idx % 3 ][] = $oz_p;
			}
			?>
			<div class="mt-12 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
				<?php foreach ( $oz_cols as $oz_col ) : ?>
					<?php if ( empty( $oz_col ) ) { continue; } ?>
					<div class="flex flex-col gap-4">
						<?php foreach ( $oz_col as $oz_p ) : ?>
							<a href="<?php echo esc_url( get_permalink( $oz_p->ID ) ); ?>" class="group block overflow-hidden rounded-xl ring-1 ring-zinc-900/5 transition hover:shadow-lg hover:ring-zinc-900/10 dark:ring-white/10">
								<?php if ( has_post_thumbnail( $oz_p->ID ) ) : ?>
									<?php echo get_the_post_thumbnail( $oz_p->ID, 'large', array( 'class' => 'w-full h-auto transition duration-300 group-hover:scale-[1.03]', 'loading' => 'lazy', 'alt' => esc_attr( get_the_title( $oz_p->ID ) ) ) ); ?>
								<?php else : ?>
									<div class="ph aspect-[4/3] w-full text-sm"><?php echo esc_html( get_the_title( $oz_p->ID ) ); ?></div>
								<?php endif; ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>
			<?php oz_posts_pagination(); ?>
		<?php else : ?>
			<p class="mt-12 text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'No photos in this album yet.', 'oz-personal' ); ?></p>
		<?php endif; ?>

		<?php if ( $oz_term && ! empty( $oz_term->description ) ) : ?>
			<div class="prose-body mt-12 max-w-2xl text-base text-zinc-600 dark:text-zinc-400">
				<p><?php echo esc_html( $oz_term->description ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
