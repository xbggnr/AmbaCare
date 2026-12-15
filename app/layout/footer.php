<?php $layoutMode = $layoutMode ?? 'app'; ?>
<?php if ($layoutMode === 'public'): ?>
</main>
<footer class="ambacare-public-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-2"><span class="brand-mark brand-mark-sm">+</span><strong class="fs-5" style="font-family:'Plus Jakarta Sans',sans-serif">AmbaCare</strong></div>
                <p class="small opacity-75 mb-0" style="max-width:340px">Sistem informasi manajemen klinik untuk pendaftaran, jadwal praktik, dan rekam kunjungan pasien.</p>
            </div>
            <div class="col-6 col-md-3"><h6 class="mb-3">Menu</h6><div class="d-flex flex-column gap-2 small"><a href="#layanan">Layanan</a><a href="#jadwal">Jadwal praktik</a><a href="#darurat">Darurat</a></div></div>
            <div class="col-6 col-md-4"><h6 class="mb-3">Darurat</h6><div class="d-flex flex-column gap-2 small"><a href="tel:119"><i class="bi bi-telephone me-1"></i>Medis · 119</a><a href="tel:112"><i class="bi bi-telephone me-1"></i>Darurat · 112</a></div></div>
        </div>
        <div class="footer-bottom small d-flex flex-wrap justify-content-between gap-2 opacity-75"><span>&copy; 2026 AmbaCare</span><span>Sistem Informasi Manajemen Klinik</span></div>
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
        <div class="modal-content ambacare-card border-0 shadow">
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
