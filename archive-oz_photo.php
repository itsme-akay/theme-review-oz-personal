<?php
/**
 * Gallery index (/gallery/) — a grid of album cards.
 *
 * @package OZ_Personal
 */

get_header();
$oz_title  = get_theme_mod( 'oz_gallery_title', __( 'Photo gallery', 'oz-personal' ) );
$oz_intro  = get_theme_mod( 'oz_gallery_intro', '' );
$oz_albums = oz_gallery_albums();
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>
		<header class="max-w-2xl">
			<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php echo esc_html( $oz_title ); ?></h1>
			<?php if ( $oz_intro ) : ?>
				<p class="mt-6 text-base text-zinc-600 dark:text-zinc-400"><?php echo esc_html( $oz_intro ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( $oz_albums ) : ?>
			<ul role="list" class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				foreach ( $oz_albums as $oz_album ) :
					$oz_cover = oz_album_cover_id( $oz_album->term_id );
					?>
					<li class="group transition duration-300 hover:-translate-y-1">
						<a href="<?php echo esc_url( get_term_link( $oz_album ) ); ?>" class="block overflow-hidden rounded-2xl ring-1 ring-zinc-900/5 transition group-hover:shadow-lg group-hover:ring-zinc-900/10 dark:ring-white/10">
							<?php if ( $oz_cover ) : ?>
								<?php echo wp_get_attachment_image( $oz_cover, 'oz-card', false, array( 'class' => 'aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-[1.03]', 'loading' => 'lazy', 'alt' => esc_attr( $oz_album->name ) ) ); ?>
							<?php else : ?>
								<div class="ph aspect-[4/3] w-full text-base transition duration-300 group-hover:scale-[1.03]"><?php echo esc_html( $oz_album->name ); ?></div>
							<?php endif; ?>
						</a>
						<h2 class="mt-4 text-base font-semibold text-zinc-800 transition group-hover:text-accent dark:text-zinc-100">
							<a href="<?php echo esc_url( get_term_link( $oz_album ) ); ?>"><?php echo esc_html( $oz_album->name ); ?></a>
						</h2>
						<?php if ( $oz_album->description ) : ?>
							<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400"><?php echo esc_html( $oz_album->description ); ?></p>
						<?php else : ?>
							<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
								<?php
								/* translators: %d: number of photos */
								printf( esc_html( _n( '%d photo', '%d photos', (int) $oz_album->count, 'oz-personal' ) ), (int) $oz_album->count );
								?>
							</p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="mt-12 text-base text-zinc-600 dark:text-zinc-400"><?php esc_html_e( 'No albums yet.', 'oz-personal' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
