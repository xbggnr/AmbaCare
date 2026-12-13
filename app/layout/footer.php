<?php $layoutMode = $layoutMode ?? 'app'; ?>
<?php if ($layoutMode === 'public'): ?>
</main>
<footer class="akucare-public-footer py-3 mt-4">
    <div class="container small d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><?= e(APP_NAME) ?> · <?= e(APP_TAGLINE) ?></span>
        <span class="opacity-75">Sistem Informasi Manajemen Klinik</span>
    </div>
</footer>
<?php elseif ($layoutMode === 'auth'): ?>
</main>
<?php else: ?>
        </main>
    </div>
</div>

<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content akucare-card border-0 shadow">
            <div class="modal-header border-0 pb-1">
                <h5 class="modal-title fw-bold text-navy" id="confirmModalLabel">Konfirmasi hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body pt-1">
                <p class="text-muted mb-0" id="confirmModalMessage">Data yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer border-0 pt-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="post" id="confirmModalForm" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Ya, hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
