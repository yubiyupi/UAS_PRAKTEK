
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand fw-bold">
        Student Management System
    </span>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-light btn-sm">
            Logout
        </button>
    </form>
</nav>

<div class="container py-5">

    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">Selamat datang di Student Management System.</p>

    <div class="row g-4 mt-2">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Siswa</h6>
                    <h2 class="fw-bold text-primary">
                        {{ $totalStudents }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Siswa Laki-laki</h6>
                    <h2 class="fw-bold text-success">
                        {{ $maleStudents }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Siswa Perempuan</h6>
                    <h2 class="fw-bold text-danger">
                        {{ $femaleStudents }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h5 class="fw-bold">Manajemen Data Siswa</h5>
            <p class="text-muted">
                Kelola seluruh informasi siswa melalui halaman data siswa.
            </p>

            <a href="{{ route('students.index') }}" class="btn btn-primary">
                Kelola Data Siswa
            </a>
        </div>
    </div>

</div>

</body>
</html>
