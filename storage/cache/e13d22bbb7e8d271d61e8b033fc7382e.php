

<?php $__env->startSection('main'); ?>
    <!-- Ana İçerik -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <?php echo e($data->lang ?? 'dil yok'); ?>

                <h1>Hoşgeldiniz!</h1>
                <p>Bu, basit bir Bootstrap şablonu ile oluşturulmuş bir sayfadır. Burada metinler, başlıklar ve içerikler gibi temel öğeleri görebilirsiniz. Bootstrap'in sunduğu grid yapısı ile kolayca düzenlemeler yapabilirsiniz.</p>
                <p>Yukarıdaki menüden sayfalara geçiş yapabilirsiniz. Bu şablonun üzerinde oynama yaparak kendi projelerinizi oluşturabilirsiniz.</p>
            </div>
            <div class="col-md-4">
                <h2>Yan Panel</h2>
                <p>Burada yan panelin içeriği bulunuyor. Bu alanı, örneğin duyurular, haberler veya sosyal medya bağlantıları gibi ek bilgiler için kullanabilirsiniz.</p>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\mvc\app\view/main.tpl ENDPATH**/ ?>