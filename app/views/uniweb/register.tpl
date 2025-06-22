{% extends 'layouts/layout.tpl' %}

{% block main %}
  <style>
      .register-container {
          background: #fff;
          padding: 30px;
          border-radius: 10px;
          width: 100%;
          max-width: 400px;
          box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      }

      h2 {
          text-align: center;
          margin-bottom: 20px;
          color: #333;
      }

      .form-group {
          margin-bottom: 15px;
      }

      label {
          display: block;
          margin-bottom: 6px;
          font-weight: bold;
          color: #555;
      }

      input {
          width: 100%;
          padding: 10px 12px;
          border: 1px solid #ccc;
          border-radius: 0;
          font-size: 14px;
          transition: border-color 0.3s;
      }

      input:focus {
          border-color: #007bff;
          outline: none;
      }

      .btn {
          width: 100%;
          padding: 12px;
          background: #007bff;
          border: none;
          color: white;
          font-size: 16px;
          border-radius: 6px;
          cursor: pointer;
          transition: background 0.3s;
      }

      .btn:hover {
          background: #0056b3;
          color: white;
      }

      .error {
          color: red;
          font-size: 14px;
          margin-bottom: 10px;
          text-align: center;
      }

      .alert {
        border-radius: 0;
      }

      .form-group .alert::before {
        content: '';
        position: absolute;
        transform: translate(-50%, -50%);
        top: -5px;
        left: 26px;
        width: 0; 
        height: 0; 
        border-left: 10px solid transparent;
        border-right: 10px solid transparent;
        border-bottom: 10px solid rgb(220,53,69);
      }
  </style>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="register-container">
          <h2>Kayıt Ol</h2>

          {% if session.hasFlash('success') %}
            <div class="alert bg-success text-light">{{ session('success') }}</div>
          {% endif %}

          {% set errors = session('errors') %}

          {% if errors.extension_error is defined %}
            <div class="alert bg-danger text-light">{{ errors.extension_error }}</div>
          {% endif %}

          <form method="post" action="{{ route('register.register') }}">
              <div class="form-group">
                  <label for="username">Kullanıcı Adı</label>
                  <input type="text" name="username" id="username" autocomplete="on">
                  {% if errors.username is defined and errors.username[0] is defined %}
                    <div class="alert bg-danger text-light">{{ errors.username[0] }}</div>
                  {% endif %}
              </div>

              <div class="form-group">
                  <label for="email">E-posta</label>
                  <input type="email" name="email" id="email" autocomplete="on">
                  {% if errors.email is defined and errors.email[0] is defined %}
                    <div class="alert bg-danger text-light">{{ errors.email[0] }}</div>
                  {% endif %}
              </div>

              <div class="form-group">
                  <label for="password">Şifre</label>
                  <input type="password" name="password" id="password" autocomplete="on">
                  {% if errors.password is defined and errors.password[0] is defined %}
                    <div class="alert bg-danger text-light">{{ errors.password[0] }}</div>
                  {% endif %}
              </div>

              <div class="form-group">
                  <label for="password2">Şifre Tekrar</label>
                  <input type="password" name="password2" id="password2" autocomplete="on">
                  {% if errors.password2 is defined and errors.password2[0] is defined %}
                    <div class="alert bg-danger text-light">{{ errors.password2[0] }}</div>
                  {% endif %}
              </div>

              <button type="submit" class="btn">Kayıt Ol</button>
          </form>
      </div>
    </div>
  </div>

  <script>
    document.querySelectorAll('.form-group input').forEach(input => {
      const group = input.closest('.form-group');
      const alertBox = group?.querySelector('.alert');

      const toggleAlert = () => {
        if (!alertBox) return;
        if (input.value.trim() !== '') {
          alertBox.style.display = 'none';
        } else {
          alertBox.style.display = 'block';
        }
      };

      input.addEventListener('focus', toggleAlert);
      input.addEventListener('input', toggleAlert);
      input.addEventListener('blur', toggleAlert);

      toggleAlert();
    });
  </script>






{% endblock %}
