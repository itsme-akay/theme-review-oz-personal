<?php
/**
 * Template Name: Contact
 *
 * Info column + form. Copy comes from Customizer → OZ: Contact page.
 *
 * @package OZ_Personal
 */

get_header();
the_post();
$oz    = oz_profile();
$title = get_theme_mod( 'oz_contact_title', 'Let’s build something' );
$text  = get_theme_mod( 'oz_contact_text', '' );
?>
<section class="mt-16 sm:mt-32">
	<div class="mx-auto max-w-container px-4 sm:px-8">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'oz-personal' ); ?>" class="mb-10"><?php oz_breadcrumbs(); ?></nav>
		<div class="grid grid-cols-1 gap-16 lg:grid-cols-2 lg:gap-24">
			<div>
				<h1 class="font-display text-4xl font-bold tracking-tight text-zinc-800 sm:text-5xl dark:text-zinc-100"><?php echo esc_html( $title ); ?></h1>
				<?php if ( $text ) : ?>
					<p class="mt-6 text-base text-zinc-600 dark:text-zinc-400"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>

				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="prose-body mt-6 text-base text-zinc-600 dark:text-zinc-400"><?php the_content(); ?></div>
				<?php endif; ?>

				<dl class="mt-10 space-y-6 text-sm">
					<div class="flex items-center gap-3">
						<svg aria-hidden="true" class="h-5 w-5 flex-none stroke-accent" viewBox="0 0 24 24" fill="none" stroke-width="1.5"><path d="M2.75 7.75 12 13l9.25-5.25M4.25 6.5h15.5a1.5 1.5 0 0 1 1.5 1.5v8a1.5 1.5 0 0 1-1.5 1.5H4.25a1.5 1.5 0 0 1-1.5-1.5v-8a1.5 1.5 0 0 1 1.5-1.5Z"/></svg>
						<a class="font-medium text-zinc-800 hover:text-accent dark:text-zinc-200" href="<?php echo esc_attr( $oz['emailHref'] ); ?>"><?php echo esc_html( $oz['email'] ); ?></a>
					</div>
				</dl>

				<div class="mt-8"><?php oz_social_links( array( 'wrapper_class' => 'flex gap-5', 'link_class' => 'group' ) ); ?></div>
			</div>

			<div id="oz-contact" class="rounded-2xl border border-zinc-100 p-6 sm:p-8 dark:border-zinc-700/40">
				<?php
				// The form posts to the companion plugin's handler when available;
				// otherwise it falls back to the inert toast demo.
				$oz_has_handler = has_action( 'admin_post_nopriv_oz_contact' );
				$oz_sent        = isset( $_GET['oz_sent'] ) ? sanitize_key( wp_unslash( $_GET['oz_sent'] ) ) : '';
				if ( $oz_sent ) :
					$oz_ok  = ( 'ok' === $oz_sent );
					$oz_msg = $oz_ok
						? __( 'Thanks! Your message has been sent — I’ll be in touch soon.', 'oz-personal' )
						: ( 'invalid' === $oz_sent
							? __( 'Please complete all fields with a valid email and try again.', 'oz-personal' )
							: __( 'Sorry, something went wrong sending your message. Please try again.', 'oz-personal' ) );
					?>
					<div class="mb-5 rounded-md px-4 py-3 text-sm <?php echo $oz_ok ? 'bg-accent/10 text-accent-strong' : 'bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-300'; ?>" role="<?php echo $oz_ok ? 'status' : 'alert'; ?>">
						<?php echo esc_html( $oz_msg ); ?>
					</div>
				<?php endif; ?>

				<form class="space-y-5"
					<?php if ( $oz_has_handler ) : ?>
						action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post"
					<?php else : ?>
						data-toast="<?php esc_attr_e( 'Thanks! I’ll be in touch soon.', 'oz-personal' ); ?>"
					<?php endif; ?>>
					<?php if ( $oz_has_handler ) : ?>
						<input type="hidden" name="action" value="oz_contact">
						<?php wp_nonce_field( 'oz_contact', 'oz_contact_nonce' ); ?>
						<div aria-hidden="true" style="position:absolute;left:-9999px" tabindex="-1">
							<label><?php esc_html_e( 'Leave this field empty', 'oz-personal' ); ?>
								<input type="text" name="oz_hp" value="" autocomplete="off" tabindex="-1">
							</label>
						</div>
					<?php endif; ?>
					<div>
						<label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="oz_name"><?php esc_html_e( 'Name', 'oz-personal' ); ?></label>
						<input id="oz_name" name="oz_name" type="text" required placeholder="<?php echo esc_attr( get_theme_mod( 'oz_contact_name_ph', 'Your name' ) ); ?>" class="mt-2 block w-full rounded-md border border-zinc-900/10 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:border-accent focus:outline-none dark:border-white/10 dark:bg-zinc-800/80 dark:text-zinc-100" />
					</div>
					<div>
						<label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="oz_email"><?php esc_html_e( 'Email', 'oz-personal' ); ?></label>
						<input id="oz_email" name="oz_email" type="email" required placeholder="<?php echo esc_attr( get_theme_mod( 'oz_contact_email_ph', 'you@example.com' ) ); ?>" class="mt-2 block w-full rounded-md border border-zinc-900/10 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:border-accent focus:outline-none dark:border-white/10 dark:bg-zinc-800/80 dark:text-zinc-100" />
					</div>
					<div>
						<label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="oz_message"><?php esc_html_e( 'Message', 'oz-personal' ); ?></label>
						<textarea id="oz_message" name="oz_message" rows="5" required placeholder="<?php echo esc_attr( get_theme_mod( 'oz_contact_msg_ph', 'Tell me a little about it…' ) ); ?>" class="mt-2 block w-full rounded-md border border-zinc-900/10 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:border-accent focus:outline-none dark:border-white/10 dark:bg-zinc-800/80 dark:text-zinc-100"></textarea>
					</div>
					<button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-strong"><?php echo esc_html( get_theme_mod( 'oz_contact_cta', 'Send message' ) ); ?></button>
				</form>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
