<!doctype html>
<html lang="fr">
    <head>
        <title>Database Viewer</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width">

        <!-- DataTables CSS -->
        <link href="<?= base_url('vendor/DataTables/datatables.min.css') ?>" rel="stylesheet">
        <!-- Bootstrap CSS -->
        <link href="<?= base_url('vendor/Bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    </head>
    <body>
        <header>
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#"><img src="<?= base_url('img/logoEohs_1.jpg') ?>" alt="Logo HTC"/></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="fs-4 nav-link active text-decoration-none" aria-current="page" href="<?= base_url() ?>">Home <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-fill" viewBox="0 0 16 16">
                                    <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L8 2.207l6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z"/>
                                    <path d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293z"/>
                                    </svg></a>
                            </li>
                        </ul>

                    </div>
                </div>
            </nav>

        </header>
        <div class="container-fluid">
            <div class="row">
                <div class="col-11">
                    <form method="post" action="<?= base_url('home') ?>" accept-charset="utf-8">
                        <input hidden="hidden" type="text" id="selectDatabase" name="selectDatabase" value="<?= isset($_SESSION['db']) ? $_SESSION['db'] : '' ?>">
                        <?= isset($_SESSION['db']) ? '<button type="submit" class="btn btn-warning btn-sm">' . $_SESSION['db'] . '</button>' : '' ?>

                        <?= isset($_SESSION['table']) ? " / " . '<button type="button" class="btn btn-secondary btn-sm" disabled>' . $_SESSION['table'] . '</button>' : '' ?>
                    </form>
                </div>
                <div class="col-1">
                    <?php if (isset($_SESSION['table']) && isset($tableStruct)) { ?>
                    <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#structureModal" title="Information sur la structure de la table">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-info-circle" viewBox="0 0 16 16">
  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
  <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
</svg> Structure
                        </button>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <?= $this->renderSection('content') ?>
        </div>
        <footer></footer>
        <script src="<?= base_url('vendor/Bootstrap/popper.min.js') ?>"></script>
        <script src="<?= base_url('vendor/Bootstrap/bootstrap.min.js') ?>"></script>
        <script src="<?= base_url('vendor/DataTables/datatables.min.js') ?>"></script>
        <script src="<?= base_url('vendor/DataTables/plugins/ellipsis.js') ?>"></script>
        <script src="<?= base_url('js/global.js') ?>"></script>
    </body>
</html>