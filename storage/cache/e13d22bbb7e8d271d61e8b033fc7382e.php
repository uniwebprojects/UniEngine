

<?php $__env->startSection('title', $data->title ?? 'Ana sehife'); ?>

<?php $__env->startSection('body'); ?>
	<?php echo e($data->name ?? 'not found user'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\mvc\app\view/main.tpl ENDPATH**/ ?>