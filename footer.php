<?php
/**
 * Footer — nav, socials, copyright.
 *
 * @package OZ_Personal
 */

$oz = oz_profile();
?>
	</main><!-- #main -->

	<footer class="mt-24 sm:mt-32">
		<div class="mx-auto max-w-container px-4 sm:px-8">
			<div class="border-t border-zinc-100 pt-10 pb-16 dark:border-zinc-700/40">
				<div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
					<nav class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm font-medium text-zinc-800 dark:text-zinc-200" aria-label="<?php esc_attr_e( 'Footer', 'oz-personal' ); ?>">
						<?php foreach ( oz_nav_items() as $item ) : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>" class="transition hover:text-accent"><?php echo esc_html( $item['label'] ); ?></a>
						<?php endforeach; ?>
					</nav>
					<?php oz_social_links( array( 'wrapper_class' => 'flex gap-5', 'link_class' => 'group' ) ); ?>
				</div>
				<p class="mt-6 text-center text-sm text-zinc-400 sm:text-left dark:text-zinc-500">
					© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $oz['copyright'] ? $oz['copyright'] : $oz['name'] ); ?>. <?php esc_html_e( 'All rights reserved.', 'oz-personal' ); ?>
				</p>
				<?php if ( is_front_page() ) : ?>
					<p class="mt-1 text-center text-sm text-zinc-400 sm:text-left dark:text-zinc-500">
						<?php
						printf(
							/* translators: %s: linked theme author name */
							esc_html__( 'Theme by %s', 'oz-personal' ),
							'<a class="font-medium transition hover:text-accent" href="' . esc_url( 'https://ozwebexpert.com/' ) . '" rel="author">ozwebexpert</a>'
						);
						?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
