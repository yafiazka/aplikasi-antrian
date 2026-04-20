<?php
$list_type_antrian = json_decode($data['list_type_antrian'], true);
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-color: <?= $data['warna_primary'] ? $data['warna_primary'] : '#6B5935' ?>;
        --secondary-color: #8D774D;
        --accent-color: #33b249;
        --bg-header: var(--primary-color);
        --bg-page: #f0f2f5;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-page);
        color: #1e293b;
    }

    .header-premium {
        background: var(--bg-header);
        color: white;
        padding: 2.5rem 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 3rem;
    }

    .glass-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }

    .card-header-badge {
        background: var(--primary-color);
        color: #ffffff;
        padding: 0.85rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 900;
        font-size: 1.40rem;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 2rem;
        width: 100%;
        justify-content: center;
        text-transform: uppercase;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .queue-number-display {
        font-size: clamp(3.5rem, 12vw, 6rem);
        font-weight: 800;
        color: var(--accent-color);
        line-height: 1;
        margin: 1.5rem 0;
        font-variant-numeric: tabular-nums;
        text-shadow: none;
    }

    .btn-premium {
        background: var(--accent-color);
        color: white;
        border: none;
        padding: 1.25rem 2rem;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        transition: background 0.2s ease;
        width: 100%;
    }

    .btn-premium:hover {
        background: #2a923c;
        color: white;
    }

    .instansi-logo {
        max-width: 90px;
    }

    .subtitle {
        opacity: 0.85;
        font-weight: 400;
    }

    .antrian-container {
        padding: 2rem 1.5rem;
        background: #f8fafc;
        border-radius: 0.75rem;
        margin-bottom: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        border: 1px solid #edf2f7;
    }
</style>

<main class="flex-shrink-0" style="min-height: 100vh !important;">
    <div class="header-premium">
        <div class="container text-center">
            <div class="row align-items-center">
                <div class="col-md-2 d-none d-md-block">
                    <img class="img-fluid instansi-logo mx-auto d-block" src="<?= $data['logo'] && file_exists('assets/img/' . $data['logo']) ? 'assets/img/' . $data['logo'] : 'assets/img/default.png' ?>" alt="Logo">
                </div>
                <div class="col-md-8">
                    <h1 class="display-5 fw-bold mb-1"><?= $data['nama_instansi'] ?? 'Antrian'; ?></h1>
                    <p class="subtitle mb-1 fs-5"><?= $data['alamat'] ?? ''; ?></p>
                    <div class="d-flex justify-content-center gap-3 mt-3 opacity-75 small">
                        <?php if ($data['telpon']) : ?>
                            <span><i class="bi-telephone-fill me-1"></i> <?= $data['telpon'] ?></span>
                        <?php endif; ?>
                        <?php if ($data['email']) : ?>
                            <span><i class="bi-envelope-fill me-1"></i> <?= $data['email'] ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-2"></div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-4 justify-content-center">
            <?php if (count($list_type_antrian) > 0) : ?>
                <?php foreach ($list_type_antrian as $lta) : ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="glass-card p-4 shadow-sm text-center">
                            <div class="d-flex justify-content-center">
                                <span class="card-header-badge">
                                    <i class="bi bi-people-fill"></i>
                                    ANTRIAN <?= strtoupper($lta['type_antrian']); ?>
                                </span>
                            </div>
                            
                            <div class="antrian-container">
                                <small class="text-muted text-uppercase tracking-wider fw-semibold">Nomor Terkini</small>
                                <h1 id="antrian-<?= $lta['code_antrian'] ?>" class="queue-number-display">---</h1>
                            </div>

                            <a id="insert-<?= $lta['code_antrian'] ?>" 
                               data-code_antrian="<?= $lta['code_antrian']; ?>" 
                               data-type_antrian="<?= $lta['type_antrian']; ?>" 
                               href="javascript:void(0)" 
                               class="btn-premium">
                                <i class="bi-person-plus-fill fs-4"></i> AMBIL NOMOR
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12 text-center py-5 mt-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-3">Tidak ada data tipe antrian.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php $js = 'js.php'; ?>