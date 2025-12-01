<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom right, #ffd6e7, #ffb3d9, #ffcce1);
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar */
        .navbar-pink {
            background-color: #ff4da6;
            margin-left: 230px; /* geser karena ada sidebar */
        }

        /* Sidebar */
        .sidebar {
            width: 230px;
            height: 100vh;
            background-color: #ff99cc;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.3);
        }

        .sidebar h4 {
            color: white;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            margin: 14px 0;
            font-weight: 600;
            padding: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background-color: #ffb3d9;
            color: #7a004f;
        }

        /* Content */
        .content-with-sidebar {
            margin-left: 250px;
            padding-top: 20px;
        }

        /* Card Pink */
        .card-pink {
            background: #fff0f7;
            border: 1px solid #ffb3d9;
            border-radius: 14px;
        }

        /* Button Pink */
        .btn-pink {
            background-color: #ff4da6;
            border-color: #ff4da6;
            color: white;
        }

        .btn-pink:hover {
            background-color: #ff1a8c;
            border-color: #ff1a8c;
        }

        .shadow-pink {
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.2);
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4>Menu</h4>

        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('inventory.index') }}">Produk</a>
        <a href="{{ route('inventory.create') }}">Tambah Produk</a>
        <a href="{{ route('users.index') }}">Users</a>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-pink mb-4">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="#">Inventory System</a>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container content-with-sidebar">
        @yield('content')
    </div>

</body>
</html>
