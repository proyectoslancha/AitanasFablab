    <!-- ── Footer note ── -->
    <p class="auth-page-footer">
        <a href="<?=base_url?>"><i class="bi bi-arrow-left me-1"></i>Volver al inicio</a>
        &nbsp;·&nbsp;
        <?= htmlspecialchars($empresa_auth->nombre_empresa ?? 'Aitanas Fablab') ?> &copy; <?= date('Y') ?>
        &nbsp;·&nbsp;
        <a href="<?=base_url?>storecontact/index">Privacidad</a>
    </p>
</div><!-- /.auth-page-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
