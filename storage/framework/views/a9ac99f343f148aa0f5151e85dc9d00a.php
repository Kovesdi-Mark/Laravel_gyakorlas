

<?php $__env->startSection('content'); ?>

<?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
<div class="alert alert-warning"><?php echo e($message); ?></div>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<form action="<?php echo e(route('categories.update', $category->id)); ?>" method="post">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <fieldset>
        <label for="name">Kategória név</label>
        <input type="text" name="name" id="name" value="<?php echo e(old('name', $category->name)); ?>">
    </fieldset>
    <button type="submit">Ment</button>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\Suli\Laravel\resources\views/categories/edit.blade.php ENDPATH**/ ?>