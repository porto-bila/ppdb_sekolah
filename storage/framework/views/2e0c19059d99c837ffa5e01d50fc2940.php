<div x-data="registrationFilter()" x-init="init()">
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0">Total: <span x-text="totalRecords"></span> Pendaftaran</h5>
                            <template x-if="hasActiveFilters()">
                                <div class="mt-2">
                                    <small class="text-muted">
                                        Filter aktif: 
                                        <template x-if="filters.search">
                                            <span class="badge bg-info">Pencarian: <span x-text="filters.search"></span></span>
                                        </template>
                                        <template x-if="filters.filterJenjang">
                                            <span class="badge bg-info">Jenjang: <span x-text="filters.filterJenjang"></span></span>
                                        </template>
                                        <template x-if="filters.filterStatus">
                                            <span class="badge bg-info">Status: <span x-text="filters.filterStatus"></span></span>
                                        </template>
                                    </small>
                                </div>
                            </template>
                        </div>
                        <div class="col-md-6 text-end">
                            <a :href="exportUrl()" class="btn btn-success">
                                <i class="bi bi-file-earmark-excel me-2"></i>Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Cari</label>
                            <input type="text" 
                                   x-model="filters.search" 
                                   @input.debounce.500ms="applyFilters()"
                                   placeholder="No. Peserta, Nama, NIK..." 
                                   class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Jenjang</label>
                            <select x-model="filters.filterJenjang" 
                                    @change="applyFilters()" 
                                    class="form-select">
                                <option value="">Semua Jenjang</option>
                                <option value="TK">TK</option>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="SMK">SMK</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status Verifikasi</label>
                            <select x-model="filters.filterStatus" 
                                    @change="applyFilters()" 
                                    class="form-select">
                                <option value="">Semua Status</option>
                                <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                                <option value="Terverifikasi">Terverifikasi</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Urutkan</label>
                            <select x-model="filters.sortField" 
                                    @change="applyFilters()" 
                                    class="form-select">
                                <option value="created_at">Tanggal Daftar</option>
                                <option value="no_peserta">No. Peserta</option>
                                <option value="nama">Nama</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="button" 
                                    @click="resetFilters()" 
                                    class="btn btn-secondary">
                                <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div x-show="loading" class="text-center my-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <div id="table-container">
                        <?php echo $__env->make('admin.registration.table', ['pendaftaran' => $pendaftaran], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js" defer></script>
<script>
function registrationFilter() {
    return {
        filters: {
            search: '<?php echo e($search); ?>',
            filterJenjang: '<?php echo e($filterJenjang); ?>',
            filterStatus: '<?php echo e($filterStatus); ?>',
            sortField: '<?php echo e($sortField); ?>'
        },
        loading: false,
        totalRecords: <?php echo e($pendaftaran->total()); ?>,
        
        init() {
            console.log('Filter initialized', this.filters);
        },
        
        hasActiveFilters() {
            return this.filters.search || this.filters.filterJenjang || this.filters.filterStatus;
        },
        
        async applyFilters() {
            this.loading = true;
            
            const params = new URLSearchParams();
            if (this.filters.search) params.append('search', this.filters.search);
            if (this.filters.filterJenjang) params.append('filterJenjang', this.filters.filterJenjang);
            if (this.filters.filterStatus) params.append('filterStatus', this.filters.filterStatus);
            if (this.filters.sortField) params.append('sortField', this.filters.sortField);
            
            try {
                const response = await fetch(`<?php echo e(route('admin.registration.index')); ?>?${params.toString()}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const html = await response.text();
                document.getElementById('table-container').innerHTML = html;
                
                // Update total count from new table
                const totalMatch = html.match(/Total: (\d+) Pendaftaran/);
                if (totalMatch) {
                    this.totalRecords = parseInt(totalMatch[1]);
                }
                
                console.log('Filters applied successfully');
            } catch (error) {
                console.error('Error applying filters:', error);
            } finally {
                this.loading = false;
            }
        },
        
        resetFilters() {
            this.filters = {
                search: '',
                filterJenjang: '',
                filterStatus: '',
                sortField: 'created_at'
            };
            this.applyFilters();
        },
        
        exportUrl() {
            const params = new URLSearchParams();
            if (this.filters.filterJenjang) params.append('jenjang', this.filters.filterJenjang);
            if (this.filters.filterStatus) params.append('status', this.filters.filterStatus);
            return `<?php echo e(route('admin.registration.export')); ?>?${params.toString()}`;
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/admin/registration/list-content.blade.php ENDPATH**/ ?>