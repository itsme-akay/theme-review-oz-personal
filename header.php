<?php
/**
 * Header — site chrome (avatar, desktop nav pill, theme toggle, mobile menu).
 *
 * @package OZ_Personal
 */

$oz = oz_profile();

/**
 * Primary nav items from the assigned menu (fallback: pages).
 */
function oz_nav_items() {
	$items    = array();
	$locations = get_nav_menu_locations();
	$current  = untrailingslashit( home_url( add_query_arg( null, null ) ) );

	if ( ! empty( $locations['primary'] ) ) {
		$menu_items = wp_get_nav_menu_items( $locations['primary'] );
		if ( $menu_items ) {
			foreach ( $menu_items as $mi ) {
				if ( (int) $mi->menu_item_parent !== 0 ) {
					continue; // top level only
				}
				$url    = $mi->url;
				$path   = untrailingslashit( $url );
				$active = ( $path === $current ) || ( strlen( wp_parse_url( $url, PHP_URL_PATH ) ?? '' ) > 1 && 0 === strpos( $current . '/', $path . '/' ) );
				$items[] = array( 'label' => $mi->title, 'url' => $url, 'active' => $active );
			}
		}
	}
	return $items;
}
$oz_nav = oz_nav_items();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-md focus:bg-accent focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"><?php esc_html_e( 'Skip to content', 'oz-personal' ); ?></a>

<?php if ( is_singular( 'post' ) ) : ?>
	<div class="fixed inset-x-0 top-0 z-[60] h-1 bg-transparent">
		<div id="reading-progress" class="h-full w-0 bg-accent transition-[width] duration-150 ease-out"></div>
	</div>
<?php endif; ?>

<div class="bg-rail"><div></div></div>

<div class="relative z-10 flex min-h-full flex-col">
	<header>
		<div class="relative z-50 mx-auto flex max-w-container items-center justify-between px-4 py-6 sm:px-8">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Home', 'oz-personal' ); ?>" class="block h-10 w-10 flex-none overflow-hidden rounded-full ring-1 ring-zinc-900/5 shadow-sm dark:ring-white/10">
				<?php
				// Render a constrained, clipped avatar: custom logo, then Site Icon,
				// then initials. (Avoids the_custom_logo()'s own unconstrained <a>/<img>.)
				if ( has_custom_logo() ) {
					echo wp_get_attachment_image(
						get_theme_mod( 'custom_logo' ),
						array( 96, 96 ),
						false,
						array( 'class' => 'h-full w-full object-cover', 'alt' => esc_attr( get_bloginfo( 'name' ) ) )
					);
				} elseif ( has_site_icon() ) {
					printf(
						'<img src="%1$s" width="96" height="96" loading="eager" decoding="async" class="h-full w-full object-cover" alt="%2$s" />',
						esc_url( get_site_icon_url( 96 ) ),
						esc_attr( get_bloginfo( 'name' ) )
					);
				} else {
					echo '<span class="ph h-full w-full text-xs font-semibold leading-none">' . esc_html( $oz['initials'] ) . '</span>';
				}
				?>
			</a>

			<?php $oz_hs = oz_header_nav_style(); ?>
			<nav class="pointer-events-auto hidden lg:block" aria-label="<?php esc_attr_e( 'Primary', 'oz-personal' ); ?>">
				<ul class="<?php echo esc_attr( $oz_hs['ul'] ); ?>">
					<?php foreach ( $oz_nav as $item ) : ?>
						<li>
							<a href="<?php echo esc_url( $item['url'] ); ?>" class="<?php echo esc_attr( trim( $oz_hs['link'] . ' ' . ( $item['active'] ? $oz_hs['active'] : $oz_hs['inactive'] ) ) ); ?>"<?php echo $item['active'] ? ' aria-current="page"' : ''; ?>>
								<?php echo esc_html( $item['label'] ); ?>
								<?php if ( $item['active'] && ! empty( $oz_hs['underline'] ) ) : ?>
									<span class="absolute inset-x-1 -bottom-px h-px bg-gradient-to-r from-accent/0 via-accent/60 to-accent/0"></span>
								<?php endif; ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="flex items-center gap-3">
				<button id="oz-search-toggle" type="button" aria-label="<?php esc_attr_e( 'Search', 'oz-personal' ); ?>" aria-expanded="false" aria-controls="oz-search-panel" class="pointer-events-auto rounded-full bg-white/90 p-2.5 shadow-lg ring-1 ring-zinc-900/5 backdrop-blur transition hover:ring-zinc-900/10 dark:bg-zinc-800/90 dark:ring-white/10">
					<svg aria-hidden="true" class="h-5 w-5 stroke-zinc-700 dark:stroke-zinc-200" viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
				</button>
				<button id="theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle light/dark mode', 'oz-personal' ); ?>" class="pointer-events-auto rounded-full bg-white/90 p-2.5 shadow-lg ring-1 ring-zinc-900/5 backdrop-blur transition hover:ring-zinc-900/10 dark:bg-zinc-800/90 dark:ring-white/10">
					<svg aria-hidden="true" class="h-5 w-5 fill-zinc-100 stroke-zinc-500 transition dark:hidden" viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="M8 12.25A4.25 4.25 0 0 1 12.25 8v0a4.25 4.25 0 0 1 0 8.5v0A4.25 4.25 0 0 1 8 12.25Z"/><path d="M12.25 3v1.5M21.5 12.25H20M18.79 18.79l-1.06-1.06M18.79 5.71l-1.06 1.06M12.25 20v1.5M4.5 12.25H3M6.77 6.77 5.71 5.71M6.77 17.73l-1.06 1.06"/></svg>
					<svg aria-hidden="true" class="hidden h-5 w-5 fill-zinc-400 stroke-zinc-500 dark:block" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M17.25 16.22a6.937 6.937 0 0 1-9.47-9.47 7.451 7.451 0 1 0 9.47 9.47ZM12.75 7C17 7 17 2.75 17 2.75S17 7 21.25 7C17 7 17 11.25 17 11.25S17 7 12.75 7Z"/></svg>
				</button>
				<button id="mobile-menu-btn" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'oz-personal' ); ?>" class="pointer-events-auto rounded-full bg-white/90 p-2.5 shadow-lg ring-1 ring-zinc-900/5 backdrop-blur transition hover:ring-zinc-900/10 lg:hidden dark:bg-zinc-800/90 dark:ring-white/10">
					<svg aria-hidden="true" class="h-5 w-5 stroke-zinc-700 dark:stroke-zinc-200" viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="M3.75 7h16.5M3.75 12h16.5M3.75 17h16.5"/></svg>
				</button>
			</div>
		</div>

		<!-- Search overlay -->
		<div id="oz-search-panel" class="invisible fixed inset-0 z-[70] opacity-0 transition-opacity duration-200" aria-hidden="true">
			<div class="absolute inset-0 bg-zinc-900/40 backdrop-blur-sm" data-oz-search-close></div>
			<div class="relative mx-auto mt-24 w-full max-w-xl px-4">
				<div class="rounded-2xl bg-white p-5 shadow-2xl ring-1 ring-zinc-900/5 dark:bg-zinc-900 dark:ring-white/10">
					<div class="mb-3 flex items-center justify-between">
						<h2 class="text-sm font-semibold text-zinc-700 dark:text-zinc-200"><?php esc_html_e( 'Search', 'oz-personal' ); ?></h2>
						<button type="button" data-oz-search-close aria-label="<?php esc_attr_e( 'Close search', 'oz-personal' ); ?>" class="-m-1.5 rounded-full p-1.5 text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 dark:hover:bg-zinc-800 dark:hover:text-zinc-100">
							<svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="m6 6 12 12M18 6 6 18"/></svg>
						</button>
					</div>
					<?php get_search_form(); ?>
				</div>
			</div>
		</div>

		<!-- Fullscreen mobile menu -->
		<div id="mobile-menu" class="invisible fixed inset-0 z-50 opacity-0 transition-opacity duration-300 ease-out lg:hidden" aria-hidden="true">
			<div class="absolute inset-0 bg-white/95 backdrop-blur-xl dark:bg-zinc-900/95"></div>
			<div class="relative flex h-full flex-col">
				<div class="flex justify-end px-4 py-6 sm:px-8">
					<button id="mobile-menu-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'oz-personal' ); ?>" class="rounded-full bg-white/90 p-2.5 shadow-lg ring-1 ring-zinc-900/5 backdrop-blur transition hover:ring-zinc-900/10 dark:bg-zinc-800/90 dark:ring-white/10">
						<svg aria-hidden="true" class="h-5 w-5 stroke-zinc-700 dark:stroke-zinc-200" viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round"><path d="m6 6 12 12M18 6 6 18"/></svg>
					</button>
				</div>
				<nav id="mobile-menu-panel" class="flex flex-1 -translate-y-3 flex-col items-center justify-center gap-10 px-6 pb-24 transition-transform duration-300 ease-out" aria-label="<?php esc_attr_e( 'Mobile', 'oz-personal' ); ?>">
					<ul class="flex flex-col items-center gap-1 text-center">
						<?php foreach ( $oz_nav as $item ) : ?>
							<li><a href="<?php echo esc_url( $item['url'] ); ?>" class="block px-6 py-3 font-display text-2xl font-semibold text-zinc-800 transition hover:text-accent dark:text-zinc-100"><?php echo esc_html( $item['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<?php oz_social_links(); ?>
				</nav>
			</div>
		</div>
	</header>

	<main id="main" class="flex-1 scroll-mt-20">
