<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Bootstrap demo</title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>
    <body>
        <h1 class="text-center mb-4">Edit Data</h1>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-8">
                    <div class="card">
                        <div class="card-body">
                            <form
                                action="/newdata/{{ $data->id }}"
                                method="POST"
                                enctype="multipart/form-data"
                            >
                                @csrf
                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label"
                                        >Email</label
                                    >
                                    <input
                                        type="email"
                                        class="form-control"
                                        id="email"
                                        placeholder="Masukkan email"
                                        name="nama"
                                        value="{{ $data->nama }}"
                                    />
                                </div>

                                <div class="mb-3">
                                    <select
                                        class="form-select"
                                        aria-label="Default select example"
                                        name="jeniskelamin"
                                    >
                                        <option selected>
                                            {{ $data->jeniskelamin }}
                                        </option>
                                        <option value="cowo">cowok</option>
                                        <option value="cewe">cewek</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label"
                                        >No TELPON</label
                                    >
                                    
                                    <input
                                        name="notelpon"
                                        type="number"
                                        class="form-control"
                                        id="]number"
                                        placeholder="Masukkan nomor telpon"
                                        value="0{{ $data->notelpon }}"
                                    />
                                </div>

                                <!-- Submit button -->
                                <div class="d-grid">
                                    <button
                                        type="submit"
                                        class="btn btn-primary"
                                    >
                                        Login
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
