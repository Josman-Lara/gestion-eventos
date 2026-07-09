<div class="row justify-content-center g-4 align-items-center">
    <div class="col-lg-5">
        <div class="card p-4 hero-card">
            <h2 class="mb-3">Administra tus eventos de forma sencilla</h2>
            <p class="mb-0">Tu sistema para registrar, controlar y organizar los eventos de manera profesional. Crea, edita y supervisa cada actividad desde un solo lugar.</p>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4">
            <h2 class="mb-3">Iniciar sesión</h2>
            <p class="text-muted small mb-3">Máximo 3 intentos fallidos. Si superas ese límite, el acceso se bloqueará durante 5 minutos.</p>
            <form id="loginForm" method="post" action="index.php?controller=auth&action=login">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Ingresar</button>
            </form>
            <div id="loginMessage" class="mt-3"></div>
            <p class="mt-3 mb-0">¿No tienes cuenta? <a href="index.php?controller=auth&action=register">Regístrate</a></p>
        </div>
    </div>
</div>

<script>
$(function () {
    $('#loginForm').on('submit', function (event) {
        event.preventDefault();
        const $form = $(this);
        const $message = $('#loginMessage');

        $message.removeClass('text-danger text-success').addClass('text-muted').html('Iniciando sesión...');

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            dataType: 'json',
            data: $form.serialize(),
            success: function (response) {
                if (response.success) {
                    $message.removeClass('text-muted text-danger').addClass('text-success').text(response.message || 'Inicio de sesión correcto');
                    window.location.href = response.redirect || 'index.php?controller=events';
                } else {
                    $message.removeClass('text-muted text-success').addClass('text-danger').text(response.message || 'No se pudo iniciar sesión');
                }
            },
            error: function () {
                $message.removeClass('text-muted text-success').addClass('text-danger').text('No se pudo completar la solicitud');
            }
        });
    });
});
</script>
