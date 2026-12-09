<?php defined( 'ABSPATH' ) || exit; ?>
</main>

<footer class="site-footer">
	<div class="wrap footer__grid">
		<div class="footer__brand">
			<p class="footer__logo"><span class="brand__mark" translate="no">B14</span> <span class="brand__sub">Tattoo Studio</span></p>
			<p><?php echo esc_html( (string) b14_opt( 'footer_texto' ) ); ?></p>
			<?php if ( b14_social() ) : ?>
				<ul class="social" aria-label="Redes sociales">
					<?php foreach ( b14_social() as $k => $s ) : ?>
						<li><a href="<?php echo esc_url( $s[1] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $s[0] ); ?> (se abre en otra pestaña)"><?php echo b14_icon( $k, 22 ); // phpcs:ignore ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div>
			<h2 class="footer__h">Explora</h2>
			<ul class="footer__list">
				<?php foreach ( b14_nav_items() as $it ) : ?>
					<li><a href="<?php echo esc_url( $it[1] ); ?>"><?php echo esc_html( $it[0] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<h2 class="footer__h">Contacto</h2>
			<ul class="footer__list">
				<li><a href="<?php echo esc_url( b14_wa_url() ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp <?php echo esc_html( (string) b14_opt( 'telefono_visible' ) ); ?></a></li>
				<li><?php echo esc_html( (string) b14_opt( 'direccion' ) ); ?></li>
			</ul>
		</div>

		<div>
			<h2 class="footer__h">Horario</h2>
			<ul class="footer__list">
				<?php foreach ( b14_pairs( b14_opt( 'horario' ) ) as $h ) : ?>
					<li><?php echo esc_html( $h[0] ); ?><?php echo $h[1] ? ': ' . esc_html( $h[1] ) : ''; ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>

	<div class="wrap footer__legal">
		<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( (string) b14_opt( 'nombre' ) ); ?>. Todos los derechos reservados.</p>
		<ul>
			<?php foreach ( b14_legal_pages() as $p ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></li>
			<?php endforeach; ?>
			<li><button type="button" class="linklike" data-cookie-open>Cookies</button></li>
		</ul>
	</div>
</footer>

<?php get_template_part( 'template-parts/wa-float' ); ?>
<?php get_template_part( 'template-parts/cookies' ); ?>
<?php wp_footer(); ?>
</body>
</html>
