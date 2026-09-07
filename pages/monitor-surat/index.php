<?php
$css = 'css.php';
$hariIni = new DateTime();
function hariIndo($hariInggris)
{
    switch ($hariInggris) {
        case 'Sunday':
            return 'Minggu';
        case 'Monday':
            return 'Senin';
        case 'Tuesday':
            return 'Selasa';
        case 'Wednesday':
            return 'Rabu';
        case 'Thursday':
            return 'Kamis';
        case 'Friday':
            return 'Jumat';
        case 'Saturday':
            return 'Sabtu';
        default:
            return 'hari tidak valid';
    }
}
$list_type_antrian = (!empty($data['list_type_antrian'])) ? json_decode($data['list_type_antrian'], true) : [];
$surat_queue = null;
foreach ($list_type_antrian as $lta) {
    if (stripos($lta['type_antrian'], 'SURAT') !== false) {
        $surat_queue = $lta;
        break;
    }
}
?>

<?php if ($surat_queue === null) : ?>
    <main class="flex-shrink-0 d-flex align-items-center justify-content-center" style="min-height: 80vh;">
        <div class="container text-center">
            <div class="alert alert-warning border border-warning shadow-sm p-5" role="alert">
                <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                <h3 class="fw-bold mt-3 text-warning">TIPE ANTRIAN "SURAT" BELUM DIKONFIGURASI</h3>
                <p class="fs-5 text-dark mt-2">
                    Monitor ini dirancang khusus untuk pemanggilan <strong>Antrian Surat</strong>.<br>
                    Silakan tambahkan tipe antrian baru dengan nama mengandung kata <strong>"SURAT"</strong> (misalnya: <code>ANTRIAN SURAT</code> atau <code>SURAT</code>) di menu pengaturan.
                </p>
                <a href="index.php?pages=setting" class="btn btn-warning fw-bold px-4 py-2 mt-3 text-white">
                    <i class="bi bi-gear-fill me-2"></i> Ke Pengaturan
                </a>
            </div>
        </div>
    </main>
<?php else : ?>
    <main class="flex-shrink-0">
        <div class="d-flex justify-content-between align-items-center px-3" style="height: 10vh; background-color:<?= $data['warna_secondary'] ? $data['warna_secondary'] : '#6B5935' ?>;">
            <img class="img-fluid d-block" src="<?= $data['logo'] && file_exists('assets/img/' . $data['logo']) ? 'assets/img/' . $data['logo'] : 'assets/img/default.png' ?>" alt="Image" class="mr-3" style="max-width: 50px;">
            <div class="text-white text-center">
                <h3 class="nama-instansi fw-bold"><?= $data['nama_instansi'] ? $data['nama_instansi'] : ''; ?></h3>
                <p class="fw-lighter lh-1 m-1">
                    <?= $data['alamat'] ? $data['alamat'] : ''; ?>
                    <br>
                    Tlp. <?= $data['telpon'] ? $data['telpon'] : ''; ?>, Email. <?= $data['email'] ? $data['email'] : ''; ?>
                </p>
            </div>
            <div style="color:<?= $data['warna_text'] ? $data['warna_text'] : '#fff' ?> ">
                <i class="bi bi-calendar2-check"></i>
                <span id="date"><?= hariIndo(date('l')) . ", " . strftime('%d %B %Y', $hariIni->getTimestamp()); ?></span>
                <br>
                <i class="bi bi-clock-history"></i>
                <span id="time"></span>
            </div>
        </div>
        <div class="d-flex justify-content-between mx-1 mt-1" style="height: 45vh;">
            <div class="col-md-6 p-1" style="height: 45vh;">
                <iframe class="rounded embed-responsive-item" style="width: 100%; height: 45vh;" allow="autoplay" src="https://www.youtube.com/embed/<?= $data['youtube_id'] ? $data['youtube_id'] : ''; ?>?rel=0&modestbranding=1&autohide=1&mute=0&showinfo=0&controls=1&loop=1&autoplay=1&playlist=<?= $data['youtube_id'] ? $data['youtube_id'] : ''; ?>">
                </iframe>
            </div>
            <div class="col-md-6 p-1" style="color:<?= $data['warna_text'] ? $data['warna_text'] : '#fff' ?>; height: 45vh;">
                <div class="card text-center text-white" style="height: 45vh; background-color: #0A7525;">
                    <h2 class="card-header fw-bold">NOMOR ANTRIAN SURAT SEKARANG</h2>
                    <div class="card-body text-center d-flex justify-content-center align-items-center">
                        <h1 id="antrian-sekarang" class="text-center fw-bold py-0" style="font-size: 150px;">-</h1>
                    </div>
                    <h1 class="card-footer namaLoketMonitor fw-bold" style="font-size: 50px;">-</h1>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center px-1 gap-2" style="height: 35vh; margin-top: 12px;">
            <!-- Antrian Sekarang -->
            <div class="card text-center text-white" style="width: 100%; height: 35vh; background-color: #16537e; border: none; border-radius: 8px;">
                <h2 class="card-header fw-bold border-bottom border-light border-opacity-10 py-3" style="font-size: 1.8rem; letter-spacing: 1px; background-color: rgba(0, 0, 0, .0) !important;">
                    <?= $surat_queue['type_antrian']; ?>
                </h2>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <h1 id="code-antrian-<?= strtolower($surat_queue['code_antrian']) ?>" class="text-center fw-bold m-0" style="font-size: 150px;">-</h1>
                </div>
            </div>
            <!-- 3 Antrian Berikutnya -->
            <div class="card text-center text-white" style="width: 100%; height: 35vh; background-color: #0d3b66; border: none; border-radius: 8px;">
                <h2 class="card-header fw-bold border-bottom border-light border-opacity-10 py-3" style="font-size: 1.8rem; letter-spacing: 1px; background-color: rgba(0, 0, 0, .0) !important;">
                    ANTRIAN BERIKUTNYA
                </h2>
                <div class="card-body d-flex flex-row justify-content-around align-items-center px-3" id="next-queues-container">
                    <h1 class="text-white-50 fw-bold m-0">-</h1>
                </div>
            </div>
        </div>
    </main>
    <audio id="tingtung" src="assets/audio/tingtung.mp3"></audio>
    <?php $js = 'js.php'; ?>
<?php endif; ?>
