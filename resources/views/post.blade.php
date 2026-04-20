<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Posts</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    body {
      background: #f3f3f3;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 40px 0;
    }

    .post-container {
      background: #fff;
      max-width: 700px;
      margin: 40px auto;
      padding: 32px 28px 36px 28px;
      border-radius: 10px;
      box-shadow: 0 2px 16px 0 #e2e2e2;
      margin-bottom: 32px;
    }

    .post-title {
      font-size: 2.2rem;
      font-weight: 700;
      color: #222831;
      margin-bottom: 14px;
    }

    .post-meta {
      color: #888;
      font-size: 1rem;
      margin-bottom: 24px;
    }

    .post-content {
      font-size: 1.12rem;
      line-height: 1.7;
      color: #313131;
    }

    .post-image {
      display: block;
      max-width: 100%;
      margin: 18px auto 32px auto;
      border-radius: 8px;
      box-shadow: 0 2px 8px 0 #e4e4e4;
    }

    hr {
      margin: 34px 0;
      border: none;
      border-top: 1.5px solid #ececec;
    }

    .posts-header {
      max-width: 700px;
      margin: 0 auto 24px auto;
      text-align: center;
      font-size: 2rem;
      color: #222831;
      font-weight: 600;
    }
  </style>
</head>

<body>
  <div class="posts-header">
    Daftar Artikel
  </div>

  @foreach ($posts as $post)
    <div class="post-container">
      <div class="post-content">
        <p>{!! $post->content !!}</p>
      </div>
    </div>
  @endforeach
</body>

</html>
