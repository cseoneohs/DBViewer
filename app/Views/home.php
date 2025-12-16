<?= $this->extend('default') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-3"></div>
    <div class="col-6">
        <form method="post" accept-charset="utf-8">
            <div class="mb-3">
                <label for="selectDatabase" class="form-label">Bases de données (<?= $_ENV['database.default.hostname'] ?> - <?= $_ENV['database.default.server'] ?>)</label>
                <select class="form-select" id="selectDatabase" name="selectDatabase">
                    <option></option>
                    <?php
                    foreach ($database as $value) {
                        $selected = (isset($dbselected) && ($value == $dbselected)) ? 'selected' : '';
                        echo '<option value="' . $value . '" ' . $selected . '>' . $value . '</option>';
                    }
                    ?>
                </select>
                <div id="selectDatabase" class="form-text">Sélectionner la base de données à afficher.</div>
            </div>
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
        <?php if (isset($datatable)) { ?>
            <form action="<?= base_url('home/displayDb') ?>" method="post" accept-charset="utf-8">


                <div class="mb-3">
                    <label for="selectDataTable" class="form-label">Tables</label>
                    <select class="form-select" id="selectDataTable" name="selectDataTable">
                        <option></option>
                        <?php
                        foreach ($datatable as $value) {
                            $table = $dbselected.".".$value;
                            echo '<option value="' . $table . '">' . $value . '</option>';
                        }
                        ?>
                    </select>
                    <div id="selectDatatable" class="form-text">Sélectionner la table contenant les données à afficher.</div>
                </div>

                <button type="submit" class="btn btn-primary">Envoyer</button>
            </form>
        <?php } ?>
    </div>
    <div class="col-3"></div>
</div>

<?= $this->endSection() ?>