<?= $this->session->flashdata('pesan'); ?>

<div class="container-fluid" style="padding: 25px;">
    <div class="row">
        <?php foreach ($buku as $b) : ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="text-center p-3">
                        <img src="<?= base_url('assets/img/upload/') . $b->image; ?>" class="card-img-top" alt="<?= $b->judul_buku; ?>" style="max-height: 200px; width: auto; object-fit: contain;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-truncate" title="<?= $b->judul_buku; ?>"><?= $b->judul_buku; ?></h5>
                        <p class="card-text text-muted mb-1">
                            <small><b>Pengarang:</b> <?= $b->pengarang; ?></small><br>
                            <small><b>Penerbit:</b> <?= $b->penerbit; ?></small><br>
                            <small><b>Tahun:</b> <?= substr($b->tahun_terbit, 0, 4); ?></small>
                        </p>
                        <div class="mt-auto pt-3">
                            <?php if ($b->stok < 1) : ?>
                                <button class="btn btn-sm btn-outline-secondary disabled w-100 mb-2">
                                    <i class="fas fa-shopping-cart"></i> Stok Habis
                                </button>
                            <?php else : ?>
                                <a class="btn btn-sm btn-outline-primary w-100 mb-2" href="<?= base_url('booking/tambahBooking/' . $b->id); ?>">
                                    <i class="fas fa-shopping-cart"></i> Booking
                                </a>
                            <?php endif; ?>
                            <a class="btn btn-sm btn-outline-warning w-100" href="<?= base_url('home/detailBuku/' . $b->id); ?>">
                                <i class="fas fa-search"></i> Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>