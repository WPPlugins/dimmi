<?php
/**
 * Plugin Name:       dimmi
 * Plugin URI:        https://dimmi-ai.com/chatbot-woocommerce
 * Description:       The AI shop assistant that turns visits into sales: it recommends products, adds them to the WooCommerce cart and answers about shipping and returns. Connects in one click.
 * Version:           1.2.2
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            dimmi (Gi. Rus. Digital Consult LTD)
 * Author URI:        https://dimmi-ai.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       dimmi
 *
 * @package dimmi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DIMMI_VERSION', '1.2.2' );

if ( ! defined( 'DIMMI_APP' ) ) {
	// A test copy of dimmi can be set in wp-config.php.
	define( 'DIMMI_APP', 'https://dimmi-ai.com' );
}

/**
 * The bundled Italian translation (languages/dimmi-it_IT.l10n.php), until the
 * language pack of translate.wordpress.org exists. load_textdomain() merges
 * it with the language pack when both are there.
 */
function dimmi_carica_traduzione() {
	$locale = determine_locale();
	if ( file_exists( __DIR__ . '/languages/dimmi-' . $locale . '.l10n.php' ) ) {
		load_textdomain( 'dimmi', __DIR__ . '/languages/dimmi-' . $locale . '.mo', $locale );
	}
}
add_action( 'init', 'dimmi_carica_traduzione' );

/**
 * The address of the chat script: always the dimmi app, never another site.
 *
 * @return string
 */
function dimmi_script_url() {
	return untrailingslashit( DIMMI_APP ) . '/widget.js';
}

/**
 * The chat on every public page, once, with defer.
 */
function dimmi_carica_chat() {
	$key = get_option( 'dimmi_bot_key' );
	if ( ! $key || is_admin() ) {
		return;
	}
	// The script is versioned by the dimmi service itself: no ?ver= on it.
	wp_enqueue_script( 'dimmi-chat', esc_url_raw( dimmi_script_url() ), array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
}
add_action( 'wp_enqueue_scripts', 'dimmi_carica_chat' );

/**
 * The shop's public chat key on the dimmi script only (data-bot-key).
 *
 * @param string $tag    The script tag.
 * @param string $handle The script handle.
 * @return string
 */
function dimmi_chiave_sullo_script( $tag, $handle ) {
	if ( 'dimmi-chat' !== $handle ) {
		return $tag;
	}
	$key = get_option( 'dimmi_bot_key' );
	if ( ! $key ) {
		return $tag;
	}
	return str_replace( ' src=', ' data-bot-key="' . esc_attr( $key ) . '" src=', $tag );
}
add_filter( 'script_loader_tag', 'dimmi_chiave_sullo_script', 10, 2 );

/**
 * Settings > dimmi.
 */
function dimmi_menu() {
	$hook = add_options_page( 'dimmi', 'dimmi', 'manage_options', 'dimmi', 'dimmi_pagina' );
	if ( $hook ) {
		add_action( 'load-' . $hook, 'dimmi_gestisci_richiesta' );
	}
}
add_action( 'admin_menu', 'dimmi_menu' );

/**
 * The "Settings" link in the list of plugins.
 *
 * @param string[] $links The plugin's action links.
 * @return string[]
 */
function dimmi_link_impostazioni( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=dimmi' ) ) . '">' . esc_html__( 'Settings', 'dimmi' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'dimmi_link_impostazioni' );

/**
 * Empties the page cache of the most used cache plugins, so visitors see the chat at once.
 */
function dimmi_svuota_cache() {
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}
	if ( function_exists( 'w3tc_flush_all' ) ) {
		w3tc_flush_all();
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
	if ( class_exists( 'LiteSpeed\\Purge' ) && is_callable( array( 'LiteSpeed\\Purge', 'purge_all' ) ) ) {
		\LiteSpeed\Purge::purge_all();
	}
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
	}
	if ( class_exists( 'autoptimizeCache' ) ) {
		autoptimizeCache::clearall();
	}
	if ( class_exists( 'Cache_Enabler' ) && is_callable( array( 'Cache_Enabler', 'clear_complete_cache' ) ) ) {
		Cache_Enabler::clear_complete_cache();
	}
}

/**
 * Saves the shop's public chat key.
 *
 * @param string $key The key, "wc_" and 10 to 40 letters.
 * @return bool
 */
function dimmi_salva_chiave( $key ) {
	if ( ! preg_match( '/^wc_[A-Za-z0-9_-]{10,40}$/', $key ) ) {
		return false;
	}
	update_option( 'dimmi_bot_key', $key, true );
	dimmi_svuota_cache();
	return true;
}

/**
 * The actions of the settings page, before any output: the way back from
 * "Connect to dimmi", the key pasted by hand, "Disconnect". Each one ends
 * with a redirect, so the key never stays in the address bar.
 */
function dimmi_gestisci_richiesta() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$esito = '';
	if ( isset( $_GET['dimmi_key'], $_GET['_wpnonce'] ) ) {
		// Back from dimmi after "Connect to dimmi", with the nonce made on this page.
		if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'dimmi_collega' ) ) {
			$esito = dimmi_salva_chiave( sanitize_text_field( wp_unslash( $_GET['dimmi_key'] ) ) ) ? 'collegato' : 'non_valida';
		} else {
			$esito = 'scaduto';
		}
	} elseif ( isset( $_POST['dimmi_azione'] ) && check_admin_referer( 'dimmi_mano' ) ) {
		if ( 'scollega' === sanitize_key( wp_unslash( $_POST['dimmi_azione'] ) ) ) {
			delete_option( 'dimmi_bot_key' );
			dimmi_svuota_cache();
			$esito = 'scollegato';
		} else {
			$key   = isset( $_POST['dimmi_key'] ) ? sanitize_text_field( wp_unslash( $_POST['dimmi_key'] ) ) : '';
			$esito = dimmi_salva_chiave( $key ) ? 'salvato' : 'non_valida';
		}
	}
	if ( $esito ) {
		wp_safe_redirect( add_query_arg( 'dimmi_esito', $esito, admin_url( 'options-general.php?page=dimmi' ) ) );
		exit;
	}
}

/**
 * The address of "Connect to dimmi", with the nonce checked on the way back.
 *
 * @return string
 */
function dimmi_indirizzo_collega() {
	// add_query_arg does not encode the values: a site or admin address with its own & would break the link.
	return add_query_arg(
		array_map(
			'rawurlencode',
			array(
				'sito'    => home_url( '/' ),
				'ritorno' => admin_url( 'options-general.php?page=dimmi' ),
				'nonce'   => wp_create_nonce( 'dimmi_collega' ),
			)
		),
		untrailingslashit( DIMMI_APP ) . '/collega/wordpress'
	);
}

/**
 * Right after the activation the owner sees the next step: a dismissible notice with "Connect to dimmi", only on the
 * Dashboard and on the list of plugins, and only until the shop is connected.
 */
function dimmi_avviso_collega() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins' ), true ) || get_option( 'dimmi_bot_key' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="notice notice-info is-dismissible">
		<p><strong><?php esc_html_e( 'One last step: connect dimmi and the chat is on your site.', 'dimmi' ); ?></strong></p>
		<p><a class="button button-primary button-hero" href="<?php echo esc_url( dimmi_indirizzo_collega() ); ?>"><?php esc_html_e( 'Connect to dimmi', 'dimmi' ); ?></a></p>
	</div>
	<?php
}
add_action( 'admin_notices', 'dimmi_avviso_collega' );

/**
 * The settings page.
 */
function dimmi_pagina() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$messaggi = array(
		'collegato'  => __( 'Connected. The dimmi chat is on your site.', 'dimmi' ),
		'salvato'    => __( 'Saved. The dimmi chat is on your site.', 'dimmi' ),
		'non_valida' => __( 'The key is not valid. It starts with wc_. Try again.', 'dimmi' ),
		'scaduto'    => __( 'The link has expired. Press Connect to dimmi again.', 'dimmi' ),
		'scollegato' => __( 'Disconnected. The chat no longer appears on your site.', 'dimmi' ),
	);
	// Only picks one of the messages above: nothing is saved from it.
	$esito = isset( $_GET['dimmi_esito'] ) ? sanitize_key( wp_unslash( $_GET['dimmi_esito'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$msg   = isset( $messaggi[ $esito ] ) ? $messaggi[ $esito ] : '';
	$key   = get_option( 'dimmi_bot_key' );
	$collega = dimmi_indirizzo_collega();
	$errore  = in_array( $esito, array( 'non_valida', 'scaduto' ), true );
	?>
	<div class="wrap">
		<h1>dimmi</h1>
		<p><?php esc_html_e( 'The chat that helps your customers choose and buy. It turns visits into sales.', 'dimmi' ); ?></p>
		<?php if ( $msg ) : ?>
			<div class="notice <?php echo esc_attr( $errore ? 'notice-error' : 'notice-success' ); ?>"><p><?php echo esc_html( $msg ); ?></p></div>
		<?php endif; ?>
		<?php if ( $key ) : ?>
			<p><strong><?php esc_html_e( 'Connected.', 'dimmi' ); ?></strong> <?php esc_html_e( 'The chat is on every page of your site.', 'dimmi' ); ?></p>
			<p><a class="button button-primary" href="<?php echo esc_url( untrailingslashit( DIMMI_APP ) . '/dashboard/configura' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open the dimmi panel', 'dimmi' ); ?></a></p>
			<form method="post">
				<?php wp_nonce_field( 'dimmi_mano' ); ?>
				<p><button class="button" name="dimmi_azione" value="scollega"><?php esc_html_e( 'Disconnect', 'dimmi' ); ?></button></p>
			</form>
		<?php else : ?>
			<p><a class="button button-primary button-hero" href="<?php echo esc_url( $collega ); ?>"><?php esc_html_e( 'Connect to dimmi', 'dimmi' ); ?></a></p>
			<p><?php esc_html_e( 'You sign in to dimmi (or start the free trial) and come back here already connected.', 'dimmi' ); ?></p>
			<details>
				<summary><?php esc_html_e( 'Already have the key? Paste it here', 'dimmi' ); ?></summary>
				<form method="post">
					<?php wp_nonce_field( 'dimmi_mano' ); ?>
					<p>
						<label for="dimmi-key" class="screen-reader-text"><?php esc_html_e( 'Chat key', 'dimmi' ); ?></label>
						<input type="text" id="dimmi-key" name="dimmi_key" class="regular-text" placeholder="wc_..." />
						<button class="button" name="dimmi_azione" value="salva"><?php esc_html_e( 'Save', 'dimmi' ); ?></button>
					</p>
				</form>
			</details>
		<?php endif; ?>
	</div>
	<?php
}
