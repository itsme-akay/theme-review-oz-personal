<?php
/**
 * Single service — what's included, process, sticky price card.
 *
 * @package OZ_Personal
 */

get_header();
the_post();
$oz_eyebrow  = oz_meta( 'oz_eyebrow' );
$oz_price    = oz_meta( 'oz_price' );
$oz_period   = oz_meta( 'oz_period' );
$oz_cta      = oz_meta( 'oz_cta', __( 'Get started', 'oz-personal' ) );
$oz_features = oz_lines( oz_meta( 'oz_features' ) );
$oz_steps    = oz_pairs( oz_meta( 'oz_steps' ) );
$oz_contact  = oz_page_url( 'page-contact.php' );
$oz_services = get_post_type_archive_link( 'oz_service' );
?>
<section class="mt-16 lg:mt-28">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>"><?php oz_breadcrumbs(); ?></nav>

		<div class="mt-8 max-w-3xl">
			<?php if ( $oz_eyebrow ) : ?><p class="text-sm font-semibold uppercase tracking-widest text-accent"><?php echo esc_html( $oz_eyebrow ); ?></p><?php endif; ?>
			<h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="mt-5 text-lg text-zinc-600 dark:text-zinc-400"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</div>

		<div class="mt-12 grid grid-cols-1 gap-12 lg:grid-cols-3">
			<div class="lg:col-span-2">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="prose-body text-base text-zinc-600 dark:text-zinc-400"><?php the_content(); ?></div>
				<?php endif; ?>

				<?php if ( $oz_features ) : ?>
					<h2 class="mt-12 text-base font-semibold text-zinc-800 dark:text-zinc-100"><?php esc_html_e( 'What’s included', 'oz-personal' ); ?></h2>
					<ul class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
						<?php foreach ( $oz_features as $f ) : ?>
							<li class="flex items-start gap-2 text-sm text-zinc-600 dark:text-zinc-400"><svg aria-hidden="true" class="mt-0.5 h-4 w-4 flex-none stroke-accent" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4.5 4.5L19 7"/></svg><span><?php echo esc_html( $f ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( $oz_steps ) : ?>
					<h2 class="mt-12 text-base font-semibold text-zinc-800 dark:text-zinc-100"><?php esc_html_e( 'How it works', 'oz-personal' ); ?></h2>
					<ol class="mt-6 space-y-8 border-l border-zinc-200 dark:border-zinc-700/60">
						<?php foreach ( $oz_steps as $i => $step ) : ?>
							<li class="relative pl-8">
								<span class="absolute -left-3 top-0 flex h-6 w-6 items-center justify-center rounded-full bg-accent text-xs font-semibold text-white ring-4 ring-white dark:ring-zinc-900"><?php echo esc_html( $i + 1 ); ?></span>
								<h3 class="text-sm font-semibold text-zinc-800 dark:text-zinc-100"><?php echo esc_html( $step[0] ); ?></h3>
								<?php if ( $step[1] ) : ?><p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( $step[1] ); ?></p><?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>
			</div>

			<aside class="lg:col-span-1">
				<div class="rounded-2xl border border-zinc-100 p-6 ring-2 ring-accent dark:border-zinc-700/40 lg:sticky lg:top-8">
					<?php if ( $oz_price ) : ?>
						<p class="flex items-baseline gap-2">
							<span class="text-4xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50"><?php echo esc_html( $oz_price ); ?></span>
							<span class="text-sm text-zinc-500 dark:text-zinc-400"><?php echo esc_html( $oz_period ); ?></span>
						</p>
					<?php endif; ?>
					<?php if ( has_excerpt() ) : ?><p class="mt-3 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
					<a href="<?php echo esc_url( $oz_contact ); ?>" class="mt-6 inline-flex w-full items-center justify-center rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-strong"><?php echo esc_html( $oz_cta ); ?></a>
					<a href="<?php echo esc_url( $oz_contact ); ?>" class="mt-3 inline-flex w-full items-center justify-center rounded-md border border-zinc-200 px-4 py-2.5 text-sm font-semibold text-zinc-700 transition hover:border-accent hover:text-accent dark:border-zinc-700 dark:text-zinc-200"><?php esc_html_e( 'Ask a question', 'oz-personal' ); ?></a>
					<?php if ( $oz_services ) : ?>
						<p class="mt-4 text-center text-xs text-zinc-400 dark:text-zinc-500"><?php esc_html_e( 'Not sure this is the right fit?', 'oz-personal' ); ?> <a href="<?php echo esc_url( $oz_services ); ?>" class="underline hover:text-accent"><?php esc_html_e( 'Compare services', 'oz-personal' ); ?></a></p>
					<?php endif; ?>
				</div>
			</aside>
		</div>
	</div>
</section>
<?php
get_footer();
