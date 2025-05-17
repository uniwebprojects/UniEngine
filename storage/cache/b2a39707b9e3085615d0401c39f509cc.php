

<?php $__env->startSection('main'); ?>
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
          border-radius: 6px;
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
      }

      .error {
          color: red;
          font-size: 14px;
          margin-bottom: 10px;
          text-align: center;
      }

      .alert {
        border-radius: 0 0 5px 5px;
      }
  </style>


  

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="register-container">
          <h2>Kayıt Ol</h2>

          <?php if(session('success')): ?>
            <div class="alert bg-success text-light"><?php echo e(session()->getFlash('success')); ?></div>
          <?php endif; ?>

          <?php if(session('errors')): ?>
              <?php
                $errors = session()->getFlash('errors')
              ?>
          <?php endif; ?>

          <form method="post">
              <div class="form-group">
                  <label for="username">Kullanıcı Adı</label>
                  <input type="text" name="username" id="username">
                  <?php if(isset($errors['username'][0])): ?>
                    <div class="alert bg-danger text-light"><?php echo e($errors['username'][0]); ?></div>
                  <?php endif; ?>
              </div>

              <div class="form-group">
                  <label for="email">E-posta</label>
                  <input type="email" name="email" id="email">
                  <?php if(isset($errors['email'][0])): ?>
                    <div class="alert bg-danger text-light"><?php echo e($errors['email'][0]); ?></div>
                  <?php endif; ?>
              </div>

              <div class="form-group">
                  <label for="password">Şifre</label>
                  <input type="password" name="password" id="password">
                  <?php if(isset($errors['password'][0])): ?>
                    <div class="alert bg-danger text-light"><?php echo e($errors['password'][0]); ?></div>
                  <?php endif; ?>
              </div>

              <div class="form-group">
                  <label for="password2">Şifre Tekrar</label>
                  <input type="password" name="password2" id="password2">
                  <?php if(isset($errors['password2'][0])): ?>
                    <div class="alert bg-danger text-light"><?php echo e($errors['password2'][0]); ?></div>
                  <?php endif; ?>
              </div>

              <button type="submit" class="btn">Kayıt Ol</button>
          </form>
      </div>
    </div>
  </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\mvc\app\view/register.tpl ENDPATH**/ ?>