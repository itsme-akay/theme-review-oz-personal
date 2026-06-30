<?php
/**
 * Single project — cover, body + meta sidebar, results, gallery, CTA.
 *
 * @package OZ_Personal
 */

get_header();
the_post();
$oz_eyebrow  = oz_meta( 'oz_eyebrow' );
$oz_role     = oz_meta( 'oz_role' );
$oz_timeline = oz_meta( 'oz_timeline' );
$oz_stack    = oz_lines( oz_meta( 'oz_stack' ) );
$oz_link     = oz_meta( 'oz_link' );
$oz_link_url = oz_meta( 'oz_link_url' );
$oz_results  = oz_pairs( oz_meta( 'oz_results' ) );
$oz_contact  = oz_page_url( 'page-contact.php' );
?>
<section class="mt-16 lg:mt-28">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>"><?php oz_breadcrumbs(); ?></nav>

		<div class="mt-8 max-w-3xl">
			<?php if ( $oz_eyebrow ) : ?><p class="text-sm font-semibold uppercase tracking-widest text-accent"><?php echo esc_html( $oz_eyebrow ); ?></p><?php endif; ?>
			<h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="mt-5 text-lg text-zinc-600 dark:text-zinc-400"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</div>

		<div class="mt-10 grid grid-cols-1 gap-12 lg:grid-cols-3">
			<div class="prose-body lg:col-span-2 text-base text-zinc-600 dark:text-zinc-400">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'oz-card', array( 'class' => 'mb-8 aspect-[16/9] w-full rounded-token-lg object-cover' ) ); ?>
				<?php else : ?>
					<div class="ph mb-8 aspect-[16/9] w-full rounded-token-lg text-lg"><?php esc_html_e( 'Cover', 'oz-personal' ); ?></div>
				<?php endif; ?>
				<?php the_content(); ?>
			</div>

			<aside class="lg:col-span-1">
				<div class="rounded-2xl border border-zinc-100 p-6 dark:border-zinc-700/40">
					<dl class="space-y-5 text-sm">
						<?php if ( $oz_role ) : ?>
							<div><dt class="font-medium text-zinc-400 dark:text-zinc-500"><?php esc_html_e( 'Role', 'oz-personal' ); ?></dt><dd class="mt-1 text-zinc-800 dark:text-zinc-200"><?php echo esc_html( $oz_role ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $oz_timeline ) : ?>
							<div><dt class="font-medium text-zinc-400 dark:text-zinc-500"><?php esc_html_e( 'Timeline', 'oz-personal' ); ?></dt><dd class="mt-1 text-zinc-800 dark:text-zinc-200"><?php echo esc_html( $oz_timeline ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $oz_stack ) : ?>
							<div><dt class="font-medium text-zinc-400 dark:text-zinc-500"><?php esc_html_e( 'Stack', 'oz-personal' ); ?></dt>
								<dd class="mt-1 flex flex-wrap gap-2">
									<?php foreach ( $oz_stack as $s ) : ?>
										<span class="inline-flex rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300"><?php echo esc_html( $s ); ?></span>
									<?php endforeach; ?>
								</dd>
							</div>
						<?php endif; ?>
					</dl>
					<?php if ( $oz_link_url ) : ?>
						<a href="<?php echo esc_url( $oz_link_url ); ?>" target="_blank" rel="noopener" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-strong">
							<?php echo esc_html( $oz_link ? sprintf( __( 'Visit %s', 'oz-personal' ), $oz_link ) : __( 'Visit site', 'oz-personal' ) ); ?>
							<svg aria-hidden="true" class="h-4 w-4 fill-current" viewBox="0 0 24 24"><path d="M14 3h7v7h-2V6.4l-9.3 9.3-1.4-1.4L17.6 5H14V3Zm-9 2h6v2H6v11h11v-6h2v8H4V5Z"/></svg>
						</a>
					<?php endif; ?>
				</div>
			</aside>
		</div>

		<?php if ( $oz_results ) : ?>
			<div class="mt-14 grid grid-cols-2 gap-6 border-y border-zinc-100 py-8 sm:grid-cols-4 dark:border-zinc-700/40">
				<?php foreach ( $oz_results as $r ) : ?>
					<div><div class="text-3xl font-bold text-zinc-900 dark:text-zinc-50"><?php echo esc_html( $r[0] ); ?></div><div class="mt-1 text-sm text-zinc-500 dark:text-zinc-400"><?php echo esc_html( $r[1] ); ?></div></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="mt-16 flex flex-col items-start justify-between gap-4 rounded-2xl bg-accent/5 px-8 py-10 ring-1 ring-accent/15 sm:flex-row sm:items-center dark:bg-accent/10 dark:ring-accent/20">
			<div>
				<h2 class="font-display text-xl font-bold text-zinc-900 dark:text-white"><?php esc_html_e( 'Have a project like this?', 'oz-personal' ); ?></h2>
				<p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300"><?php esc_html_e( 'Let’s talk about what you’re building.', 'oz-personal' ); ?></p>
			</div>
			<a href="<?php echo esc_url( $oz_contact ); ?>" class="inline-flex flex-none items-center rounded-full bg-accent px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-strong"><?php esc_html_e( 'Start a conversation', 'oz-personal' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
