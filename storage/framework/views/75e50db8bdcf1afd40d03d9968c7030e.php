

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h5 class="mb-0">Daftar Barang</h5>
        <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary btn-sm">+ Tambah Barang</a>
    </div>
    <div class="card-body">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <form action="<?php echo e(route('products.index')); ?>" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari kode, nama barang, atau kategori..." value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Cari</button>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($products->firstItem() + $index); ?></td>
                    <td><?php echo e($product->kode_barang); ?></td>
                    <td><?php echo e($product->nama_barang); ?></td>
                    <td><?php echo e($product->kategori); ?></td>
                    <td><?php echo e($product->stok); ?></td>
                    <td>Rp <?php echo e(number_format($product->harga, 0, ',', '.')); ?></td>
                    <td>
                        <form action="<?php echo e(route('products.destroy', $product->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            <a href="<?php echo e(route('products.edit', $product->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        <?php echo e(request('search') ? 'Data dengan kata kunci "' . request('search') . '" tidak ditemukan.' : 'Belum ada data barang.'); ?>

                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-3">
            <?php echo e($products->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('products.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\inventaris-app\resources\views/products/index.blade.php ENDPATH**/ ?>