<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .filter {
            margin-bottom: 10px;
        }

        .filter p {
            margin: 2px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th {
            background-color: #ddd;
            font-weight: bold;
            text-align: center;
        }

        td {
            padding: 5px;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .total-obat {
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h2><?= $judul ?></h2>

    <div class="filter">
        <?php if ($filter['tanggal_mulai'] || $filter['tanggal_selesai']): ?>
            <p><strong>Periode:</strong>
                <?= $filter['tanggal_mulai'] ? date('d-m-Y', strtotime($filter['tanggal_mulai'])) : '-' ?> s.d
                <?= $filter['tanggal_selesai'] ? date('d-m-Y', strtotime($filter['tanggal_selesai'])) : '-' ?>
            </p>
        <?php endif; ?>
        <?php if ($filter['nama_siswa']): ?>
            <p><strong>Nama Siswa:</strong> <?= $filter['nama_siswa'] ?></p>
        <?php endif; ?>
        <?php if ($filter['angkatan']): ?>
            <p><strong>Angkatan:</strong> <?= $filter['angkatan'] ?></p>
        <?php endif; ?>
        <?php if ($filter['jurusan']): ?>
            <p><strong>Jurusan:</strong> <?= $filter['jurusan'] ?></p>
        <?php endif; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Angkatan</th>
                <th>Jurusan</th>
                <th>Keperluan</th>
                <th>Jumlah Obat</th>
                <th>Detail Obat</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($invoices)): ?>
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; ?>
                <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td style="text-align:center;"><?= $no++ ?></td>
                        <td><?= date('d-m-Y', strtotime($invoice->tanggal)) ?></td>
                        <td><?= $invoice->nama ?></td>
                        <td><?= $invoice->angkatan ?></td>
                        <td><?= $invoice->jurusan ?></td>
                        <td><?= $invoice->keperluan ?></td>
                        <td style="text-align:center;"><?= $invoice->total_obat ?></td>
                        <td>
                            <?php
                            $detail = $this->model_invoice->get_detail_invoice($invoice->id_invoice);
                            foreach ($detail as $d) {
                                echo "- {$d->nama_obat} ({$d->jumlah})<br>";
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php endif; ?>
        </tbody>
    </table>

    <p class="total-obat">Total Obat yang Diambil: <?= $total_obat ?></p>

</body>

</html>