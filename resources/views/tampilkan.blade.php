<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Data Penduduk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>
<body>
    <h1 class="text-center mb-4">Edit Data Penduduk</h1>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-8">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('newdata', $data->id) }}" method="POST">
                            @csrf
                            <!-- Nama -->
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama" value="{{ $data->nama }}" placeholder="Masukkan Nama">
                            </div>

                            <!-- Provinsi -->
                            <div class="mb-3">
                                <label class="form-label">Provinsi</label>
                                <select class="form-select" name="province_id" id="province-select">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province->id }}" 
                                            {{ $data->province_id == $province->id ? 'selected' : '' }}>
                                            {{ $province->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Kabupaten -->
                            <div class="mb-3">
                                <label class="form-label">Kabupaten / Kota</label>
                                <select class="form-select" name="kabupaten_id" id="kabupaten-select">
                                    <option value="">-- Pilih Kabupaten --</option>
                                    @foreach($kabupatens as $kabupaten)
                                        @if($kabupaten->province_id == $data->province_id)
                                            <option value="{{ $kabupaten->id }}" 
                                                {{ $data->kabupaten_id == $kabupaten->id ? 'selected' : '' }}>
                                                {{ $kabupaten->nama }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <!-- Kecamatan -->
                            <div class="mb-3">
                                <label class="form-label">Kecamatan</label>
                                <select class="form-select" name="kecamatan_id" id="kecamatan-select">
                                    <option value="">-- Pilih Kecamatan --</option>
                                    @foreach($kecamatans as $kecamatan)
                                        @if($kecamatan->kabupaten_id == $data->kabupaten_id)
                                            <option value="{{ $kecamatan->id }}" 
                                                {{ $data->kecamatan_id == $kecamatan->id ? 'selected' : '' }}>
                                                {{ $kecamatan->nama }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <!-- No Telpon -->
                            <div class="mb-3">
                                <label class="form-label">No Telepon</label>
                                <input type="text" class="form-control" name="notelpon" value="{{ $data->notelpon }}" placeholder="Masukkan Nomor Telpon">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk AJAX agar dropdown kabupaten dan kecamatan dinamis -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#province-select').on('change', function() {
            var province_id = $(this).val();
            $('#kabupaten-select').html('<option value="">Loading...</option>');
            $.get('/getKabupaten/' + province_id, function(data) {
                var options = '<option value="">-- Pilih Kabupaten --</option>';
                data.forEach(function(kabupaten) {
                    options += '<option value="'+kabupaten.id+'">'+kabupaten.nama+'</option>';
                });
                $('#kabupaten-select').html(options);
                $('#kecamatan-select').html('<option value="">-- Pilih Kecamatan --</option>');
            });
        });

        $('#kabupaten-select').on('change', function() {
            var kabupaten_id = $(this).val();
            $('#kecamatan-select').html('<option value="">Loading...</option>');
            $.get('/getKecamatan/' + kabupaten_id, function(data) {
                var options = '<option value="">-- Pilih Kecamatan --</option>';
                data.forEach(function(kecamatan) {
                    options += '<option value="'+kecamatan.id+'">'+kecamatan.nama+'</option>';
                });
                $('#kecamatan-select').html(options);
            });
        });
    </script>
</body>
</html>
