<?php
/* Photo panel shared by the sign-in screens. */
$img = $this->request->webroot . 'dist/img/login-';
?>
<aside class="auth-visual" aria-hidden="true">
	<picture>
		<source type="image/webp" srcset="<?php echo $img; ?>640.webp 640w, <?php echo $img; ?>1100.webp 1100w" sizes="(max-width: 991px) 100vw, 55vw">
		<img class="bg" src="<?php echo $img; ?>1100.jpg" srcset="<?php echo $img; ?>640.jpg 640w, <?php echo $img; ?>1100.jpg 1100w" sizes="(max-width: 991px) 100vw, 55vw" alt="" fetchpriority="high" decoding="async">
	</picture>
	<div class="auth-visual__logo"><img src="<?php echo $this->request->webroot; ?>img/svg/akdital-logo-dark.svg" alt="" width="169" height="44"></div>
	<div class="auth-visual__copy">
		<h2>Les déplacements et la logistique des équipes Akdital, au même endroit.</h2>
		<p>Demandez un billet ou un hôtel, suivez son traitement et retrouvez vos documents de mission.</p>
		<ul class="auth-modules">
			<li><?php echo $this->Icon->svg('plane'); ?> Billets d’avion</li>
			<li><?php echo $this->Icon->svg('bed-double'); ?> Hôtels conventionnés</li>
			<li><?php echo $this->Icon->svg('car'); ?> Parc automobile</li>
			<li><?php echo $this->Icon->svg('building-2'); ?> Appartements</li>
		</ul>
	</div>
</aside>
