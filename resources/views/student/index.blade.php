<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container">
        <!-- FORM INPUT -->
        <div class="my-3 p-3 bg-body rounded shadow-sm">

            <!-- menampilkan error -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- menampilkan pesan sukses -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="" method="POST">
                @csrf

                @if(Route::current()->uri == 'student/{id}')
                    @method('PUT')
                @endif

                <div class="row">
                    <!-- KIRI -->
                    <div class="col-md-6">
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">NIM</label>
                            <div class="col-sm-8">
                                <input type="text" name="nim" class="form-control"
                                    value="{{ isset($data['nim']) ? $data['nim'] : old('nim') }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Nama</label>
                            <div class="col-sm-8">
                                <input type="text" name="nama" class="form-control"
                                    value="{{ isset($data['nama']) ? $data['nama'] : old('name') }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Prodi</label>
                            <div class="col-sm-8">
                                <select name="prodi" class="form-control">
                                    <option value="" {{ (isset($data['prodi']) ? $data['prodi'] : old('prodi')) == '' ? 'selected' : '' }}>Pilih Prodi</option>
                                    <option value="TRM" {{ (isset($data['prodi']) ? $data['prodi'] : old('prodi')) == 'TRM' ? 'selected' : '' }}>TRM</option>
                                    <option value="TRMK" {{ (isset($data['prodi']) ? $data['prodi'] : old('prodi')) == 'TRMK' ? 'selected' : '' }}>TRMK</option>
                                    <option value="TRPL" {{ (isset($data['prodi']) ? $data['prodi'] : old('prodi')) == 'TRPL' ? 'selected' : '' }}>TRPL</option>
                                    <option value="TL" {{ (isset($data['prodi']) ? $data['prodi'] : old('prodi')) == 'TL' ? 'selected' : '' }}>TL</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- KANAN -->
                    <div class="col-md-6">
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Tanggal Lahir</label>
                            <div class="col-sm-8">
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="{{ isset($data['tanggal_lahir']) ? $data['tanggal_lahir'] : old('tanggal_lahir') }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Email</label>
                            <div class="col-sm-8">
                                <input type="email" name="email" class="form-control"
                                    value="{{ isset($data['email']) ? $data['email'] : old('email') }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Alamat</label>
                            <div class="col-sm-8">
                                <textarea name="alamat" class="form-control"
                                    value="{{ isset($data['alamat']) ? $data['alamat'] : old('alamat') }}"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="gap-2 d-flex">
                        <button type="submit" class="btn btn-primary w-50">Simpan</button>
                        @if(Route::current()->uri == 'student/{id}')
                            <a href="/student" class="btn btn-secondary w-50">Batal</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        @if(Route::current()->uri == 'student')
            <!-- TABLE DATA -->
            <div class="my-3 p-3 bg-body rounded shadow-sm">
                <h4 class="mb-3">Data Mahasiswa</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Tanggal Lahir</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i = 1; @endphp
                        @foreach ($data['data'] as $item)
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{ $item['nim'] }}</td>
                                <td>{{ $item['nama'] }}</td>
                                <td>{{ $item['prodi'] }}</td>
                                <td>{{ date('d/m/Y', strtotime($item['tanggal_lahir'])) }}</td>
                                <td>{{ $item['email'] ?? '-' }}</td>
                                <td>{{ $item['alamat'] ?? '-' }}</td>
                                <td>
                                    <a href="student/{{ $item['id'] }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="student/{{ $item['id'] }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus data?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Del</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($data['links'])
                    <nav aria-label="Page navigation example">
                        <ul class="pagination">
                            @php $i = $data['from']; @endphp
                            @foreach ($data['links'] as $item)
                                <li class="page-item {{ $item['active'] ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $item['url2'] }}">{!! $item['label'] !!}</a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                @endif
            </div>
        @endif
    </main>
</body>

</html>