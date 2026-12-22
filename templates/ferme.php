<?php
/**
 * Page d'attente montrée aux visiteurs quand le site est fermé (inc/ouverture.php). Autonome : ni en-tête,
 * ni pied, ni styles du site.
 *
 * @package Site_UEB
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Université d’Ebolowa : site bientôt en ligne</title>
<style>
@font-face { font-family: Oswald; src: url(<?php echo esc_url( SUEB_URI . '/assets/fonts/oswald-normal-latin.woff2' ); ?>) format("woff2"); font-display: swap; }
@font-face { font-family: "Libre Franklin"; src: url(<?php echo esc_url( SUEB_URI . '/assets/fonts/libre-franklin-normal-latin.woff2' ); ?>) format("woff2"); font-display: swap; }
* { box-sizing: border-box; }
body {
	display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0;
	padding: 24px 16px; background: #f4f7f3; color: #15231b;
	font: 17px/1.6 "Libre Franklin", system-ui, sans-serif; text-align: center;
}
main { max-width: 34rem; }
img { width: 112px; height: auto; margin-bottom: 28px; }
h1 { margin: 0 0 6px; font: 600 clamp(1.7rem, 5vw, 2.4rem)/1.15 Oswald, sans-serif; text-transform: uppercase; letter-spacing: .02em; }
.filet { width: 64px; height: 4px; margin: 22px auto; background: linear-gradient(90deg, #2e7d32 50%, #e3a822 50%); border-radius: 2px; }
p { margin: 0 0 12px; color: #4f5d55; }
.petit { font-size: .92rem; }
a { color: #2e7d32; }
</style>
</head>
<body>
<main>
	<img src="<?php echo esc_url( sueb_logo() ); ?>" alt="Logo de l’Université d’Ebolowa">
	<h1>Université d’Ebolowa</h1>
	<div class="filet" aria-hidden="true"></div>
	<p><strong>Notre site est en cours de préparation.</strong><br>Il sera bientôt en ligne.</p>
	<p class="petit" lang="en">Our website is being prepared and will be online soon.</p>
	<p class="petit">Préinscriptions : <a href="https://preinscription.unv-ebolowa.cm">preinscription.unv-ebolowa.cm</a></p>
</main>
</body>
</html>
