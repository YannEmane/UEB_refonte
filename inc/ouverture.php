<?php
/**
 * Ouverture et fermeture du site au public.
 *
 * L'interrupteur est en tête du tableau de bord de la gestion (assets/js/admin.js, tableauDeBord()) ; seul
 * un administrateur peut s'en servir. L'état est l'option « sueb_site_ferme » ('1' : fermé).
 *
 * Site fermé : un visiteur reçoit la page d'attente (templates/ferme.php) avec le code 503, qui dit aux moteurs
 * de recherche de revenir plus tard sans rien désindexer, et l'API REST lui est refusée. Restent
 * accessibles : tout le site pour les comptes connectés, et les deux connexions (/gestion/ et /pw-ueb).
 * Les fichiers eux-mêmes (images, PDF de wp-content/uploads) sont servis sans passer par WordPress : une
 * personne qui en connaît l'adresse exacte peut toujours les ouvrir.
 *
 * @package Site_UEB
 */

defined( 'ABSPATH' ) || exit;

function sueb_site_ferme() {
	return '1' === get_option( 'sueb_site_ferme' );
}

/** L'ancienne page d'attente (wp-content/mu-plugins/en-construction.php), qui ferme le site quel que soit l'interrupteur. */
function sueb_ancienne_fermeture() {
	return file_exists( WPMU_PLUGIN_DIR . '/en-construction.php' );
}

/* Passage de l'ancienne page à l'interrupteur : l'interrupteur part de « fermé », pour que supprimer le fichier
   n'ouvre pas le site par surprise. */
add_action( 'init', function () {
	if ( false === get_option( 'sueb_site_ferme' ) && sueb_ancienne_fermeture() ) {
		update_option( 'sueb_site_ferme', '1', true );
	}
}, 1 );

/* ---------- Site fermé ---------- */

add_action( 'template_redirect', function () {
	if ( ! sueb_site_ferme() || is_user_logged_in() || get_query_var( 'sueb_gestion' ) ) {
		return;
	}
	status_header( 503 );
	nocache_headers();
	header( 'Content-Type: text/html; charset=UTF-8' );
	header( 'Retry-After: 86400' );
	include SUEB_DIR . '/templates/ferme.php';
	exit;
}, 0 );

add_filter( 'rest_authentication_errors', function ( $resultat ) {
	if ( null === $resultat && sueb_site_ferme() && ! is_user_logged_in() ) {
		return new WP_Error( 'sueb_site_ferme', 'Le site est fermé au public.', array( 'status' => 503 ) );
	}
	return $resultat;
} );

/* ---------- L'interrupteur ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'sueb/v1', '/ouverture', array(
		'methods'             => 'POST',
		'permission_callback' => function () {
			return current_user_can( 'manage_options' );
		},
		'args'                => array(
			'ferme' => array( 'type' => 'boolean', 'required' => true ),
		),
		'callback'            => function ( WP_REST_Request $requete ) {
			$ferme = (bool) $requete['ferme'];
			if ( ! $ferme && sueb_ancienne_fermeture() ) {
				return new WP_Error( 'sueb_ancienne_fermeture', 'Supprimez d’abord le fichier wp-content/mu-plugins/en-construction.php du serveur : il garde le site fermé.', array( 'status' => 409 ) );
			}
			update_option( 'sueb_site_ferme', $ferme ? '1' : '0', true );
			return array( 'ferme' => sueb_site_ferme() );
		},
	) );
} );
