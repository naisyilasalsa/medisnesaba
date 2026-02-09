<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Presensi Agenda</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #3c8dbc; color: white; }
        .badge { padding: 5px 10px; border-radius: 5px; color: white; font-size: 14px; }
        .bg-success { background-color: #28a745; }
        .bg-warning { background-color: #ffc107; color: #000; }
        .bg-info { background-color: #17a2b8; }
        .bg-danger { background-color: #dc3545; }
    </style>
</head>
<body>

    <h2>Presensi Agenda</h2>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Agenda</th>
                <th>Hadir</th>
                <th>Sakit</th>
                <th>Izin</th>
                <th>Alpha</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($presensi as $row): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($row->tanggal)) ?></td>
                    <td><?= $row->nama_agenda ?></td>
                    <td><span class="badge bg-success"><?= $row->hadir ?></span></td>
                    <td><span class="badge bg-warning"><?= $row->sakit ?></span></td>
                    <td><span class="badge bg-info"><?= $row->izin ?></span></td>
                    <td><span class="badge bg-danger"><?= $row->alpha ?></span></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

</body>
</html>
