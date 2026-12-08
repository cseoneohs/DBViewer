<?= $this->extend('default') ?>

<?= $this->section('content') ?>
<?php if (empty($data)) { ?>
    <div class="row">
        <div class="col"><div class="p-3 mt-3 mb-2 bg-warning text-dark">La table sélectionnée est vide</div></div>
    </div>
<?php } else {
    ?>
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
    <div class="row">
        <div class="col">
            <div class="table-responsive mb-3">
                <table id="data_table" class="table table-sm table-striped table-hover table-bordered">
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
                        foreach ($data as $key => $row) {
                            echo '<tr>';
                            foreach ($row as $val) {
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
    <div class="row">
        <div class="col-8">
            <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                <form action="<?= base_url('home/filterTable') ?>" method="post"  class="row gy-2 gx-3 align-items-center">
                    <div class="col-auto">
                        <select class="form-select" name="colFilter" id="colFilter">
                            <option value="" selected>Colonne de recherche...</option>
                            <?php
                            foreach ($tableStruct as $column) {
                                echo '<option value="' . $column["Field"] . '">' . $column["Field"] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <input class="form-control" type="text" name="colValFilter" id="colValFilter" placeholder="Valeur recherchée">
                    </div>
                    <input hidden type="text" name="tableselected" id="tableselected" value="<?= $tableselected ?>">
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Envoyer</button>
                        </div>
                </form>
            </div>
        </div>
        <div class="col-4">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a class="btn btn-outline-primary me-md-2" href="<?= base_url('home/export/' . $tableselected) ?>" role="button" title="Télécharger vers un tableur"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-spreadsheet" viewBox="0 0 16 16">
                        <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v4h10V2a1 1 0 0 0-1-1zm9 6h-3v2h3zm0 3h-3v2h3zm0 3h-3v2h2a1 1 0 0 0 1-1zm-4 2v-2H6v2zm-4 0v-2H3v1a1 1 0 0 0 1 1zm-2-3h2v-2H3zm0-3h2V7H3zm3-2v2h3V7zm3 3H6v2h3z"/>
                    </svg> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-arrow-down" viewBox="0 0 16 16">
                        <path d="M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293z"/>
                        <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
                    </svg> TABLEUR</a>
                <a class="btn btn-outline-primary" href="<?= base_url('home/exportCSV/' . $tableselected) ?>" role="button" title="Télécharger en CSV"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-filetype-csv" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM3.517 14.841a1.13 1.13 0 0 0 .401.823q.195.162.478.252.284.091.665.091.507 0 .859-.158.354-.158.539-.44.187-.284.187-.656 0-.336-.134-.56a1 1 0 0 0-.375-.357 2 2 0 0 0-.566-.21l-.621-.144a1 1 0 0 1-.404-.176.37.37 0 0 1-.144-.299q0-.234.185-.384.188-.152.512-.152.214 0 .37.068a.6.6 0 0 1 .246.181.56.56 0 0 1 .12.258h.75a1.1 1.1 0 0 0-.2-.566 1.2 1.2 0 0 0-.5-.41 1.8 1.8 0 0 0-.78-.152q-.439 0-.776.15-.337.149-.527.421-.19.273-.19.639 0 .302.122.524.124.223.352.367.228.143.539.213l.618.144q.31.073.463.193a.39.39 0 0 1 .152.326.5.5 0 0 1-.085.29.56.56 0 0 1-.255.193q-.167.07-.413.07-.175 0-.32-.04a.8.8 0 0 1-.248-.115.58.58 0 0 1-.255-.384zM.806 13.693q0-.373.102-.633a.87.87 0 0 1 .302-.399.8.8 0 0 1 .475-.137q.225 0 .398.097a.7.7 0 0 1 .272.26.85.85 0 0 1 .12.381h.765v-.072a1.33 1.33 0 0 0-.466-.964 1.4 1.4 0 0 0-.489-.272 1.8 1.8 0 0 0-.606-.097q-.534 0-.911.223-.375.222-.572.632-.195.41-.196.979v.498q0 .568.193.976.197.407.572.626.375.217.914.217.439 0 .785-.164t.55-.454a1.27 1.27 0 0 0 .226-.674v-.076h-.764a.8.8 0 0 1-.118.363.7.7 0 0 1-.272.25.9.9 0 0 1-.401.087.85.85 0 0 1-.478-.132.83.83 0 0 1-.299-.392 1.7 1.7 0 0 1-.102-.627zm8.239 2.238h-.953l-1.338-3.999h.917l.896 3.138h.038l.888-3.138h.879z"/>
                    </svg> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-arrow-down" viewBox="0 0 16 16">
                        <path d="M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293z"/>
                        <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
                    </svg> CSV</a>
            </div>
        </div>
    </div>
<?php }
if (!empty($tableStruct)):
    ?>
    <div class="modal fade" id="structureModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Table Structure: <?php echo htmlspecialchars($_SESSION['table']); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Field</th>
                                    <th>Type</th>
                                    <th>Null</th>
                                    <th>Key</th>
                                    <th>Default</th>
                                    <th>Extra</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tableStruct as $column): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($column['Field']); ?></strong></td>
                                        <td><code><?php echo htmlspecialchars($column['Type']); ?></code></td>
                                        <td><?php echo $column['Null'] === 'YES' ? '<span class="text-success">YES</span>' : '<span class="text-danger">NO</span>'; ?></td>
                                        <td>
                                            <?php if ($column['Key']): ?>
                                                <span class="badge bg-primary"><?php echo htmlspecialchars($column['Key']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $column['Default'] ? htmlspecialchars($column['Default']) : '<span class="text-muted">NULL</span>'; ?></td>
                                        <td><?php echo htmlspecialchars($column['Extra']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>