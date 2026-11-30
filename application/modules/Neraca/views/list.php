<style>
.row-migrasi {
    display: flex;
    align-items: center;
}

.row-migrasi>div {
    padding-left: 5px;
    padding-right: 5px;
}

.migrasi-icon {
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #73879C;
}

.migrasi-icon i {
    font-size: 18px;
}

@media (max-width: 480px) {
    .row-migrasi .form-control {
        font-size: 12px;
        padding-left: 6px;
        padding-right: 6px;
    }

    .migrasi-icon i {
        font-size: 16px;
    }
}
</style>
<style>
.table-responsive {
    position: relative;
    overflow-x: visible;
}

.table-neraca {
    min-width: 1800px;
    border-collapse: separate;
    border-spacing: 0;
}

/* Lebar kolom freeze */
.table-neraca .freeze-no {
    min-width: 60px;
    width: 60px;
}

.table-neraca .freeze-tahun {
    min-width: 80px;
    width: 80px;
}

/* Freeze kolom No */
.table-neraca th.freeze-no,
.table-neraca td.freeze-no {
    position: sticky;
    left: 0;
    z-index: 8;
    background: #fff;
    box-shadow: 2px 0 3px rgba(0, 0, 0, 0.08);
}

/* Freeze kolom Tahun */
.table-neraca th.freeze-tahun,
.table-neraca td.freeze-tahun {
    position: sticky;
    left: 60px;
    z-index: 8;
    background: #fff;
    box-shadow: 2px 0 3px rgba(0, 0, 0, 0.08);
}

/* Header harus lebih tinggi z-index */
.table-neraca thead th.freeze-no,
.table-neraca thead th.freeze-tahun {
    z-index: 20;
    background: #fff;
}

/* Supaya warna striped tetap rapi */
.table-neraca tbody tr:nth-child(odd) td.freeze-no,
.table-neraca tbody tr:nth-child(odd) td.freeze-tahun {
    background: #f9f9f9;
}

.table-neraca tbody tr:nth-child(even) td.freeze-no,
.table-neraca tbody tr:nth-child(even) td.freeze-tahun {
    background: #fff;
}

/* Lebar kolom Action */
.table-neraca .freeze-action {
    min-width: 90px;
    width: 90px;
}

/* Freeze kolom Action di kanan */
.table-neraca th.freeze-action,
.table-neraca td.freeze-action {
    position: sticky;
    right: 0;
    z-index: 9;
    background: #fff;
    box-shadow: -2px 0 3px rgba(0, 0, 0, 0.08);
    white-space: nowrap;
}

/* Header action lebih tinggi */
.table-neraca thead th.freeze-action {
    z-index: 21;
    background: #fff;
}

/* Supaya warna striped tetap rapi */
.table-neraca tbody tr:nth-child(odd) td.freeze-action {
    background: #f9f9f9;
}

.table-neraca tbody tr:nth-child(even) td.freeze-action {
    background: #fff;
}

.table-neraca tfoot th {
    background: #eef3f7;
    border-top: 2px solid #d8dee6;
    color: #2A3F54;
    font-weight: bold;
    vertical-align: middle;
}

.table-neraca tfoot th.freeze-no,
.table-neraca tfoot th.freeze-tahun {
    z-index: 22;
    background: #eef3f7;
}

.table-neraca tfoot th.freeze-action {
    z-index: 23;
    background: #eef3f7;
}

.dataTables_wrapper {
    width: 100%;
}

.dataTables_scroll {
    width: 100%;
}

.dataTables_scrollBody {
    overflow-x: auto !important;
    overflow-y: hidden !important;
}
</style>
<div class="page-title">
    <div class="title_left">
        <h3>Neraca</h3>
    </div>
</div>
<div class="clearfix"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <strong>Sukses!</strong> <?php echo $this->session->flashdata('success') ?>
        </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <strong>Error!</strong> <?php echo $this->session->flashdata('error') ?>
        </div>
        <?php endif; ?>
        <?php
            if(count($list_tahun)>0) :
        ?>
        <div class="x_panel">
            <div class="x_title">
                <span><i class="glyphicon glyphicon-filter"></i> Filter</span>
                <div class="clearfix"></div>
            </div>

            <?php $default_tahun = 2024; ?>
            <select name="tahun" id="tahun" class="form-control no-select2" style="width: 180px;" required>
                <option value="<?= $default_tahun ?>" selected><?= $default_tahun ?></option>
                <?php foreach ($list_tahun as $th): ?>
                <?php if ((int) $th->tahun === $default_tahun) continue; ?>
                <option value="<?= $th->tahun ?>"><?= $th->tahun ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php
            endif;    
        ?>

        <div class="x_panel">
            <div class="x_title">
                <h2>List</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <div class="pull-right">
                        <a href="<?= $act_add?>" class="btn btn-sm btn-success"><i class="glyphicon glyphicon-plus"></i>
                            Tambah</a>
                    </div>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <br />
                <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-neraca" id="example2"
                            style="width: 100%; font-size: 9pt">
                            <thead>
                                <tr>
                                    <th rowspan="2" width="5%" class="freeze-no text-center">No</th>
                                    <th rowspan="2" class="text-center freeze-tahun">
                                        TAHUN
                                    </th>
                                    <th colspan="2" class="text-center">NERACA TAHUN LALU</th>
                                    <th colspan="2" class="text-center">NERACA MUTASI</th>
                                    <th colspan="2" class="text-center">NERACA PERCOBAAN</th>
                                    <th colspan="2" class="text-center">NERACA SISA</th>
                                    <th colspan="2" class="text-center">PENYESUAIAN</th>
                                    <th colspan="2" class="text-center">NERACA SISA DISESUAIKAN</th>
                                    <th colspan="2" class="text-center">RUGI LABA</th>
                                    <th colspan="2" class="text-center">NERACA AKHIR</th>
                                    <th rowspan="2" class="text-center freeze-action">AKSI</th>
                                </tr>
                                <tr>
                                    <th class="text-center">DEBET</th>
                                    <th class="text-center">KREDIT</th>
                                    <th class="text-center">DEBET</th>
                                    <th class="text-center">KREDIT</th>
                                    <th class="text-center">DEBET</th>
                                    <th class="text-center">KREDIT</th>
                                    <th class="text-center">DEBET</th>
                                    <th class="text-center">KREDIT</th>
                                    <th class="text-center">DEBET</th>
                                    <th class="text-center">KREDIT</th>
                                    <th class="text-center">DEBET</th>
                                    <th class="text-center">KREDIT</th>
                                    <th class="text-center">DEBET</th>
                                    <th class="text-center">KREDIT</th>
                                    <th class="text-center">DEBET</th>
                                    <th class="text-center">KREDIT</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th class="freeze-no"></th>
                                    <th class="text-center freeze-tahun">TOTAL</th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="freeze-action"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function() {
    var t = $("#example2").DataTable({
        scrollX: true,
        autoWidth: false,
        initComplete: function() {
            var api = this.api();
            $('#mytable_filter input')
                .off('.DT')
                .on('keyup.DT', function(e) {
                    if (e.keyCode == 13) {
                        api.search(this.value).draw();
                    }
                });
        },
        'oLanguage': {
            "sProcessing": "Sedang memproses...",
            "sLengthMenu": "Tampilkan _MENU_ entri",
            "sZeroRecords": "Tidak ditemukan data yang sesuai",
            "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
            "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
            "sInfoPostFix": "",
            "sSearch": "Cari:",
            "sUrl": "",
            "oPaginate": {
                "sFirst": "<<",
                "sPrevious": "<",
                "sNext": ">",
                "sLast": ">>"
            }
        },
        processing: true,
        serverSide: true,
        "pageLength": 10,
        ajax: {
            "url": "<?= base_url()?>Neraca/getDatatables",
            "type": "POST",
            data: function(d) {
                d.tahun = $('#tahun').val();
            }
        },
        columns: [{
                data: 'no',
                orderable: false,
                className: 'text-center freeze-no'
            },
            {
                data: 'tahun',
                orderable: false,
                className: 'text-center freeze-tahun'
            },
            {
                data: 'neraca_tahun_lalu_debet',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_tahun_lalu_kredit',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_mutasi_debet',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_mutasi_kredit',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_percobaan_debet',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_percobaan_kredit',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_sisa_debet',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_sisa_kredit',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'penyesuaian_debet',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'penyesuaian_kredit',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_sisa_disesuaikan_debet',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_sisa_disesuaikan_kredit',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'rugi_laba_debet',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'rugi_laba_kredit',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_akhir_debet',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'neraca_akhir_kredit',
                orderable: false,
                className: 'text-right'
            },
            {
                data: 'action',
                orderable: false,
                searchable: false,
                className: 'text-center freeze-action'
            }
        ],
        order: [
            [0, 'asc']
        ],
        rowCallback: function(row, data, iDisplayIndex) {
            var info = this.fnPagingInfo();
            var page = info.iPage;
            var length = info.iLength;
            var index = page * length + (iDisplayIndex + 1);
            $('td:eq(0)', row).html(index);
        },
        footerCallback: function() {
            var api = this.api();
            var json = api.ajax.json() || {};
            var totals = json.totals || {};
            var footerColumns = {
                2: 'neraca_tahun_lalu_debet',
                3: 'neraca_tahun_lalu_kredit',
                4: 'neraca_mutasi_debet',
                5: 'neraca_mutasi_kredit',
                6: 'neraca_percobaan_debet',
                7: 'neraca_percobaan_kredit',
                8: 'neraca_sisa_debet',
                9: 'neraca_sisa_kredit',
                10: 'penyesuaian_debet',
                11: 'penyesuaian_kredit',
                12: 'neraca_sisa_disesuaikan_debet',
                13: 'neraca_sisa_disesuaikan_kredit',
                14: 'rugi_laba_debet',
                15: 'rugi_laba_kredit',
                16: 'neraca_akhir_debet',
                17: 'neraca_akhir_kredit'
            };

            $.each(footerColumns, function(columnIndex, totalKey) {
                $(api.column(columnIndex).footer()).html(totals[totalKey] || '-');
            });
        }
    });

    $('#tahun').on('change', function() {
        t.ajax.reload();
    });
});
</script>
