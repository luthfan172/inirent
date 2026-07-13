
<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <!-- Flash Messages -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Management Customer</h4>
                <p class="text-muted small mb-0">Kelola data pelanggan dan riwayat pendaftaran</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo site_url('admin/customer/tambah'); ?>" class="btn btn-custom btn-mobile-icon">
                    <i class="fas fa-plus me-2"></i> <span>Tambah</span>
                </a>
            </div>
        </div>
        
        <!-- Statistics Summary (Optional style consistency) -->
        <div class="row g-4 mb-5">
            <div class="col-xl-4 col-md-6">
                <div class="stat-card users">
                    <div class="icon-circle">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h6>Total Customer</h6>
                        <h3><?php echo count($customers); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customers Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Pelanggan</th>
                                <th>Email</th>
                                <th>No. Telepon</th>
                                <th>Alamat</th>
                                <th>Tanggal Daftar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($customers)): ?>
                                <?php foreach($customers as $customer): ?>
                                    <tr>
                                        <td><span class="text-muted">#<?php echo str_pad($customer->id_customer, 4, '0', STR_PAD_LEFT); ?></span></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-3" style="width: 38px; height: 38px;">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div class="fw-bold"><?php echo $customer->nama; ?></div>
                                            </div>
                                        </td>
                                        <td><?php echo $customer->email; ?></td>
                                        <td><?php echo $customer->no_telepon; ?></td>
                                        <td class="text-truncate" style="max-width: 200px;"><?php echo $customer->alamat; ?></td>
                                        <td><?php echo date('d M Y', strtotime($customer->created_at ?? 'now')); ?></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="<?php echo site_url('admin/customer/detail/' . $customer->id_customer); ?>" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo site_url('admin/customer/edit/' . $customer->id_customer); ?>" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted opacity-50 mb-3"><i class="fas fa-users-slash fa-3x"></i></div>
                                        <h5>Tidak ada data customer</h5>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if(isset($pagination)): ?>
                    <div class="mt-4">
                        <?php echo $pagination; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>