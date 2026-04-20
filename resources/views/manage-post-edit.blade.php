<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Post</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    body {
      background: #f8fafc;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }

    .container {
      background: #fff;
      box-shadow: 0 2px 16px rgba(0, 0, 0, .09);
      border-radius: 8px;
      padding: 36px 3vw 30px 3vw;
      box-sizing: border-box;
      margin: 22px auto;
    }

    .edit-title {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 18px;
      color: #334155;
      text-align: center;
    }

    form label {
      display: block;
      margin-bottom: 7px;
      margin-top: 22px;
      font-weight: 500;
      color: #29426e;
    }

    form input[type="text"],
    form input[type="date"],
    form select {
      width: 100%;
      padding: 11px 12px;
      font-size: 1rem;
      border: 1px solid #cbd5e1;
      border-radius: 5px;
      background: #f3f4f6;
      margin-bottom: 2px;
      transition: border 0.2s;
      box-sizing: border-box;
    }

    form input[type="text"]:focus,
    form input[type="date"]:focus,
    form select:focus {
      border: 1.5px solid #2563eb;
      outline: none;
      background: #fff;
    }

    .form-group {
      margin-bottom: 14px;
      position: relative;
    }

    .form-actions {
      text-align: right;
      margin-top: 22px;
    }

    .btn {
      background: #2563eb;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 1.05rem;
      padding: 11px 26px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.15s;
      box-shadow: 0 2px 14px 0 rgba(50, 90, 234, .09);
    }

    .btn:hover {
      background: #1d4ed8;
    }

    @media (min-width: 900px) {
      .container {
        padding-left: 8vw;
        padding-right: 8vw;
        margin-top: 30px;
        margin-bottom: 30px;
      }
    }
  </style>

  {{-- trix editor --}}
  <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
  <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
</head>

<body>
  <div class="container">
    <div class="edit-title">Edit Post</div>
    <form action="{{ route('admin.posts-update', ['post' => $post->id]) }}" method="POST"
      enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="form-group">
        <input id="content" type="hidden" name="content" value="{{ old('content', $post->content) }}">
        <trix-toolbar id="my_toolbar"></trix-toolbar>
        <div class="more-stuff-inbetween"></div>
        <trix-editor toolbar="my_toolbar" input="content"></trix-editor>
      </div>
      @error('content')
        <div style="margin-top: 8px; font-size: 0.96rem; color: red">
          {{ $message }}
        </div>
      @enderror

      <div class="form-actions">
        <button type="submit" class="btn">Update</button>
      </div>
    </form>
  </div>

  <script>
    // ============================
    // Trix Editor: Upload Gambar
    // ============================
    // Saat user menyisipkan gambar di Trix Editor,
    // gambar akan di-upload ke server via AJAX.

    // event trix-attachment-add terjadi ketika ada file yang di upload
    document.addEventListener('trix-attachment-add', function(event) {
      // event.attachment berisi object attechment dari trix 
      var attachment = event.attachment;

      // apakah ada file?
      if (attachment.file) {
        // Buat FormData untuk upload
        var formData = new FormData();
        // tambahkan formData dengan key dan value
        formData.append('file', attachment.file);

        // Kirim via fetch API
        fetch('{{ route('admin.upload-image') }}', {
            // method post karena mengirim data file
            method: 'POST',
            // CSRF token, token diambil dari tag head pada layout
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            // body ini yang akan di kirim ke server
            body: formData
          })
          // respone dari server diubah menjadi json
          .then(response => response.json())
          // data berisi response json
          .then(data => {
            // apakah ada data url
            if (data.url) {
              // Set URL gambar ke Trix attachment
              attachment.setAttributes({
                url: data.url,
                href: data.url
              });
            }
          })
          .catch(error => {
            console.error('Upload gagal:', error);
            attachment.remove();
            alert('Gagal mengupload gambar. Silakan coba lagi.');
          });
      }
    });

    // event ini terjadi ketika mengklik tombol "X" untuk ngeremove gambar
    document.addEventListener("trix-attachment-remove", function(event) {
      // Ambil attachment dari event
      var attachment = event.attachment;
      // Dapatkan attachement file_path dari response upload
      var path = attachment.getAttributes().url;
      // Kalau ada file_path, kirim request ke server untuk hapus
      if (path) {
        fetch('{{ route('admin.remove-image') }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
              path: path
            })
          })
          .then(response => response.json())
          .then(data => {
            console.log(data);
          })
          .catch(error => {
            console.error('Gagal menghapus gambar:', error);
          });
      }
    });
  </script>
</body>

</html>
