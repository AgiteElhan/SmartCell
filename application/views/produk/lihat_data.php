<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-box"></i>
            <?php echo $header ?>
        </h1>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-dark">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fa-solid fa-box"></i> Data Produk
                </h6>
                <div class="d-flex align-items-center">
                    <?php echo anchor(
                        'produk/post',
                        '<i class="fa-solid fa-plus fa-sm"></i> Tambah Data',
                        ['class' => 'btn btn-sm btn-primary shadow-sm mr-2']
                    ); ?>

                    <div class="dropdown">
                        <button class="btn btn-sm btn-warning dropdown-toggle shadow-sm" type="button" id="dropdownMenuButton"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa-solid fa-print"></i>
                            Cetak
                        </button>
                        <div class="dropdown-menu dropdown-menu-right animated--fade-in shadow"
                            aria-labelledby="dropdownMenuButton">
                            <h6 class="dropdown-header">Export Data:</h6>
                            <a class="dropdown-item" 
                                href="<?= site_url('produk/export_excel') ?>" 
                                onclick="window.open(this.href, '_blank'); return false;">
                                <i class="fa fa-file-excel text-success"></i> 
                                Export Excel
                            </a>
                            <a class="dropdown-item"
                                href="<?= site_url('produk/pdf') ?>"
                                onclick="window.open(this.href, '_blank'); retfalse;">
                                <i class="fa-solid fa-file-pdf text-danger"></i>
                                PDF
                            </a>  
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="small text-gray-600 mb-1">Tampilkan</label>
                    <select id="paginate" class="form-control form-control-sm">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>

                <div class="col-md-9">
                    <label class="small text-gray-600 mb-1">Pencarian</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-primary text-white">
                                <i class="fa-solid fa-search"></i>
                            </span>
                        </div>
                        <input type="text" id="search" class="form-control" placeholder="Cari Produk...">
                    </div>
                </div>
            </div>

            <div id="table-result"></div>

            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <div id="table-result"></div>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {

    let page = 1;

    function loadData() {
        let search   = $('#search').val();
        let paginate = $('#paginate').val();

        $.ajax({
            url: "<?= base_url('produk/loadData'); ?>",
            type: "POST",
            data: {
                search: search,
                paginate: paginate,
                page: page
            },
            success: function (response) {
                $('#table-result').html(response);
            }
        });
    }

    // load awal
    loadData();

    // live search (reset ke halaman 1)
    $('#search').on('keyup', function () {
        page = 1;
        loadData();
    });

    // ganti jumlah data (reset ke halaman 1)
    $('#paginate').on('change', function () {
        page = 1;
        loadData();
    });

});
</script>
