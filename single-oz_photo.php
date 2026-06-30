<?php
/**
 * Single photo (/gallery/<album>/<photo>/) — image, description, prev/next, back.
 *
 * @package OZ_Personal
 */

get_header();
the_post();

$oz_album = null;
$oz_terms = get_the_terms( get_the_ID(), 'oz_album' );
if ( $oz_terms && ! is_wp_error( $oz_terms ) ) {
	$oz_album = array_shift( $oz_terms );
}
$oz_adj = oz_album_adjacent( get_the_ID() );

/**
 * Render an adjacent-photo thumbnail (image or placeholder).
 *
 * @param int $id Photo ID.
 */
$oz_thumb = function ( $id ) {
	if ( has_post_thumbnail( $id ) ) {
		echo get_the_post_thumbnail( $id, 'medium', array(
			'class'   => 'h-full w-full object-cover',
			'loading' => 'lazy',
			'alt'     => esc_attr( get_the_title( $id ) ),
		) );
	} else {
		echo '<span class="ph flex h-full w-full items-center justify-center p-1 text-center text-[10px] leading-tight">' . esc_html( get_the_title( $id ) ) . '</span>';
	}
};
?>
<section class="mt-16 lg:mt-24">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>

		<article <?php post_class( 'mx-auto max-w-4xl' ); ?>>
			<header class="text-center">
				<h1 class="font-display text-3xl font-bold tracking-tight text-zinc-800 sm:text-4xl dark:text-zinc-100"><?php the_title(); ?></h1>
			</header>

			<figure class="mt-8">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'full', array( 'class' => 'mx-auto h-auto w-full rounded-2xl object-contain ring-1 ring-zinc-900/5 dark:ring-white/10', 'decoding' => 'async', 'fetchpriority' => 'high', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
				<?php else : ?>
					<div class="ph aspect-[3/2] w-full rounded-2xl text-lg"><?php the_title(); ?></div>
				<?php endif; ?>
			</figure>

			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="prose-body mx-auto mt-8 max-w-2xl text-base text-zinc-600 dark:text-zinc-400"><?php the_content(); ?></div>
			<?php elseif ( has_excerpt() ) : ?>
				<div class="mx-auto mt-8 max-w-2xl text-base text-zinc-600 dark:text-zinc-400"><p><?php echo esc_html( get_the_excerpt() ); ?></p></div>
			<?php endif; ?>

			<?php if ( $oz_adj['prev'] || $oz_adj['next'] ) : ?>
				<nav class="mt-12 flex items-center justify-between gap-4" aria-label="<?php esc_attr_e( 'Photo navigation', 'oz-personal' ); ?>">
					<?php if ( $oz_adj['prev'] ) : $oz_pt = get_the_title( $oz_adj['prev'] ); ?>
						<a href="<?php echo esc_url( get_permalink( $oz_adj['prev'] ) ); ?>" class="group flex items-center gap-3" title="<?php echo esc_attr( $oz_pt ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Previous: %s', 'oz-personal' ), $oz_pt ) ); ?>">
							<span class="flex h-9 w-9 flex-none items-center justify-center rounded-full text-zinc-500 ring-1 ring-zinc-900/10 transition group-hover:text-accent group-hover:ring-accent dark:text-zinc-400 dark:ring-white/15">
								<svg aria-hidden="true" class="h-4 w-4 stroke-current" viewBox="0 0 16 16" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.5 4 5.5 8l4 4"/></svg>
							</span>
							<span class="block h-16 w-16 flex-none overflow-hidden rounded-lg ring-1 ring-zinc-900/5 transition group-hover:ring-accent dark:ring-white/10"><?php $oz_thumb( $oz_adj['prev'] ); ?></span>
						</a>
					<?php else : ?>
						<span></span>
					<?php endif; ?>

					<?php if ( $oz_adj['next'] ) : $oz_nt = get_the_title( $oz_adj['next'] ); ?>
						<a href="<?php echo esc_url( get_permalink( $oz_adj['next'] ) ); ?>" class="group flex items-center gap-3" title="<?php echo esc_attr( $oz_nt ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Next: %s', 'oz-personal' ), $oz_nt ) ); ?>">
							<span class="block h-16 w-16 flex-none overflow-hidden rounded-lg ring-1 ring-zinc-900/5 transition group-hover:ring-accent dark:ring-white/10"><?php $oz_thumb( $oz_adj['next'] ); ?></span>
							<span class="flex h-9 w-9 flex-none items-center justify-center rounded-full text-zinc-500 ring-1 ring-zinc-900/10 transition group-hover:text-accent group-hover:ring-accent dark:text-zinc-400 dark:ring-white/15">
								<svg aria-hidden="true" class="h-4 w-4 stroke-current" viewBox="0 0 16 16" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 4 10.5 8l-4 4"/></svg>
							</span>
						</a>
					<?php else : ?>
						<span></span>
					<?php endif; ?>
				</nav>
			<?php endif; ?>

			<?php if ( $oz_album ) : ?>
				<p class="mt-10 text-center">
					<a href="<?php echo esc_url( get_term_link( $oz_album ) ); ?>" class="inline-flex items-center gap-1.5 text-sm font-medium text-accent">
						<svg aria-hidden="true" class="h-4 w-4 stroke-current" viewBox="0 0 16 16" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="M9.25 5.75 6.75 8l2.5 2.25"/></svg>
						<?php
						/* translators: %s: album name */
						printf( esc_html__( 'Back to %s', 'oz-personal' ), esc_html( $oz_album->name ) );
						?>
					</a>
				</p>
			<?php endif; ?>
		</article>
	</div>
</section>
<?php
get_footer();
