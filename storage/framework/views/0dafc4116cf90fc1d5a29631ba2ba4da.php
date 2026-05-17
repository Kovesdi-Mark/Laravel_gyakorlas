

<?php $__env->startSection('content'); ?>
<h1>Kategóriák</h1>

<?php if(session('success')): ?>
<div class="alert alert-success">
    <?php echo e(session('success')); ?>

</div>
<?php endif; ?>

<ul>
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li class='actions'>
        <?php echo e($category->name); ?>

        <a href="<?php echo e(route('categories.show', $category->id)); ?>" class="button">Megjelenít</a>
        <a href="<?php echo e(route('categories.edit', $category->id)); ?>" class="button">Szerkesztés</a>
        <form action="<?php echo e(route('categories.destroy', $category->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="danger" onclick="return confirm('Tutira töröljük?')">Törlés</button>
        </form>
    </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\Suli\Laravel\resources\views/categories/index.blade.php ENDPATH**/ ?>