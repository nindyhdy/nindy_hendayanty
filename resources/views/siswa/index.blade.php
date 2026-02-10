<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <h3>Data Siswa</h3>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">Tambah siswa</a>
        <table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nis</th>
      <th scope="col">Nama Siswa</th>
      <th scope="col">Jenis kelamin</th>
      <th scope="col">Tanggal lahir</th>
      <th scope="col">Alamat</th>
      <th scope="col">Email</th>
      <th scope="col">No telepon</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($data as $siswa)
    <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>{{ $siswa->nis}}</td>
      <td>{{ $siswa->nama_siswa}}</td>
      <td>{{ $siswa->alamat}}</td>
      <td>{{ $siswa->tanggal_lahir}}</td>
      <td>{{ $siswa->kelas->nama_kelas }}</td>
      <td>@if($siswa->jenis_kelamin =='L')Laki-laki @else Perempuan @endif</td>
      <td>{{ $siswa->no_telepon}}</td>
      
      <td>
    <a href="{{ route('siswa.edit', $siswa->id) }}" 
       class="btn btn-warning btn-sm">Ubah</a>

    <form action="{{ route('siswa.destroy', $siswa->id) }}" 
          method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin mau hapus?')">
            Hapus
        </button>
    </form>
</td>

    </tr>
    @endforeach
  </tbody>
</table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>