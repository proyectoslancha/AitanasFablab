    </div> <!-- /.container-fluid from admin_header -->
</div> <!-- /.main-content-area from admin_header -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
/** Global image preview — works for any admin upload zone.
 *  Usage: <input type="file" onchange="adminImgPreview(this, 'myPreviewId')">
 *  Needs: <div class="img-preview-box" id="myPreviewId">...</div>
 */
function adminImgPreview(input, boxId) {
    if (!input.files || !input.files[0]) return;
    const box = document.getElementById(boxId);
    if (!box) return;
    const reader = new FileReader();
    reader.onload = e => {
        box.innerHTML = `<img src="${e.target.result}" style="width:100%;height:180px;object-fit:cover;border-radius:10px;" alt="preview">
            <button type="button" onclick="clearImgPreview('${boxId}', this.closest('form').querySelector('[data-preview-box=${boxId}]'))"
                class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle" style="width:28px;height:28px;padding:0;">
                <i class="bi bi-x"></i></button>`;
        box.style.position = 'relative';
    };
    reader.readAsDataURL(input.files[0]);
}

// Drag-and-drop visual feedback for .img-upload-zone
document.querySelectorAll('.img-upload-zone').forEach(zone => {
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
    zone.addEventListener('drop', e => { e.preventDefault(); zone.classList.remove('drag-over'); });
});
</script>
</body>
</html>
