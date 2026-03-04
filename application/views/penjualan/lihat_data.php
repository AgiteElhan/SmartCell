<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cash-register text-primary"></i> <?php echo $header; ?>
        </h1>
        <?php echo anchor(
            'penjualan/add',
            '<i class="fa-solid fa-plus fa-sm"></i> Tambah Data',
            ['class' => 'btn btn-lg btn-primary shadow-sm mr-2']
        ); ?>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-dark">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-cash-register"></i> Data Penjualan
                </h6>
                
                <div class="d-flex align-items-end">
                    <!-- Filter Tanggal -->
                    <div class="mr-2">
                        <label class="small text-gray-600 mb-1">Dari Tanggal</label>
                        <input type="date" id="start_date" class="form-control form-control-sm">
                    </div>
                    <div class="mr-2">
                        <label class="small text-gray-600 mb-1">Sampai Tanggal</label>
                        <input type="date" id="end_date" class="form-control form-control-sm">
                    </div>
                    <div class="mr-3">
                        <button id="filterDate" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </div>

                    <!-- Dropdown Cetak -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-warning dropdown-toggle shadow-sm" type="button" 
                            id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa-solid fa-print"></i> Cetak
                        </button>
                        <div class="dropdown-menu dropdown-menu-right animated--fade-in shadow" aria-labelledby="dropdownMenuButton">
                            <h6 class="dropdown-header">Export Data:</h6>
                            <a class="dropdown-item" href="#" id="exportExcel">
                                <i class="fa fa-file-excel text-success"></i> Export Excel
                            </a>
                            <a class="dropdown-item" href="#" id="exportPDF">
                                <i class="fa-solid fa-file-pdf text-danger"></i> PDF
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
                        <input type="text" id="search" class="form-control" placeholder="Cari data penjualan...">
                    </div>
                </div>
            </div>

            <div id="table-result"></div>

            <!-- Flashdata -->
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $this->session->flashdata('success'); ?>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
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
        let search     = $('#search').val();
        let paginate   = $('#paginate').val();
        let start_date = $('#start_date').val();
        let end_date   = $('#end_date').val();

        $.ajax({
            url: "<?= base_url('penjualan/loadData'); ?>",
            type: "POST",
            data: {
                search: search,
                paginate: paginate,
                page: page,
                start_date: start_date,
                end_date: end_date
            },
            success: function (response) {
                $('#table-result').html(response);
            }
        });
    }

    // load awal
    loadData();

    // search
    $('#search').on('keyup', function () {
        page = 1;
        loadData();
    });

    // paginate
    $('#paginate').on('change', function () {
        page = 1;
        loadData();
    });

    // filter tanggal
    $('#filterDate').on('click', function () {
        page = 1;
        loadData();
    });
});

</script>

<script>
// Cetak Excel / PDF sesuai filter tanggal
$('#exportExcel').on('click', function(e){
    e.preventDefault();
    let start_date = $('#start_date').val();
    let end_date   = $('#end_date').val();
    let url = "<?= site_url('penjualan/export_excel'); ?>";
    if(start_date || end_date) {
        url += '?start_date=' + start_date + '&end_date=' + end_date;
    }
    window.open(url, '_blank');
});

$('#exportPDF').on('click', function(e){
    e.preventDefault();
    let start_date = $('#start_date').val();
    let end_date   = $('#end_date').val();
    let url = "<?= site_url('penjualan/pdf_report'); ?>";
    if(start_date || end_date) {
        url += '?start_date=' + start_date + '&end_date=' + end_date;
    }
    window.open(url, '_blank');
});


</script>

