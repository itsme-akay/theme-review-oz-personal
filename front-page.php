<?php
/**
 * Front page — composed of toggleable blocks (Customizer → OZ: Homepage sections).
 *
 * @package OZ_Personal
 */

get_header();
$oz = oz_profile();
?>

<?php if ( oz_block_on( 'hero' ) ) : ?>
	<section class="mt-9 sm:mt-16">
		<div class="mx-auto max-w-container px-4 sm:px-8">
			<div class="max-w-2xl">
				<p class="text-sm font-semibold uppercase tracking-widest text-accent"><?php echo esc_html( $oz['role'] ); ?></p>
				<h1 class="mt-4 font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php echo esc_html( $oz['tagline'] ); ?></h1>
				<?php if ( $oz['intro'] ) : ?>
					<p class="mt-6 text-base text-zinc-600 dark:text-zinc-400"><?php echo esc_html( $oz['intro'] ); ?></p>
				<?php endif; ?>
				<div class="mt-6"><?php oz_social_links(); ?></div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( oz_block_on( 'photoStrip' ) ) : ?>
	<section class="mt-16 sm:mt-20">
		<div data-parallax class="-my-4 flex justify-center overflow-hidden py-4 photo-strip">
			<?php
			$oz_strip_defaults = array( 'Studio', 'Talk', 'Desk', 'Trail', 'Team' );
			for ( $oz_i = 1; $oz_i <= 5; $oz_i++ ) :
				$oz_cap   = get_theme_mod( 'oz_strip_cap_' . $oz_i, $oz_strip_defaults[ $oz_i - 1 ] );
				$oz_photo = (int) get_theme_mod( 'oz_strip_photo_' . $oz_i, 0 );
				$oz_img   = (int) get_theme_mod( 'oz_strip_img_' . $oz_i, 0 );

				// A chosen gallery photo wins; fall back to its title for the alt text.
				if ( $oz_photo && 'oz_photo' === get_post_type( $oz_photo ) && has_post_thumbnail( $oz_photo ) ) {
					$oz_img = (int) get_post_thumbnail_id( $oz_photo );
					if ( '' === trim( (string) get_theme_mod( 'oz_strip_cap_' . $oz_i, '' ) ) ) {
						$oz_cap = get_the_title( $oz_photo );
					}
				}

				if ( $oz_img ) :
					?>
					<div class="aspect-[9/10] w-44 flex-none overflow-hidden rounded-token-lg sm:w-72 sm:rounded-2xl">
						<?php echo wp_get_attachment_image( $oz_img, 'oz-card', false, array( 'class' => 'h-full w-full object-cover', 'loading' => 'lazy', 'alt' => esc_attr( $oz_cap ) ) ); ?>
					</div>
				<?php else : ?>
					<div class="ph aspect-[9/10] w-44 flex-none rounded-token-lg sm:w-72 sm:rounded-2xl"><?php echo esc_html( $oz_cap ); ?></div>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
	</section>
<?php endif; ?>

<section class="mt-24 sm:mt-28">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<div class="mx-auto grid max-w-xl grid-cols-1 gap-y-20 lg:max-w-none lg:grid-cols-2 lg:gap-x-20">

			<?php if ( oz_block_on( 'articlesFeed' ) ) : ?>
				<div class="flex flex-col gap-8">
					<div class="flex flex-col gap-6">
						<?php
						$oz_feed = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 4, 'no_found_rows' => true ) );
						if ( $oz_feed->have_posts() ) :
							while ( $oz_feed->have_posts() ) :
								$oz_feed->the_post();
								get_template_part( 'template-parts/cards/article', null, array( 'cover' => false ) );
							endwhile;
							wp_reset_postdata();
						else :
							?>
							<p class="text-sm text-zinc-500 dark:text-zinc-400"><?php esc_html_e( 'No articles yet.', 'oz-personal' ); ?></p>
						<?php endif; ?>
					</div>
					<?php $oz_posts_page = get_permalink( (int) get_option( 'page_for_posts' ) ); ?>
					<?php if ( $oz_posts_page ) : ?>
						<a href="<?php echo esc_url( $oz_posts_page ); ?>" class="inline-flex items-center self-start rounded-full bg-zinc-100 px-4 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"><?php esc_html_e( 'Read all articles', 'oz-personal' ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<aside class="space-y-10 lg:pl-16 xl:pl-24">
				<?php if ( oz_block_on( 'newsletter' ) ) : ?>
					<?php
					$oz_news_handler = has_action( 'admin_post_nopriv_oz_subscribe' );
					$oz_news_sent    = isset( $_GET['oz_news'] ) ? sanitize_key( wp_unslash( $_GET['oz_news'] ) ) : '';
					?>
					<div id="newsletter" class="rounded-2xl border border-zinc-100 p-6 dark:border-zinc-700/40">
						<h2 class="flex items-center text-base font-semibold text-zinc-900 dark:text-zinc-100">
							<svg aria-hidden="true" class="h-5 w-5 flex-none stroke-accent" viewBox="0 0 24 24" fill="none" stroke-width="1.5"><path d="M2.75 7.75 12 13l9.25-5.25M2.75 7.75v8.5a1.5 1.5 0 0 0 1.5 1.5h15.5a1.5 1.5 0 0 0 1.5-1.5v-8.5M2.75 7.75 12 2.5l9.25 5.25"/></svg>
							<span class="ml-3"><?php echo esc_html( get_theme_mod( 'oz_news_title', 'Stay in the loop' ) ); ?></span>
						</h2>
						<p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( get_theme_mod( 'oz_news_text', '' ) ); ?></p>
						<?php if ( $oz_news_sent ) : ?>
							<p class="mt-3 text-sm <?php echo 'ok' === $oz_news_sent ? 'text-accent-strong' : 'text-red-600 dark:text-red-400'; ?>" role="status">
								<?php
								echo esc_html(
									'ok' === $oz_news_sent
										? __( 'Thanks — you’re on the list!', 'oz-personal' )
										: ( 'invalid' === $oz_news_sent ? __( 'Please enter a valid email address.', 'oz-personal' ) : __( 'Something went wrong. Please try again.', 'oz-personal' ) )
								);
								?>
							</p>
						<?php endif; ?>
						<form class="mt-6 flex"
							<?php if ( $oz_news_handler ) : ?>
								action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post"
							<?php else : ?>
								data-toast="<?php esc_attr_e( 'Thanks — you’re on the list!', 'oz-personal' ); ?>"
							<?php endif; ?>>
							<?php if ( $oz_news_handler ) : ?>
								<input type="hidden" name="action" value="oz_subscribe">
								<?php wp_nonce_field( 'oz_subscribe', 'oz_subscribe_nonce' ); ?>
								<span aria-hidden="true" style="position:absolute;left:-9999px"><input type="text" name="oz_hp" value="" tabindex="-1" autocomplete="off"></span>
							<?php endif; ?>
							<input type="email" name="oz_news_email" required placeholder="<?php echo esc_attr( get_theme_mod( 'oz_news_placeholder', 'you@example.com' ) ); ?>" aria-label="<?php esc_attr_e( 'Email address', 'oz-personal' ); ?>" class="min-w-0 flex-auto appearance-none rounded-l-md border border-zinc-900/10 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:border-accent focus:outline-none dark:border-white/10 dark:bg-zinc-800/80 dark:text-zinc-100" />
							<button type="submit" class="rounded-r-md bg-accent px-4 py-2 text-sm font-semibold text-white transition hover:bg-accent-strong"><?php echo esc_html( get_theme_mod( 'oz_news_cta', 'Join' ) ); ?></button>
						</form>
					</div>
				<?php endif; ?>

				<?php
				if ( oz_block_on( 'workExperience' ) ) :
					$oz_jobs = new WP_Query( array( 'post_type' => 'oz_job', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
					if ( $oz_jobs->have_posts() ) :
						?>
						<div class="rounded-2xl border border-zinc-100 p-6 dark:border-zinc-700/40">
							<h2 class="flex items-center text-base font-semibold text-zinc-900 dark:text-zinc-100">
								<svg aria-hidden="true" class="h-5 w-5 flex-none stroke-accent" viewBox="0 0 24 24" fill="none" stroke-width="1.5"><path d="M2.75 9.75h18.5M6.75 6.75V5.5a1.5 1.5 0 0 1 1.5-1.5h7.5a1.5 1.5 0 0 1 1.5 1.5v1.25M4.25 6.75h15.5a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5H4.25a1.5 1.5 0 0 1-1.5-1.5v-9a1.5 1.5 0 0 1 1.5-1.5Z"/></svg>
								<span class="ml-3"><?php esc_html_e( 'Work', 'oz-personal' ); ?></span>
							</h2>
							<ol class="mt-6 space-y-4 border-l border-zinc-100 dark:border-zinc-700/50">
								<?php while ( $oz_jobs->have_posts() ) : $oz_jobs->the_post(); ?>
									<li class="-ml-px border-l-2 border-transparent pl-4 transition hover:border-accent">
										<dl class="flex flex-auto flex-wrap items-baseline gap-x-2">
											<dt class="sr-only"><?php esc_html_e( 'Company', 'oz-personal' ); ?></dt>
											<dd class="w-full flex-none text-sm font-medium text-zinc-900 dark:text-zinc-100"><?php the_title(); ?></dd>
											<dt class="sr-only"><?php esc_html_e( 'Role', 'oz-personal' ); ?></dt>
											<dd class="text-xs text-zinc-500 dark:text-zinc-400"><?php echo esc_html( oz_meta( 'oz_role' ) ); ?></dd>
											<dt class="sr-only"><?php esc_html_e( 'Date', 'oz-personal' ); ?></dt>
											<dd class="ml-auto text-xs text-zinc-400 dark:text-zinc-500"><?php echo esc_html( oz_meta( 'oz_start' ) ); ?> — <?php echo esc_html( oz_meta( 'oz_end' ) ); ?></dd>
										</dl>
									</li>
								<?php endwhile; ?>
							</ol>
							<a href="<?php echo esc_url( oz_page_url( 'page-about.php' ) ); ?>" class="mt-6 inline-flex w-full items-center justify-center rounded-md bg-zinc-100 px-4 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"><?php esc_html_e( 'More about me', 'oz-personal' ); ?></a>
						</div>
						<?php
						wp_reset_postdata();
					endif;
				endif;
				?>

				<?php
				if ( oz_block_on( 'skills' ) ) :
					$oz_skills = new WP_Query( array( 'post_type' => 'oz_skill', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
					if ( $oz_skills->have_posts() ) :
						?>
						<div class="rounded-2xl border border-zinc-100 p-6 dark:border-zinc-700/40">
							<h2 class="flex items-center text-base font-semibold text-zinc-900 dark:text-zinc-100">
								<svg aria-hidden="true" class="h-5 w-5 flex-none stroke-accent" viewBox="0 0 24 24" fill="none" stroke-width="1.5"><path d="m12 3 2.5 5.5L20 9.5l-4 4 1 6L12 16l-5 3.5 1-6-4-4 5.5-1L12 3Z"/></svg>
								<span class="ml-3"><?php esc_html_e( 'Skills', 'oz-personal' ); ?></span>
							</h2>
							<ul class="mt-6 space-y-3">
								<?php while ( $oz_skills->have_posts() ) : $oz_skills->the_post(); ?>
									<li class="flex items-center justify-between text-sm">
										<span class="text-zinc-700 dark:text-zinc-300"><?php the_title(); ?></span>
										<span class="text-xs font-medium text-accent"><?php echo esc_html( oz_meta( 'oz_level' ) ); ?></span>
									</li>
								<?php endwhile; ?>
							</ul>
						</div>
						<?php
						wp_reset_postdata();
					endif;
				endif;
				?>
			</aside>
		</div>
	</div>
</section>

<?php
if ( oz_block_on( 'testimonialsTeaser' ) ) :
	$oz_tt = new WP_Query( array( 'post_type' => 'oz_testimonial', 'posts_per_page' => 4, 'no_found_rows' => true ) );
	if ( $oz_tt->have_posts() ) :
		?>
		<section class="mt-24 sm:mt-28">
			<div class="mx-auto max-w-container px-4 sm:px-0">
				<div class="bg-zinc-100 px-6 py-12 ring-1 ring-zinc-200 sm:px-12 dark:bg-zinc-900 dark:ring-zinc-800">
					<h2 class="text-center font-display text-2xl font-bold tracking-tight text-zinc-900 dark:text-white"><?php esc_html_e( 'Kind words from people I’ve worked with', 'oz-personal' ); ?></h2>
					<div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
						<?php
						while ( $oz_tt->have_posts() ) :
							$oz_tt->the_post();
							$oz_role = oz_meta( 'oz_role' );
							?>
							<figure class="rounded-xl bg-white p-6 ring-1 ring-zinc-200 transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:bg-zinc-800 dark:ring-zinc-700">
								<svg aria-hidden="true" class="h-7 w-7 fill-accent/30" viewBox="0 0 24 24"><path d="M9.6 6C6.5 7.6 4.8 10.4 4.8 14c0 2.6 1.5 4 3.4 4 1.7 0 3-1.3 3-3 0-1.6-1.1-2.9-2.7-2.9-.3 0-.7 0-.9.1.3-1.7 1.8-3.4 3.6-4.3L9.6 6Zm8.4 0c-3.1 1.6-4.8 4.4-4.8 8 0 2.6 1.5 4 3.4 4 1.7 0 3-1.3 3-3 0-1.6-1.1-2.9-2.7-2.9-.3 0-.7 0-.9.1.3-1.7 1.8-3.4 3.6-4.3L18 6Z"/></svg>
								<blockquote class="mt-3 text-sm text-zinc-800 dark:text-zinc-100"><?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?></blockquote>
								<figcaption class="mt-4 text-sm">
									<span class="font-semibold text-zinc-900 dark:text-white"><?php the_title(); ?></span>
									<?php if ( $oz_role ) : ?><span class="text-zinc-500 dark:text-zinc-400"> — <?php echo esc_html( $oz_role ); ?></span><?php endif; ?>
								</figcaption>
							</figure>
						<?php endwhile; ?>
					</div>
					<div class="mt-10 text-center">
						<a href="<?php echo esc_url( get_post_type_archive_link( 'oz_testimonial' ) ); ?>" class="inline-flex items-center rounded-full bg-accent px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-strong"><?php esc_html_e( 'Read more testimonials', 'oz-personal' ); ?></a>
					</div>
				</div>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	endif;
endif;
?>

<?php
if ( oz_block_on( 'clients' ) ) :
	$oz_clients = new WP_Query( array( 'post_type' => 'oz_client', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	if ( $oz_clients->have_posts() ) :
		?>
		<section class="mt-24 sm:mt-28">
			<div class="mx-auto max-w-container px-4 sm:px-8">
				<p class="text-center text-sm font-medium uppercase tracking-widest text-zinc-400 dark:text-zinc-500"><?php esc_html_e( 'Trusted by teams I’ve worked with', 'oz-personal' ); ?></p>
				<ul class="mt-8 grid grid-cols-2 items-center gap-8 sm:grid-cols-3 lg:grid-cols-6">
					<?php while ( $oz_clients->have_posts() ) : $oz_clients->the_post(); ?>
						<li class="flex items-center justify-center">
							<span class="text-lg font-semibold tracking-tight text-zinc-400 grayscale transition hover:text-accent dark:text-zinc-500"><?php the_title(); ?></span>
						</li>
					<?php endwhile; ?>
				</ul>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	endif;
endif;
?>

<?php
get_footer();
