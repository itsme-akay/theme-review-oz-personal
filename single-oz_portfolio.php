<?php
/**
 * Single portfolio case study — cover, meta strip, overview, gallery, pull-quote, CTA.
 *
 * @package OZ_Personal
 */

get_header();
the_post();
$oz_cat_terms = get_the_terms( get_the_ID(), 'oz_pf_cat' );
$oz_cat       = ( $oz_cat_terms && ! is_wp_error( $oz_cat_terms ) ) ? $oz_cat_terms[0]->name : '';
$oz_tags      = get_the_terms( get_the_ID(), 'oz_pf_tag' );
$oz_client    = oz_meta( 'oz_client' );
$oz_role      = oz_meta( 'oz_role' );
$oz_year      = oz_meta( 'oz_year' );
$oz_deliv     = oz_meta( 'oz_deliverables' );
$oz_quote     = oz_meta( 'oz_quote' );
$oz_quote_by  = oz_meta( 'oz_quote_author' );
$oz_contact   = oz_page_url( 'page-contact.php' );
?>
<section class="mt-16 lg:mt-28">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>"><?php oz_breadcrumbs(); ?></nav>

		<div class="mt-8 max-w-3xl">
			<?php if ( $oz_cat ) : ?><p class="text-sm font-semibold uppercase tracking-widest text-accent"><?php echo esc_html( $oz_cat ); ?></p><?php endif; ?>
			<h1 class="mt-3 font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php the_title(); ?></h1>
			<?php if ( $oz_tags && ! is_wp_error( $oz_tags ) ) : ?>
				<div class="mt-5 flex flex-wrap gap-2">
					<?php foreach ( $oz_tags as $t ) : ?>
						<span class="inline-flex rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300"><?php echo esc_html( $t->name ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'oz-cover', array( 'class' => 'mt-10 aspect-[16/8] w-full rounded-token-lg object-cover' ) ); ?>
		<?php else : ?>
			<div class="ph mt-10 aspect-[16/8] w-full rounded-token-lg text-lg"><?php esc_html_e( 'Hero shot', 'oz-personal' ); ?></div>
		<?php endif; ?>

		<dl class="mt-10 grid grid-cols-2 gap-6 rounded-2xl border border-zinc-100 p-6 sm:grid-cols-4 dark:border-zinc-700/40">
			<?php
			$oz_meta_pairs = array(
				__( 'Client', 'oz-personal' )       => $oz_client,
				__( 'Role', 'oz-personal' )         => $oz_role,
				__( 'Year', 'oz-personal' )         => $oz_year,
				__( 'Deliverables', 'oz-personal' ) => $oz_deliv,
			);
			foreach ( $oz_meta_pairs as $label => $val ) :
				if ( ! $val ) {
					continue;
				}
				?>
				<div><dt class="text-xs font-medium uppercase tracking-wide text-zinc-400 dark:text-zinc-500"><?php echo esc_html( $label ); ?></dt><dd class="mt-1 text-sm font-medium text-zinc-800 dark:text-zinc-200"><?php echo esc_html( $val ); ?></dd></div>
			<?php endforeach; ?>
		</dl>

		<div class="prose-body mx-auto mt-12 max-w-2xl text-base text-zinc-600 dark:text-zinc-400">
			<?php the_content(); ?>
		</div>

		<?php if ( $oz_quote ) : ?>
			<figure class="mx-auto mt-14 max-w-2xl text-center">
				<blockquote class="font-display text-2xl font-semibold tracking-tight text-zinc-800 dark:text-zinc-100">“<?php echo esc_html( $oz_quote ); ?>”</blockquote>
				<?php if ( $oz_quote_by ) : ?><figcaption class="mt-4 text-sm text-zinc-500 dark:text-zinc-400"><?php echo esc_html( $oz_quote_by ); ?></figcaption><?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="mt-16 flex flex-col items-start justify-between gap-4 rounded-2xl bg-accent/5 px-8 py-10 ring-1 ring-accent/15 sm:flex-row sm:items-center dark:bg-accent/10 dark:ring-accent/20">
			<div>
				<h2 class="font-display text-xl font-bold text-zinc-900 dark:text-white"><?php esc_html_e( 'Like what you see?', 'oz-personal' ); ?></h2>
				<p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300"><?php esc_html_e( 'I’m open to a few new projects this quarter.', 'oz-personal' ); ?></p>
			</div>
			<a href="<?php echo esc_url( $oz_contact ); ?>" class="inline-flex flex-none items-center rounded-full bg-accent px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-strong"><?php esc_html_e( 'Get in touch', 'oz-personal' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
