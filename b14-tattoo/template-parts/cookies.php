<?php defined( 'ABSPATH' ) || exit; ?>
<div class="cookie" id="cookie-banner" role="dialog" aria-modal="false" aria-labelledby="cookie-title" hidden>
	<div class="cookie__body">
		<h2 id="cookie-title">Cookies</h2>
		<p><?php echo esc_html( (string) b14_opt( 'cookies_texto' ) ); ?>
			<?php if ( b14_legal_url( 'cookies' ) ) : ?><a href="<?php echo esc_url( b14_legal_url( 'cookies' ) ); ?>">Más información</a><?php endif; ?></p>
		<div class="cookie__prefs" id="cookie-prefs" hidden>
			<label class="check"><input type="checkbox" checked disabled> <span>Imprescindibles (siempre activas)</span></label>
			<label class="check"><input type="checkbox" id="cookie-analytics"> <span>Medición anónima de visitas</span></label>
		</div>
	</div>
	<div class="cookie__actions">
		<button type="button" class="btn btn--sm btn--ghost" data-cookie="reject">Rechazar</button>
		<button type="button" class="btn btn--sm btn--ghost" data-cookie="config" aria-expanded="false" aria-controls="cookie-prefs">Configurar</button>
		<button type="button" class="btn btn--sm btn--ghost" data-cookie="save" hidden>Guardar</button>
		<button type="button" class="btn btn--sm btn--ghost" data-cookie="accept">Aceptar</button>
	</div>
</div>
