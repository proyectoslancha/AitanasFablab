<?php
// app/views/store/usuario/registro.php
// This standalone page now auto-opens the auth modal on the "registro" tab.
?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if(typeof openAuthModal === 'function') {
            openAuthModal('registro');
        }
    });
</script>
<div class="row justify-content-center align-items-center min-vh-75 py-5">
    <div class="col-md-6 col-lg-5 col-xl-4 text-center">
        <div class="mb-4">
            <div class="spinner-border text-dark opacity-25" role="status" style="width: 2rem; height: 2rem;"></div>
            <p class="text-muted small mt-3">Abriendo formulario de registro...</p>
        </div>
    </div>
</div>
