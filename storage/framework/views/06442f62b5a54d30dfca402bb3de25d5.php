

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Edit Data Barang</h5>
    </div>
    <div class="card-body">
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('products.update', $product->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" value="<?php echo e(old('kode_barang', $product->kode_barang)); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" value="<?php echo e(old('nama_barang', $product->nama_barang)); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="Elektronik" <?php echo e(old('kategori', $product->kategori) == 'Elektronik' ? 'selected' : ''); ?>>Elektronik</option>
                    <option value="Alat Tulis" <?php echo e(old('kategori', $product->kategori) == 'Alat Tulis' ? 'selected' : ''); ?>>Alat Tulis</option>
                    <option value="Furniture" <?php echo e(old('kategori', $product->kategori) == 'Furniture' ? 'selected' : ''); ?>>Furniture</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="<?php echo e(old('stok', $product->stok)); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?php echo e(old('harga', $product->harga)); ?>" required>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('products.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\inventaris-app\resources\views/products/edit.blade.php ENDPATH**/ ?>