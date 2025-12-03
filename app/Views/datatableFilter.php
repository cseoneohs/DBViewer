<?= $this->extend('default') ?>

<?= $this->section('content') ?>
<style>
    .table-responsive {
        max-height: calc(100vh - 220px);
        border-radius: 0.5rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0,0,0,0.05);
        overflow-x: auto;
    }
    #data_table tr {
        height: 2em;
    }
</style>
<?php
$len = count($data);
$limit = $len < $_ENV['limit.lenght.table'] ? $len : $_ENV['limit.lenght.table'];
?>
<div class="row">
    <div class="col">
        <div class="table-responsive mb-3">
            <table id="data_table_filter" class="table table-sm table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <?php
                        foreach ($data[0] as $key => $val) {
                            echo '<th scope="col">' . $key . '</th>';
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    for ($i = 0; $i < $limit; $i++) {
                        //foreach ($data as $key => $row) {
                        echo '<tr>';
                        foreach ($data[$i] as $val) {
                            echo '<td>' . $val . '</td>';
                        }
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php if ($len > $limit) { ?> 
    <div class="alert alert-warning" role="alert">
        Affichage limité à <?= $limit ?> lignes, le  nombre de lignes total est de <b><?= $len ?></b>

    </div>
<?php } ?>
</div>

<?= $this->endSection() ?>