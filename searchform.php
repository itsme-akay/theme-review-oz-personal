<?php
/**
 * Search form.
 *
 * @package OZ_Personal
 */

?>
<form role="search" method="get" class="flex" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr-only" for="oz-search"><?php esc_html_e( 'Search', 'oz-personal' ); ?></label>
	<input id="oz-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'oz-personal' ); ?>" class="min-w-0 flex-auto appearance-none rounded-l-md border border-zinc-900/10 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:border-accent focus:outline-none dark:border-white/10 dark:bg-zinc-800/80 dark:text-zinc-100" />
	<button type="submit" class="rounded-r-md bg-accent px-4 py-2 text-sm font-semibold text-white transition hover:bg-accent-strong"><?php esc_html_e( 'Search', 'oz-personal' ); ?></button>
</form>
