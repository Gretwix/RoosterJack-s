<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<?php astra_content_bottom(); ?>
	</div> <!-- ast-container -->
	</div><!-- #content -->
	<footer style="background:#1a1a2e; color:#a0aec0; padding:2.5rem 1rem; text-align:center;">
		<div style="max-width:1200px; margin:0 auto; display:flex; flex-direction:column; align-items:center; gap:1.5rem;">

			<!-- Enlaces legales -->
			<nav aria-label="Legal">
				<ul style="list-style:none; margin:0; padding:0; display:flex; flex-wrap:wrap; justify-content:center; gap:0.25rem 1.5rem;">
					<li><a href="/aviso-legal" style="color:#a0aec0; text-decoration:none; font-size:0.85rem;">Aviso legal</a></li>
					<li><a href="/politica-de-privacidad" style="color:#a0aec0; text-decoration:none; font-size:0.85rem;">Política de privacidad</a></li>
					<li><a href="/politica-de-cookies" style="color:#a0aec0; text-decoration:none; font-size:0.85rem;">Política de cookies</a></li>
					<li><a href="/terminos-y-condiciones" style="color:#a0aec0; text-decoration:none; font-size:0.85rem;">Términos y condiciones</a></li>
				</ul>
			</nav>

			<!-- Iconos de redes sociales -->
			<ul style="list-style:none; margin:0; padding:0; display:flex; gap:1rem;" aria-label="Redes sociales">
				<li>
					<a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
					   style="display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:50%; border:1px solid #2d3748; color:#a0aec0; text-decoration:none;">
						<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
					</a>
				</li>
				<li>
					<a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
					   style="display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:50%; border:1px solid #2d3748; color:#a0aec0; text-decoration:none;">
						<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
					</a>
				</li>
				<li>
					<a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)"
					   style="display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:50%; border:1px solid #2d3748; color:#a0aec0; text-decoration:none;">
						<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
					</a>
				</li>
				<li>
					<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
					   style="display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:50%; border:1px solid #2d3748; color:#a0aec0; text-decoration:none;">
						<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
					</a>
				</li>
			</ul>

			<p style="margin:0; font-size:0.8rem; color:#718096;">
				&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Todos los derechos reservados.
			</p>

		</div>
	</footer>
	
<?php
	
	astra_content_after();

	astra_footer_before();

	

	astra_footer_after();
?>
	</div><!-- #page -->
<?php
	astra_body_bottom();
	wp_footer();
?>
	</body>
</html>
