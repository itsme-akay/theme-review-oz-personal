<?php
/**
 * Single article — TOC + scroll-spy, author block, related, prose content.
 *
 * @package OZ_Personal
 */

get_header();
$oz = oz_profile();
$oz_about = oz_page_url( 'page-about.php' );

while ( have_posts() ) :
	the_post();
	$oz_cat = oz_primary_category();
	?>
	<section class="mt-10 lg:mt-16">
		<div class="mx-auto max-w-container px-4 sm:px-8">
			<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-8"><?php oz_breadcrumbs(); ?></nav>

			<div class="grid grid-cols-1 gap-x-16 gap-y-12 lg:grid-cols-[minmax(0,1fr)_16rem]">
				<div <?php post_class( array( 'min-w-0', 'max-w-3xl' ) ); ?>>
					<header>
						<?php if ( $oz_cat ) : ?>
							<p class="text-sm font-semibold uppercase tracking-widest text-accent"><?php echo esc_html( $oz_cat['name'] ); ?></p>
						<?php endif; ?>
						<h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php the_title(); ?></h1>
						<div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-3">
							<a href="<?php echo esc_url( $oz_about ); ?>" class="group flex items-center gap-3">
								<span class="ph h-10 w-10 flex-none rounded-full text-xs font-semibold"><?php echo esc_html( $oz['initials'] ); ?></span>
								<span class="text-sm">
									<span class="font-medium text-zinc-800 transition group-hover:text-accent dark:text-zinc-100"><?php echo esc_html( $oz['name'] ); ?></span>
									<span class="text-zinc-500 dark:text-zinc-400"> · <?php esc_html_e( 'Author', 'oz-personal' ); ?></span>
								</span>
							</a>
							<span class="hidden h-8 w-px bg-zinc-200 sm:block dark:bg-zinc-700"></span>
							<div class="flex items-center gap-3 text-sm text-zinc-500 dark:text-zinc-400">
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								<span aria-hidden="true">·</span>
								<span class="inline-flex items-center gap-1.5">
									<svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="8.25"/><path d="M12 8v4l2.5 2" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<?php echo esc_html( oz_read_time_label() ); ?>
								</span>
							</div>
						</div>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="mt-10">
							<?php the_post_thumbnail( 'oz-cover', array( 'class' => 'aspect-[16/8] w-full rounded-2xl object-cover ring-1 ring-zinc-900/5 dark:ring-white/10', 'decoding' => 'async', 'fetchpriority' => 'high' ) ); ?>
						</figure>
					<?php endif; ?>

					<article data-article class="prose-body mt-12 text-base text-zinc-600 dark:text-zinc-400">
						<?php the_content(); ?>
						<?php wp_link_pages( array( 'before' => '<div class="mt-6 flex gap-2">' . esc_html__( 'Pages:', 'oz-personal' ), 'after' => '</div>' ) ); ?>
					</article>

					<?php
					$oz_tags = get_the_tags();
					if ( $oz_tags && ! is_wp_error( $oz_tags ) ) :
						?>
						<div class="mt-10 flex flex-wrap items-center gap-2">
							<span class="text-xs font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"><?php esc_html_e( 'Tags', 'oz-personal' ); ?></span>
							<?php foreach ( $oz_tags as $oz_tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $oz_tag->term_id ) ); ?>" class="inline-flex rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-600 transition hover:text-accent dark:bg-zinc-800 dark:text-zinc-300"><?php echo esc_html( $oz_tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<!-- Author bio -->
					<div class="mt-16 flex flex-col gap-5 rounded-2xl border border-zinc-100 p-6 sm:flex-row sm:items-start dark:border-zinc-700/40">
						<span class="ph h-16 w-16 flex-none rounded-full text-base font-semibold"><?php echo esc_html( $oz['initials'] ); ?></span>
						<div>
							<p class="text-xs font-semibold uppercase tracking-wider text-accent"><?php esc_html_e( 'Written by', 'oz-personal' ); ?></p>
							<h2 class="mt-1 text-lg font-semibold text-zinc-800 dark:text-zinc-100"><?php echo esc_html( $oz['name'] ); ?></h2>
							<p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400"><?php echo esc_html( get_the_author_meta( 'description' ) ? get_the_author_meta( 'description' ) : $oz['role'] ); ?></p>
							<a href="<?php echo esc_url( $oz_about ); ?>" class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-accent">
								<?php esc_html_e( 'More about the author', 'oz-personal' ); ?>
								<svg aria-hidden="true" class="h-4 w-4 stroke-current" viewBox="0 0 16 16" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="M6.75 5.75 9.25 8l-2.5 2.25"/></svg>
							</a>
						</div>
					</div>

					<?php
					if ( comments_open() || get_comments_number() ) {
						echo '<div class="mt-16">';
						comments_template();
						echo '</div>';
					}
					?>
				</div>

				<!-- Right rail -->
				<aside>
					<div class="space-y-8 lg:sticky lg:top-24">
						<nav aria-label="<?php esc_attr_e( 'Table of contents', 'oz-personal' ); ?>">
							<p class="text-xs font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"><?php esc_html_e( 'On this page', 'oz-personal' ); ?></p>
							<ul id="toc" class="mt-3 space-y-1"></ul>
						</nav>

						<?php
						$oz_related = new WP_Query( array(
							'post_type'           => 'post',
							'posts_per_page'      => 3,
							'post__not_in'        => array( get_the_ID() ),
							'ignore_sticky_posts' => true,
							'no_found_rows'       => true,
							'orderby'             => 'date',
						) );
						if ( $oz_related->have_posts() ) :
							?>
							<div>
								<p class="text-xs font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"><?php esc_html_e( 'Continue reading', 'oz-personal' ); ?></p>
								<ul class="mt-3 space-y-4">
									<?php
									while ( $oz_related->have_posts() ) :
										$oz_related->the_post();
										$rc = oz_primary_category();
										?>
										<li>
											<a href="<?php the_permalink(); ?>" class="group block">
												<span class="block text-sm font-medium text-zinc-800 transition group-hover:text-accent dark:text-zinc-200"><?php the_title(); ?></span>
												<span class="mt-0.5 block text-xs text-zinc-400 dark:text-zinc-500"><?php echo esc_html( $rc ? $rc['name'] . ' · ' : '' ); ?><?php echo esc_html( oz_read_time_label() ); ?></span>
											</a>
										</li>
									<?php endwhile; wp_reset_postdata(); ?>
								</ul>
								<?php $oz_posts_page = get_permalink( (int) get_option( 'page_for_posts' ) ); ?>
								<?php if ( $oz_posts_page ) : ?>
									<a href="<?php echo esc_url( $oz_posts_page ); ?>" class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-accent">
										<?php esc_html_e( 'All articles', 'oz-personal' ); ?>
										<svg aria-hidden="true" class="h-4 w-4 stroke-current" viewBox="0 0 16 16" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="M6.75 5.75 9.25 8l-2.5 2.25"/></svg>
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
