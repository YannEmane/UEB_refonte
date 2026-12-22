<?php
/**
 * Site institutionnel de l'Université d'Ebolowa.
 *
 * @package Site_UEB
 */

@ini_set('upload_max_size', '128M');
@ini_set('post_max_size', '128M');
@ini_set('max_execution_time', '300');

defined( 'ABSPATH' ) || exit;

define( 'SUEB_VERSION', '0.1.0' );
define( 'SUEB_DIR', get_template_directory() );
define( 'SUEB_URI', get_template_directory_uri() );

require SUEB_DIR . '/inc/config.php';
require SUEB_DIR . '/inc/outils.php';
require SUEB_DIR . '/inc/types.php';
require SUEB_DIR . '/inc/champs.php';
require SUEB_DIR . '/inc/personnaliser.php';
require SUEB_DIR . '/inc/accueil.php';
require SUEB_DIR . '/inc/carte.php';
require SUEB_DIR . '/inc/etablissement.php';
require SUEB_DIR . '/inc/parcours.php';
require SUEB_DIR . '/inc/photos-filieres.php';
require SUEB_DIR . '/inc/roles.php';
require SUEB_DIR . '/inc/admin.php';
require SUEB_DIR . '/inc/visites.php';
require SUEB_DIR . '/inc/tableau-de-bord.php';
require SUEB_DIR . '/inc/protection.php';
require SUEB_DIR . '/inc/ouverture.php';
require SUEB_DIR . '/inc/connexion-wp.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'post-formats', array( 'video', 'audio' ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_image_size( 'sueb-portrait', 600, 750, true );
	add_image_size( 'sueb-carte', 960, 640, true );
	add_image_size( 'sueb-banniere', 1400, 940, true );
	register_nav_menus( array(
		'principal' => 'Menu principal',
		'pied'      => 'Pied de page',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	/* La version suit la date du fichier : le navigateur recharge dès qu'il change. */
	$v = function ( $fichier ) {
		return SUEB_VERSION . '.' . ( @filemtime( SUEB_DIR . '/assets/' . $fichier ) ?: 0 );
	};
	wp_enqueue_style( 'sueb-polices', SUEB_URI . '/assets/css/polices.css', array(), $v( 'css/polices.css' ) );
	wp_enqueue_style( 'sueb-site', SUEB_URI . '/assets/css/site.css', array( 'sueb-polices' ), $v( 'css/site.css' ) );
	wp_enqueue_script( 'sueb-site', SUEB_URI . '/assets/js/site.js', array(), $v( 'js/site.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

/* Les polices sont chargées en priorité : pas de saut du titre au chargement. */
add_action( 'wp_head', function () {
	/* Arrivée par une transition de page (carte d'actualité vers l'article) : l'image arrive par la transition, sans son propre rideau. */
	echo "<script>document.documentElement.classList.add('js');addEventListener('pagereveal',function(e){if(e.viewTransition)document.documentElement.classList.add('vt-arrivee')})</script>\n";
	foreach ( array( 'oswald-normal-latin', 'libre-franklin-normal-latin' ) as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( SUEB_URI . '/assets/fonts/' . $f . '.woff2' ) );
	}
}, 1 );
/* Une page de catégorie renvoie à la page Actualités, filtrée sur cette rubrique. */
add_action( 'template_redirect', function () {
	if ( is_category() ) {
		wp_safe_redirect( add_query_arg( 'rubrique', get_queried_object()->slug, sueb_url_actualites() ) );
		exit;
	}
} );

/**
 * Retourne l'URL de l'image d'un article,
 * ou l'image par défaut de l'UEB s'il n'en a pas.
 */
function ueb_thumbnail_url( $post_id = null, $size = 'large' ) {
    $post_id = $post_id ?: get_the_ID();
    if ( has_post_thumbnail( $post_id ) ) {
        return get_the_post_thumbnail_url( $post_id, $size );
    }
    return get_template_directory_uri() . '/assets/images/ueb-article-par-defaut.jpg';
}