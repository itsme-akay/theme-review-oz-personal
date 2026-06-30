<?php
/**
 * Service plan (plans / pricing variant).
 *
 * @package OZ_Personal
 */

$oz_price    = oz_meta( 'oz_price' );
$oz_period   = oz_meta( 'oz_period' );
$oz_cta      = oz_meta( 'oz_cta', __( 'Get started', 'oz-personal' ) );
$oz_featured = '1' === oz_meta( 'oz_featured' );
$oz_features = oz_lines( oz_meta( 'oz_features' ) );
$oz_contact  = oz_page_url( 'page-contact.php' );
?>
<li class="relative flex flex-col rounded-2xl border border-zinc-100 bg-white p-8 transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-zinc-700/40 dark:bg-zinc-900/40 <?php echo $oz_featured ? 'ring-2 ring-accent' : ''; ?>">
	<?php if ( $oz_featured ) : ?>
		<span class="absolute -top-3 left-8 inline-flex rounded-full bg-accent px-3 py-1 text-xs font-semibold text-white"><?php esc_html_e( 'Most popular', 'oz-personal' ); ?></span>
	<?php endif; ?>
	<h2 class="text-base font-semibold text-zinc-800 dark:text-zinc-100">
		<a href="<?php the_permalink(); ?>" class="transition hover:text-accent"><?php the_title(); ?></a>
	</h2>
	<p class="mt-2 flex items-baseline gap-2">
		<span class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50"><?php echo esc_html( $oz_price ); ?></span>
		<span class="text-sm text-zinc-500 dark:text-zinc-400"><?php echo esc_html( $oz_period ); ?></span>
	</p>
	<p class="mt-4 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
	<?php if ( $oz_features ) : ?>
		<ul class="mt-6 flex-1 space-y-3">
			<?php foreach ( $oz_features as $f ) : ?>
				<li class="flex items-start gap-2 text-sm text-zinc-600 dark:text-zinc-400">
					<svg aria-hidden="true" class="mt-0.5 h-4 w-4 flex-none stroke-accent" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4.5 4.5L19 7"/></svg>
					<span><?php echo esc_html( $f ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<a href="<?php echo esc_url( $oz_contact ); ?>" class="mt-8 inline-flex items-center justify-center rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-strong"><?php echo esc_html( $oz_cta ); ?></a>
	<a href="<?php the_permalink(); ?>" class="mt-3 inline-flex items-center justify-center gap-1 text-sm font-medium text-zinc-500 transition hover:text-accent">
		<?php esc_html_e( 'View details', 'oz-personal' ); ?>
		<svg aria-hidden="true" class="h-4 w-4 stroke-current" viewBox="0 0 16 16" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="M6.75 5.75 9.25 8l-2.5 2.25"/></svg>
	</a>
</li>
