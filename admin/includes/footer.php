</main><!-- /.admin-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Sidebar toggle for mobile
document.getElementById('sidebarToggle')?.addEventListener('click', function () {
    document.getElementById('adminSidebar').classList.toggle('open');
});

// Auto-dismiss alerts after 4 seconds
document.querySelectorAll('.alert').forEach(function (el) {
    setTimeout(function () {
        var bsAlert = bootstrap.Alert.getOrCreateInstance(el);
        if (bsAlert) bsAlert.close();
    }, 4000);
});

// Image preview on file input change (single)
document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
        var previewId = this.getAttribute('data-preview');
        var preview = document.getElementById(previewId);
        if (preview && this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) { preview.src = e.target.result; preview.style.display = 'block'; };
            reader.readAsDataURL(this.files[0]);
        }
    });
});

// Multi-file preview helper
function setupMultiPreview(inputId, containerId) {
    var input = document.getElementById(inputId);
    var container = document.getElementById(containerId);
    if (!input || !container) return;
    input.addEventListener('change', function () {
        container.innerHTML = '';
        Array.from(this.files).forEach(function (file) {
            if (!file.type.startsWith('image/')) return;
            var reader = new FileReader();
            reader.onload = function (e) {
                var img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width:72px;height:52px;object-fit:cover;border-radius:3px;border:2px solid #F5A623;flex-shrink:0;';
                container.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
        // Show count label
        var label = document.createElement('small');
        label.style.cssText = 'color:#6E6456;font-size:.75rem;align-self:center;';
        label.textContent = input.files.length + ' file(s) selected';
        container.appendChild(label);
    });
}
setupMultiPreview('mediaFileInput', 'uploadPreviews');
setupMultiPreview('slideImgInput',  'slidePreviews');

// Confirm delete
document.querySelectorAll('.btn-delete-confirm').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
        if (!confirm('Are you sure you want to delete this item? This cannot be undone.')) {
            e.preventDefault();
        }
    });
});
</script>
<?php if (isset($extra_scripts)) echo $extra_scripts; ?>
</body>
</html>

