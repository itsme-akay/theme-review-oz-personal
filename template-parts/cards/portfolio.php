<?php
/**
 * Portfolio card (archive grid).
 *
 * @package OZ_Personal
 */

$oz_terms = get_the_terms( get_the_ID(), 'oz_pf_cat' );
$oz_cat   = ( $oz_terms && ! is_wp_error( $oz_terms ) ) ? $oz_terms[0]->name : '';
$oz_tags  = get_the_terms( get_the_ID(), 'oz_pf_tag' );
?>
<li class="group transition duration-300 hover:-translate-y-1">
	<a href="<?php the_permalink(); ?>" class="block overflow-hidden rounded-2xl ring-1 ring-zinc-900/5 transition group-hover:shadow-lg group-hover:ring-zinc-900/10 dark:ring-white/10">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'oz-card', array( 'class' => 'aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-[1.03]', 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<div class="ph aspect-[4/3] w-full text-sm transition duration-300 group-hover:scale-[1.03]"><?php the_title(); ?></div>
		<?php endif; ?>
	</a>
	<div class="mt-4 flex items-start justify-between gap-4">
		<div>
			<h2 class="text-base font-semibold text-zinc-800 transition group-hover:text-accent dark:text-zinc-100">
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h2>
			<?php if ( $oz_cat ) : ?>
				<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400"><?php echo esc_html( $oz_cat ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
	<?php if ( $oz_tags && ! is_wp_error( $oz_tags ) ) : ?>
		<div class="mt-3 flex flex-wrap gap-2">
			<?php foreach ( $oz_tags as $t ) : ?>
				<span class="inline-flex rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300"><?php echo esc_html( $t->name ); ?></span>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</li>
