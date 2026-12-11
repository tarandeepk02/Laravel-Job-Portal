<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | Job Portal</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="{{ asset('assets/images/favicon.png') }}" rel="icon" class="favicon" />
<!-- Bootswatch Flatly -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.8/dist/flatly/bootstrap.min.css">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css">
<script>
        window.Laravel = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>
    </script>
<style>
   .sidebar {
    --bs-offcanvas-width: 280px;
}

@media (min-width: 992px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 280px;
        height: 100vh;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }

    .main-wrapper {
        margin-left: 280px;
    }
}
    </style>
</head>
<body class="bg-light">