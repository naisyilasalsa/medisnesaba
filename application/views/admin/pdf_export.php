<html>
<head>
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 8px;
            border: 1px solid #000;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .summary {
            margin-top: 20px;
            font-size: 14px;
        }
        .summary p {
            margin: 4px 0;
        }
    </style>
</head>
<body>
    <h2>Presensi Kegiatan: <?= $agenda->kegiatan ?></h2>
    <p>Tanggal: <?= $agenda->tanggal ?> | Waktu: <?= $agenda->waktu ?> | Tempat: <?= $agenda->tempat ?></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Jurusan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $no = 1;
                $hadir = 0;
                $izin = 0;
                $sakit = 0;
                $alpa = 0;

                foreach ($presensi as $p):
                    $status = strtolower($p->status);
                    if ($status == 'hadir') $hadir++;
                    elseif ($status == 'izin') $izin++;
                    elseif ($status == 'sakit') $sakit++;
                    elseif ($status == 'alpa') $alpa++; // ganti dari alfa ke alpa
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $p->nama_lengkap ?></td>
                    <td><?= $p->jurusan ?></td>
                    <td><?= ucfirst($p->status) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Jumlah Hadir:</strong> <?= $hadir ?></p>
        <p><strong>Jumlah Izin:</strong> <?= $izin ?></p>
        <p><strong>Jumlah Sakit:</strong> <?= $sakit ?></p>
        <p><strong>Jumlah Alpa:</strong> <?= $alpa ?></p>
        <p><strong>Total Peserta:</strong> <?= count($presensi) ?></p>
    </div>
</body>
</html>
