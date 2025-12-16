<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?= esc($biodata['nama_lengkap']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .header h1 {
            font-size: 24pt;
            color: #667eea;
            margin-bottom: 10px;
        }
        .header .contact {
            font-size: 10pt;
            color: #666;
            margin: 5px 0;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 14pt;
            color: #667eea;
            border-bottom: 2px solid #667eea;
            padding-bottom: 5px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .experience-item, .education-item {
            margin-bottom: 15px;
            padding-left: 10px;
        }
        .experience-item h3, .education-item h3 {
            font-size: 12pt;
            color: #333;
            margin-bottom: 5px;
        }
        .company, .institution {
            font-weight: bold;
            color: #555;
        }
        .period {
            font-size: 10pt;
            color: #777;
            font-style: italic;
        }
        .description {
            margin-top: 8px;
            text-align: justify;
        }
        .achievement {
            margin-top: 8px;
            padding-left: 15px;
            border-left: 3px solid #28a745;
        }
        .achievement strong {
            color: #28a745;
        }
        .award {
            margin-top: 8px;
            padding-left: 15px;
            border-left: 3px solid #ffc107;
        }
        .award strong {
            color: #ffc107;
        }
        .skills {
            display: inline-block;
            margin: 3px 5px 3px 0;
            padding: 4px 8px;
            background-color: #f0f0f0;
            border-radius: 3px;
            font-size: 10pt;
        }
        .skills.hard {
            background-color: #e3f2fd;
        }
        .skills.soft {
            background-color: #e8f5e9;
        }
        .language {
            margin: 5px 0;
        }
        .summary {
            text-align: justify;
            line-height: 1.8;
        }
        @media print {
            body {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1><?= esc($biodata['nama_lengkap']) ?></h1>
        <div class="contact">
            <?php if (!empty($biodata['email'])): ?>
                <span>Email: <?= esc($biodata['email']) ?></span> | 
            <?php endif; ?>
            <?php if (!empty($biodata['no_telepon'])): ?>
                <span>Telp: <?= esc($biodata['no_telepon']) ?></span> | 
            <?php endif; ?>
            <?php if (!empty($biodata['domisili'])): ?>
                <span>Domisili: <?= esc($biodata['domisili']) ?></span>
            <?php endif; ?>
        </div>
        <div class="contact" style="margin-top: 8px;">
            <?php if (!empty($biodata['linkedin'])): ?>
                <span>LinkedIn: <?= esc($biodata['linkedin']) ?></span>
            <?php endif; ?>
            <?php if (!empty($biodata['portofolio'])): ?>
                <?php if (!empty($biodata['linkedin'])): ?> | <?php endif; ?>
                <span>Portofolio: <?= esc($biodata['portofolio']) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ringkasan Profesional -->
    <?php if (!empty($biodata['ringkasan_profil'])): ?>
    <div class="section">
        <div class="section-title">RINGKASAN PROFESIONAL</div>
        <div class="summary"><?= nl2br(esc($biodata['ringkasan_profil'])) ?></div>
    </div>
    <?php endif; ?>

    <!-- Pengalaman Kerja -->
    <?php if (!empty($pengalaman)): ?>
    <div class="section">
        <div class="section-title">PENGALAMAN KERJA</div>
        <?php foreach ($pengalaman as $exp): ?>
            <div class="experience-item">
                <h3><?= esc($exp['jabatan']) ?></h3>
                <div class="company"><?= esc($exp['nama_perusahaan']) ?></div>
                <div class="period">
                    <?php if (!empty($exp['periode_mulai'])): ?>
                        <?= date('F Y', strtotime($exp['periode_mulai'])) ?>
                        <?php if (!empty($exp['periode_selesai'])): ?>
                            - <?= date('F Y', strtotime($exp['periode_selesai'])) ?>
                        <?php else: ?>
                            - Sekarang
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <?php if (!empty($exp['deskripsi_pekerjaan'])): ?>
                    <div class="description"><?= nl2br(esc($exp['deskripsi_pekerjaan'])) ?></div>
                <?php endif; ?>
                <?php if (!empty($exp['pencapaian'])): ?>
                    <div class="achievement">
                        <strong>Pencapaian:</strong><br>
                        <?= nl2br(esc($exp['pencapaian'])) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Pendidikan -->
    <?php if (!empty($pendidikan)): ?>
    <div class="section">
        <div class="section-title">PENDIDIKAN</div>
        <?php foreach ($pendidikan as $edu): ?>
            <div class="education-item">
                <h3><?= esc($edu['jenjang']) ?> - <?= esc($edu['nama_institusi']) ?></h3>
                <?php if (!empty($edu['jurusan'])): ?>
                    <div class="company">Jurusan: <?= esc($edu['jurusan']) ?></div>
                <?php endif; ?>
                <div class="period">
                    <?php if (!empty($edu['tahun_lulus'])): ?>
                        Lulus: <?= esc($edu['tahun_lulus']) ?>
                    <?php endif; ?>
                    <?php if (!empty($edu['ipk'])): ?>
                        <?php if (!empty($edu['tahun_lulus'])): ?> | <?php endif; ?>
                        IPK: <?= esc($edu['ipk']) ?>
                    <?php endif; ?>
                </div>
                <?php if (!empty($edu['penghargaan'])): ?>
                    <div class="award">
                        <strong>Penghargaan:</strong><br>
                        <?= nl2br(esc($edu['penghargaan'])) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Keterampilan -->
    <div class="section">
        <div class="section-title">KETERAMPILAN</div>
        <?php if (!empty($biodata['hard_skills'])): ?>
            <div style="margin-bottom: 15px;">
                <strong>Hard Skills:</strong><br>
                <?php 
                $skills = array_map('trim', explode(',', $biodata['hard_skills']));
                foreach ($skills as $skill): 
                    if (!empty($skill)):
                ?>
                    <span class="skills hard"><?= esc($skill) ?></span>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($biodata['soft_skills'])): ?>
            <div style="margin-bottom: 15px;">
                <strong>Soft Skills:</strong><br>
                <?php 
                $skills = array_map('trim', explode(',', $biodata['soft_skills']));
                foreach ($skills as $skill): 
                    if (!empty($skill)):
                ?>
                    <span class="skills soft"><?= esc($skill) ?></span>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($biodata['bahasa'])): ?>
            <div>
                <strong>Bahasa:</strong><br>
                <div class="language"><?= nl2br(esc($biodata['bahasa'])) ?></div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
