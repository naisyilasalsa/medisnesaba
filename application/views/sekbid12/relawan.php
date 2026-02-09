<div class="container-fluid">
	<h2 class="text-center">Relawan dan Pengabdian Masyarakat</h2>
<div class="d-flex justify-content-center">
<div class="card" style="width: fit-content; min-width: 300px; max-width: 100%; text-align: center;">
    <div class="card-body">
        <h4>Ketua</h4>
        <p><?= $sekbid['ketua'] ?></p>

        <h4>Anggota</h4>
        <ul>
            <?php 
            $i = 0;
            while (isset($anggota[$i])) { 
                echo "<li>" . $anggota[$i]['nama'] . "</li>";
                $i++;
            }
            ?>
        </ul>
    </div>
</div>
</div>

<div class="card mt-3">
    <div class="card-body">
        <h4>Program Kerja</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Proker</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $j = 0;
                while (isset($proker[$j])) { 
                    echo "<tr>
                            <td>" . $proker[$j]['nama'] . "</td>
                            <td>" . $proker[$j]['status'] . "</td>
                          </tr>";
                    $j++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</div>