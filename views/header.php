<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TorqX </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/v/bs5/jszip-3.10.1/dt-2.3.5/b-3.2.5/b-html5-3.2.5/datatables.min.css">
<script defer src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script defer src="https://cdn.datatables.net/v/bs5/jszip-3.10.1/dt-2.3.5/b-3.2.5/b-html5-3.2.5/datatables.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  $('table.js-data-table').DataTable({
    order: [],
    pageLength: 10,
    columnDefs: [
      { targets: -1, orderable: false, searchable: false }
    ],
    layout: {
      top2End: {
        buttons: [{
          extend: 'excelHtml5',
          text: 'Export to Excel',
          className: 'btn-success',
          exportOptions: {
            columns: ':not(:last-child)',
            modifier: { page: 'current' }
          }
        }]
      },
      topStart: 'pageLength',
      topEnd: 'search'
    }
  });
});
</script>
</head>
<body>
  <div class="container-fluid p-0 min-vh-100">
    <div class="row g-0 min-vh-100">