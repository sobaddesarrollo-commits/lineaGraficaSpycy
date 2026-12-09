<?php
/**
 * Formulario de reserva. $args['variant'] = 'short' (portada) | 'full' (página de reserva).
 */
defined( 'ABSPATH' ) || exit;
$full     = isset( $args['variant'] ) && 'full' === $args['variant'];
$opts     = b14_form_options();
$estilos  = b14_estilos_query();
$artistas = b14_artistas_query();
$sel_est  = isset( $_GET['estilo'] ) ? absint( $_GET['estilo'] ) : 0;   // phpcs:ignore WordPress.Security.NonceVerification
$sel_art  = isset( $_GET['artista'] ) ? absint( $_GET['artista'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
$status   = isset( $_GET['reserva'] ) ? sanitize_key( wp_unslash( $_GET['reserva'] ) ) : ''; // phpcs:ignore
$motivo   = isset( $_GET['motivo'] ) ? sanitize_key( wp_unslash( $_GET['motivo'] ) ) : '';   // phpcs:ignore
$resumen  = array();
if ( 'ok' === $status && isset( $_GET['r'] ) ) { // phpcs:ignore
	$resumen = get_transient( 'b14_r_' . sanitize_key( wp_unslash( $_GET['r'] ) ) ); // phpcs:ignore
}
$uid  = $full ? 'f' : 's';
$edad = (string) b14_opt( 'edad_minima' );
$priv = b14_legal_url( 'privacidad' );
?>
<div class="form-wrap">
	<?php if ( 'ok' === $status ) : ?>
		<div class="notice notice--ok" role="status" tabindex="-1" data-autofocus>
			<h3>¡Listo<?php echo ! empty( $resumen['nombre'] ) ? ', ' . esc_html( strtok( $resumen['nombre'], ' ' ) ) : ''; ?>! Recibimos tu solicitud</h3>
			<p>Te escribiremos pronto para afinar tu idea. <?php echo esc_html( (string) b14_get( 'respuesta_texto', b14_page_id( 'contacto' ), 'page-contacto.php' ) ); ?></p>
			<p>¿Quieres adelantar? Escríbenos ahora:</p>
			<p><a class="btn" href="<?php echo esc_url( b14_wa_url( 'Hola B14, acabo de enviar el formulario de reserva' . ( ! empty( $resumen['nombre'] ) ? '. Soy ' . $resumen['nombre'] : '' ) . '.' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b14_icon( 'whatsapp', 18 ); // phpcs:ignore ?> Escribir por WhatsApp</a></p>
		</div>
	<?php else : ?>
		<?php if ( 'error' === $status ) : ?>
			<div class="notice notice--err" role="alert" tabindex="-1" data-autofocus><p><?php echo esc_html( b14_error_message( $motivo ) ); ?></p></div>
		<?php endif; ?>

		<form class="form form--<?php echo $full ? 'full' : 'short'; ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-b14-form>
			<input type="hidden" name="action" value="b14_reserva">
			<input type="hidden" name="b14_back" value="<?php echo esc_url( get_permalink( b14_current_id() ) ?: home_url( '/' ) ); ?>">
			<input type="hidden" name="b14_t" value="<?php echo esc_attr( b14_form_stamp() ); ?>">
			<?php wp_nonce_field( 'b14_reserva', 'b14_nonce', false ); ?>
			<div class="hp" aria-hidden="true"><label>No rellenes este campo <input type="text" name="b14_web" tabindex="-1" autocomplete="off"></label></div>

			<div class="grid grid--2">
				<div class="field">
					<label for="<?php echo $uid; ?>-nombre">Nombre *</label>
					<input id="<?php echo $uid; ?>-nombre" name="nombre" type="text" required autocomplete="name" maxlength="80">
				</div>
				<div class="field">
					<label for="<?php echo $uid; ?>-tel">WhatsApp *</label>
					<input id="<?php echo $uid; ?>-tel" name="telefono" type="tel" required autocomplete="tel" inputmode="tel" placeholder="+593 99 123 4567" maxlength="25">
				</div>
			</div>
			<div class="field">
				<label for="<?php echo $uid; ?>-email">Correo electrónico *</label>
				<input id="<?php echo $uid; ?>-email" name="email" type="email" required autocomplete="email" spellcheck="false" maxlength="120">
			</div>

			<div class="grid grid--2">
				<div class="field">
					<label for="<?php echo $uid; ?>-estilo">Estilo <span class="opt">(opcional)</span></label>
					<select id="<?php echo $uid; ?>-estilo" name="estilo">
						<option value="">Aún no lo sé</option>
						<?php foreach ( $estilos as $e ) : ?><option value="<?php echo (int) $e->ID; ?>"<?php selected( $sel_est, $e->ID ); ?>><?php echo esc_html( $e->post_title ); ?></option><?php endforeach; ?>
					</select>
				</div>
				<?php if ( $full ) : ?>
				<div class="field">
					<label for="<?php echo $uid; ?>-artista">Artista <span class="opt">(opcional)</span></label>
					<select id="<?php echo $uid; ?>-artista" name="artista">
						<option value="">Sin preferencia</option>
						<?php foreach ( $artistas as $a ) : ?><option value="<?php echo (int) $a->ID; ?>"<?php selected( $sel_art, $a->ID ); ?>><?php echo esc_html( $a->post_title ); ?></option><?php endforeach; ?>
					</select>
				</div>
				<?php endif; ?>
			</div>

			<?php if ( $full ) : ?>
			<div class="grid grid--2">
				<div class="field">
					<label for="f-zona">Zona del cuerpo <span class="opt">(opcional)</span></label>
					<select id="f-zona" name="zona"><option value="">Elige una zona</option><?php foreach ( $opts['zona'] as $o ) : ?><option><?php echo esc_html( $o ); ?></option><?php endforeach; ?></select>
				</div>
				<div class="field">
					<label for="f-tamano">Tamaño aproximado <span class="opt">(opcional)</span></label>
					<select id="f-tamano" name="tamano"><option value="">Elige un tamaño</option><?php foreach ( $opts['tamano'] as $o ) : ?><option><?php echo esc_html( $o ); ?></option><?php endforeach; ?></select>
				</div>
			</div>
			<div class="grid grid--2">
				<div class="field">
					<label for="f-primer">¿Es tu primer tatuaje? <span class="opt">(opcional)</span></label>
					<select id="f-primer" name="primer"><option value="">Elige una opción</option><?php foreach ( $opts['primer'] as $o ) : ?><option><?php echo esc_html( $o ); ?></option><?php endforeach; ?></select>
				</div>
				<div class="field">
					<label for="f-fecha">Fecha o época preferida <span class="opt">(opcional)</span></label>
					<input id="f-fecha" name="fecha" type="text" maxlength="60" placeholder="Ej.: fines de enero, entre semana…">
				</div>
			</div>
			<?php endif; ?>

			<div class="field">
				<label for="<?php echo $uid; ?>-idea">Cuéntanos tu idea <span class="opt">(opcional)</span></label>
				<textarea id="<?php echo $uid; ?>-idea" name="idea" rows="<?php echo $full ? 5 : 3; ?>" maxlength="1500" placeholder="Qué quieres tatuarte, qué significa, referencias que te gusten…"></textarea>
			</div>

			<div class="consents">
				<label class="check"><input type="checkbox" name="consent_privacidad" value="1" required>
					<span>He leído y acepto la <?php echo $priv ? '<a href="' . esc_url( $priv ) . '" target="_blank" rel="noopener">política de privacidad</a>' : 'política de privacidad'; ?> y que usen mis datos para responder esta solicitud. *</span></label>
				<label class="check"><input type="checkbox" name="consent_edad" value="1" required>
					<span>Confirmo que soy mayor de <?php echo esc_html( $edad ); ?> años. *</span></label>
				<label class="check"><input type="checkbox" name="consent_marketing" value="1">
					<span>Quiero recibir novedades y promociones (opcional).</span></label>
			</div>

			<button class="btn btn--block" type="submit"><?php echo $full ? 'Enviar solicitud de cita' : 'Reservar'; ?></button>
			<p class="form__note">Tus datos solo se usan para atender tu solicitud. Responsable y derechos en la política de privacidad.</p>
		</form>
	<?php endif; ?>
</div>
