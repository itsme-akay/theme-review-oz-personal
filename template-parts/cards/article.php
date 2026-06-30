<?php
/**
 * Article card.
 *  - cover (archive grid): full-bleed image on top when there's a featured image
 *    (no placeholder when there isn't).
 *  - compact (home feed): image on the left on desktop when there's a featured
 *    image; text-only otherwise.
 *
 * @package OZ_Personal
 */

$oz_cover = ! empty( $args['cover'] );
$oz_cat   = oz_primary_category();
$oz_has   = has_post_thumbnail();

$oz_cls = array( 'oz-card', 'group', 'relative', 'flex', 'rounded-2xl', 'border', 'border-zinc-100', 'transition', 'duration-300', 'hover:-translate-y-1', 'hover:shadow-lg', 'dark:border-zinc-700/40' );
if ( $oz_cover ) {
	$oz_cls[] = 'flex-col';
	$oz_cls[] = $oz_has ? 'overflow-hidden' : 'p-6';
} else {
	$oz_cls[] = $oz_has ? 'flex-col sm:flex-row sm:items-stretch sm:gap-5' : 'flex-col';
	$oz_cls[] = 'p-5';
}

if ( $oz_cover ) {
	$oz_body = $oz_has ? 'flex flex-1 flex-col p-6' : 'flex flex-col';
} else {
	$oz_body = 'flex min-w-0 flex-1 flex-col';
}
?>
<article <?php post_class( $oz_cls ); ?>>
	<?php if ( $oz_has && $oz_cover ) : ?>
		<?php the_post_thumbnail( 'oz-card', array( 'class' => 'aspect-[16/9] w-full object-cover', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
	<?php elseif ( $oz_has ) : ?>
		<a href="<?php the_permalink(); ?>" class="mb-4 block aspect-[16/9] overflow-hidden rounded-xl sm:mb-0 sm:aspect-auto sm:w-44 sm:flex-none lg:w-52" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'oz-card', array( 'class' => 'h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="<?php echo esc_attr( $oz_body ); ?>">
		<div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
			<?php if ( $oz_cat ) : ?>
				<span class="inline-flex rounded-full bg-accent/10 px-2.5 py-0.5 font-medium text-accent-strong"><?php echo esc_html( $oz_cat['name'] ); ?></span>
			<?php endif; ?>
			<span class="flex items-center gap-2 text-zinc-400 dark:text-zinc-500">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span aria-hidden="true">·</span>
				<span><?php echo esc_html( oz_read_time_label() ); ?></span>
			</span>
		</div>
		<h2 class="mt-3 <?php echo $oz_cover ? 'text-lg' : 'text-base'; ?> font-semibold tracking-tight text-zinc-800 transition group-hover:text-accent dark:text-zinc-100">
			<a href="<?php the_permalink(); ?>"><span class="absolute inset-0"></span><?php the_title(); ?></a>
		</h2>
		<p class="clamp-3 mt-2 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
		<span class="mt-4 inline-flex items-center text-sm font-medium text-accent" aria-hidden="true">
			<?php esc_html_e( 'Read article', 'oz-personal' ); ?>
			<svg aria-hidden="true" class="ml-1 h-4 w-4 stroke-current transition group-hover:translate-x-0.5" viewBox="0 0 16 16" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="M6.75 5.75 9.25 8l-2.5 2.25"/></svg>
		</span>
	</div>
</article>
