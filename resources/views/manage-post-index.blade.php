<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Admin - Manage Posts</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    body {
      background: #f4f6fb;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      border-radius: 10px;
      padding: 32px 24px;
      box-shadow: 0 2px 12px 0 #e2e6ed;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 28px;
    }

    .header-title {
      font-size: 2rem;
      font-weight: bold;
      color: #26365e;
    }

    .add-btn {
      padding: 10px 22px;
      border: none;
      background-color: #4566d6;
      color: #fff;
      font-size: 1.07rem;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.18s;
      font-weight: 500;
    }

    .add-btn:hover {
      background: #2744ab;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      background: #fff;
      border-radius: 6px;
      overflow: hidden;
    }

    th,
    td {
      padding: 13px 12px;
      text-align: left;
    }

    thead th {
      background: #f0f3fa;
      color: #4566d6;
      font-size: 1.05rem;
      font-weight: 600;
      border-bottom: 2px solid #e8eaf1;
    }

    tbody td {
      border-bottom: 1px solid #f2f2f2;
      color: #293046;
      font-size: 1rem;
      vertical-align: middle;
    }

    tbody tr:last-child td {
      border-bottom: none;
    }

    .actions {
      display: flex;
      gap: 8px;
    }

    .action-btn {
      padding: 7px 15px;
      font-size: 0.97rem;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      color: #fff;
      transition: background 0.14s;
      text-decoration: none;
      display: inline-block;
    }

    .edit-btn {
      background: #ffa426;
    }

    .edit-btn:hover {
      background: #c97d00;
    }

    .delete-btn {
      background: #e85050;
    }

    .delete-btn:hover {
      background: #b02424;
    }

    .view-btn {
      background: #3bb077;
    }

    .view-btn:hover {
      background: #229356;
    }

    @media (max-width: 650px) {
      .container {
        padding: 8px 3vw;
      }

      .header-title {
        font-size: 1.23rem;
      }

      table,
      th,
      td {
        font-size: 0.97rem;
      }

      .add-btn {
        font-size: 0.95rem;
        padding: 9px 12px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header">
      <div class="header-title">Admin - Manage Posts</div>
      <a href="{{ route('admin.posts-create') }}" class="add-btn">+ Add Post</a>
    </div>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Content</th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($posts as $index => $post)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{!! Str::limit($post->content, 70) !!}</td>
            <td>
              <div class="actions" style="justify-content:center;">
                <a class="action-btn edit-btn" href="{{ route('admin.posts-edit', $post->id) }}">Edit</a>
                <form action="{{ route('admin.posts-delte', $post->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="action-btn delete-btn" style="border:none;">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</body>

</html>
