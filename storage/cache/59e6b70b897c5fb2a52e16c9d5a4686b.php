

<?php $__env->startSection('main'); ?>
  <style>
    body {
      background-color: #f8f9fa;
    }

    .contact-form {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #0d6efd;
    }
  </style>

  

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="contact-form">
          <h2 class="mb-4"><?php echo e(lang('contact_heading')); ?></h2>
    			<?php if(session('success')): ?>
    				<div class="alert bg-success text-light"><?php echo e(session()->getFlash('success')); ?></div>
    			<?php endif; ?>

          <?php if(session('errors')): ?>
              <?php $__currentLoopData = session()->getFlash('errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $messages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <div class="alert bg-danger text-light"><?php echo e($message); ?></div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php endif; ?>
          <form id="contactForm" method="POST" action="<?php echo e(route('contact.send')); ?>">
            <input type="hidden" name="csrf_token" value="6c7cd48ad3071ba556506fc648fe3e171402bcad98b201b9713a044aca7ac970">
            <div class="mb-3">
              <label for="name" class="form-label"><?php echo e(lang('contact_full_name')); ?></label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label"><?php echo e(lang('contact_email')); ?></label>
              <input type="text" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
              <label for="message" class="form-label"><?php echo e(lang('contact_message')); ?></label>
              <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" name="send"><?php echo e(lang('contact_send')); ?></button>
            <div class="mt-3" id="formMessage" style="display:none;"></div>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\mvc\app\view/contact.tpl ENDPATH**/ ?>