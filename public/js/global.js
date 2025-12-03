$(document).ready(function () {
    let dataTable = new DataTable('#data_table', {
        language: {
            url: '../vendor/DataTables/fr-FR.json',
        },
        searching: true,
        ajax: {
            url: 'ajaxDatatable',
            type: 'POST',
        },
        //deferLoading: 100000,
        processing: true,
        search: {
            return: true,
        },
        serverSide: true,
        lengthMenu: [15, 50, 75, 100],
        info: true,
        ordering: false,
        paging: true,
        columnDefs: [{
                targets: '_all',
                render: DataTable.render.ellipsis(50)
            }]
                //columnDefs: [{ searchable: false, targets: '_all' }],
    });
});
