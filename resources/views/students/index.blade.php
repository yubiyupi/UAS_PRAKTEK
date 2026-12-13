
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Student Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">
        <div>
            <h2>Student Management System</h2>
            <p>Kelola data siswa sekolah</p>
        </div>

        <div>
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                + Tambah Siswa
            </a>

            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    
<form action="{{ route('students.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama atau NIS siswa..."
            value="{{ $search }}"
        >

        <button class="btn btn-primary" type="submit">
            Cari
        </button>

        <a href="{{ route('students.index') }}"
           class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>


    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Daftar Siswa</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Jenis Kelamin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $student->nis }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->class }}</td>
                            <td>{{ $student->major }}</td>
                            <td>{{ $student->gender }}</td>

                            <td>
                                <a href="{{ route('students.edit', $student->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('students.destroy', $student->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus siswa ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data siswa.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
                <div class="mt-3">
    {{ $students->links() }}
</div>
            </div>

            <div class="mt-3">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        Dashboard
    </a>
</div>



        </div>
    </div>

</div>

</body>
</html>
