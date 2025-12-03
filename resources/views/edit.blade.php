<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SB Admin 2 - Edit Destinasi</title>
    
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">

    <div id="wrapper">
        <!-- Sidebar sederhana -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/admin">
                <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-laugh-wink"></i></div>
                <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
            </a>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <br>
                <div class="container-fluid">

                    <h1 class="h3 mb-4 text-gray-800">Edit Destinasi Wisata</h1>

                    <div class="card shadow mb-4">
                        <div class="card-body">

                            <!-- TAMPILKAN ERROR JIKA ADA -->
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- FORM EDIT -->
                            <!-- PENTING: Action mengarah ke /edit, bukan /admin/update -->
                            <form action="/edit" method="POST" enctype="multipart/form-data">
                                @csrf 
                                
                                <!-- ID Tersembunyi (PENTING UNTUK UPDATE) -->
                                <input type="hidden" name="id" value="{{ $data->id }}">

                                <div class="mb-3">
                                    <label>Kategori Wisata</label>
                                    <select class="form-control" name="category_id">
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $data->category_id == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label>Nama Destinasi</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', $data->name) }}">
                                </div>

                                <div class="mb-3">
                                    <label>Deskripsi</label>
                                    <textarea class="form-control" name="description" rows="3">{{ old('description', $data->description) }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Harga Tiket (Rp)</label>
                                    <input type="number" class="form-control" name="price" value="{{ old('price', $data->price) }}">
                                </div>

                                <div class="mb-3">
                                    <label>Ganti Foto (Opsional)</label><br>
                                    <!-- Menampilkan foto lama -->
                                    @if($data->image)
                                        <img src="{{ asset('storage/' . $data->image) }}" width="150" class="mb-2 rounded">
                                    @endif
                                    <input type="file" class="form-control" name="image">
                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
                                </div>

                                <button type="submit" class="btn btn-primary">Update Data</button>
                                <a href="/admin" class="btn btn-secondary">Batal</a>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

</body>
</html>