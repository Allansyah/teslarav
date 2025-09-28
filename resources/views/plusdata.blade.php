<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Tambah Data Penduduk</title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
        />
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    </head>
    <body>
        <h1 class="text-center mb-4">Tambah Data Penduduk</h1>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-8">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('insert') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="nama" class="form-label"
                                        >Nama</label
                                    >
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nama"
                                        name="nama"
                                        required
                                    />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label"
                                        >Pilih Provinsi</label
                                    >
                                    <select
                                        class="form-select"
                                        name="province_id"
                                        id="province"
                                        required
                                    >
                                        <option value="">
                                            -- Pilih Provinsi --
                                        </option>
                                        @foreach($provinces as $prov)
                                        <option value="{{ $prov->id }}">
                                            {{ $prov->nama }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label"
                                        >Pilih Kabupaten</label
                                    >
                                    <select
                                        class="form-select"
                                        name="kabupaten_id"
                                        id="kabupaten"
                                        required
                                    >
                                        <option value="">
                                            -- Pilih Kabupaten --
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label"
                                        >Pilih Kecamatan</label
                                    >
                                    <select
                                        class="form-select"
                                        name="kecamatan_id"
                                        id="kecamatan"
                                        required
                                    >
                                        <option value="">
                                            -- Pilih Kecamatan --
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">No Telepon</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="notelpon"
                                        required
                                    />
                                </div>

                                <div class="d-grid">
                                    <button
                                        type="submit"
                                        class="btn btn-primary"
                                    >
                                        Simpan
                                    </button>
                                </div>
                            </form>
                            <div class="mt-3">
                                <a
                                    href="{{ route('penduduk') }}"
                                    class="btn btn-secondary"
                                    >Kembali</a
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function () {
                $("#province").on("change", function () {
                    let provinceId = $(this).val();
                    $("#kabupaten")
                        .empty()
                        .append(
                            '<option value="">-- Pilih Kabupaten --</option>'
                        );
                    $("#kecamatan")
                        .empty()
                        .append(
                            '<option value="">-- Pilih Kecamatan --</option>'
                        );

                    if (provinceId) {
                        $.getJSON(
                            "/get-kabupaten/" + provinceId,
                            function (data) {
                                $.each(data, function (key, value) {
                                    $("#kabupaten").append(
                                        '<option value="' +
                                            value.id +
                                            '">' +
                                            value.nama +
                                            "</option>"
                                    );
                                });
                            }
                        );
                    }
                });

                $("#kabupaten").on("change", function () {
                    let kabupatenId = $(this).val();
                    $("#kecamatan")
                        .empty()
                        .append(
                            '<option value="">-- Pilih Kecamatan --</option>'
                        );

                    if (kabupatenId) {
                        $.getJSON(
                            "/get-kecamatan/" + kabupatenId,
                            function (data) {
                                $.each(data, function (key, value) {
                                    $("#kecamatan").append(
                                        '<option value="' +
                                            value.id +
                                            '">' +
                                            value.nama +
                                            "</option>"
                                    );
                                });
                            }
                        );
                    }
                });
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
