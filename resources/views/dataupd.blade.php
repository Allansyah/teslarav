<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Penduduk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>
<body>
    <h1 class="text-center mb-4 mt-3">Data Penduduk</h1>

    <div class="container">
        <div class="mb-3">
            <a href="{{ route('tambah') }}" class="btn btn-success">Tambah Data</a>
        </div>

        =
        @if ($message = Session::get('berhasil'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>No Telepon</th>
                        <th>Kecamatan</th>
                        <th>Kota/Kabupaten</th>
                        <th>Provinsi</th>
                        <th>Tanggal Terdaftar</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach ($data as $kolom)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $kolom->nama }}</td>
                            <td>{{ $kolom->notelpon }}</td>
                            <td>{{ $kolom->kecamatan->nama ?? '-' }}</td>
                            <td>{{ $kolom->kabupaten->nama ?? '-' }}</td>
                            <td>{{ $kolom->province->nama ?? '-' }}</td>
                            <td>{{ $kolom->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <a href="{{ route('tampilkan', $kolom->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="{{ route('hapus', $kolom->id) }}" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    @endforeach

                    @if ($data->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada data penduduk</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>


        <h3 class="mt-5">Ringkasan Penduduk per Kabupaten/Kota</h3>
<div class="table-responsive">
    <table class="table table-bordered table-hover mt-2">
        <thead class="table-secondary">
            <tr>
                <th>#</th>
                <th>Nama Kabupaten/Kota</th>
                <th>Jumlah Kecamatan</th>
                <th>Jumlah Penduduk</th>
            </tr>
        </thead>
        <tbody>
            @php $noSummary = 1; @endphp
            @foreach($summary as $sum)
                <tr>
                    <td>{{ $noSummary++ }}</td>
                    <td>{{ $sum->kabupaten_nama }}</td>
                    <td>{{ $sum->jumlah_kecamatan }}</td>
                    <td>{{ $sum->jumlah_penduduk }}</td>
                </tr>
            @endforeach
            @if($summary->isEmpty())
                <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada data</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
</body>
</html>
