<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Detail Buku</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <img src="<?= base_url('assets/img/upload/') . $gambar; ?>" class="img-fluid rounded shadow" alt="<?= $judul; ?>" style="max-height: 400px;">
                        </div>
                        <div class="col-md-8">
                            <table class="table table-striped">
                                <tr>
                                    <th width="30%">Judul Buku</th>
                                    <td><?= $judul; ?></td>
                                </tr>
                                <tr>
                                    <th>Kategori</th>
                                    <td><?= $kategori; ?></td>
                                </tr>
                                <tr>
                                    <th>Pengarang</th>
                                    <td><?= $pengarang; ?></td>
                                </tr>
                                <tr>
                                    <th>Penerbit</th>
                                    <td><?= $penerbit; ?></td>
                                </tr>
                                <tr>
                                    <th>Tahun Terbit</th>
                                    <td><?= substr($tahun, 0, 4); ?></td>
                                </tr>
                                <tr>
                                    <th>ISBN</th>
                                    <td><?= $isbn; ?></td>
                                </tr>
                                <tr>
                                    <th>Stok</th>
                                    <td><?= $stok; ?></td>
                                </tr>
                                <tr>
                                    <th>Dipinjam</th>
                                    <td><?= $dipinjam; ?></td>
                                </tr>
                                <tr>
                                    <th>Di-Booking</th>
                                    <td><?= $dibooking; ?></td>
                                </tr>
                            </table>
                            <div class="mt-4 text-right">
                                <a class="btn btn-outline-primary" href="<?= base_url('booking/tambahBooking/' . $id); ?>">
                                    <i class="fas fa-shopping-cart"></i> Booking
                                </a>
                                <a class="btn btn-outline-secondary" href="<?= base_url(); ?>">
                                    <i class="fas fa-reply"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>