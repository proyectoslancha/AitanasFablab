<?php
// app/views/store/usuario/login.php
// This standalone page now redirects to home with ?auth=login
// The modal will auto-open via JS based on that query param.
// Keeping a minimal fallback for direct navigation / SEO.
?>
<script>
    // Open the auth modal on this page if it exists (it always should, since header includes it)
    document.addEventListener('DOMContentLoaded', function() {
        if(typeof openAuthModal === 'function') {
            openAuthModal('login');
        }
    });
</script>
<!-- Minimal visible content for SEO and no-JS fallback -->
<div class="row justify-content-center align-items-center min-vh-75 py-5">
    <div class="col-md-6 col-lg-5 col-xl-4 text-center">
        <div class="mb-4">
            <div class="spinner-border text-dark opacity-25" role="status" style="width: 2rem; height: 2rem;"></div>
            <p class="text-muted small mt-3">Abriendo acceso seguro...</p>
        </div>
    </div>
</div>
