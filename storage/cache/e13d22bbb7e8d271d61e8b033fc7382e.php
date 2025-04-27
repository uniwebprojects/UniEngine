

<?php $__env->startSection('title', $data->title ?? 'Ana sehife'); ?>

<?php $__env->startSection('body'); ?>
	<?php if(session('success')): ?>
		<?php echo e(session()->getFlash('success')); ?>

	<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\mvc\app\view/main.tpl ENDPATH**/ ?>