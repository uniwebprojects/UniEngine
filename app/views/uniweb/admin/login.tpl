<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel Girişi</title>
  
  <!-- Bootstrap 5 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .admin-form {
      max-width: 400px;
      margin: 80px auto;
      padding: 30px;
      border-radius: 10px;
      background-color: #fff;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <div class="admin-form">
    <h3 class="text-center mb-4">Admin Panel Girişi</h3>
    <form id="adminLoginForm" method="POST" action="{{ route('admin.login') }}">

      {% set error = session('error') %}
      {% if error %}
          <div class="alert bg-danger text-light">{{ error }}</div>
      {% endif %}


      <div class="mb-3">
        <label for="username" class="form-label">Kullanıcı Adı</label>
        <input type="text" class="form-control" name="username" value="{{ old('username') }}">
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Şifre</label>
        <input type="password" class="form-control" name="password">
      </div>

      <div class="mb-3">
        <label for="role" class="form-label">Yetki Seviyesi</label>
        <select class="form-select" id="role">
          <option>Yönetici</option>
          <option>Editor</option>
          <option>Gözlemci</option>
        </select>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="rememberMe">
        <label class="form-check-label" for="rememberMe">Beni Hatırla</label>
      </div>

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary">Giriş Yap</button>
        <button type="reset" class="btn btn-outline-secondary">Temizle</button>
      </div>
    </form>
  </div>

  <!-- Bootstrap 5 JS CDN (Popper dahil) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
