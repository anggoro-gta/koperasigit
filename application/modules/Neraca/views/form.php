<style>
.table-responsive {
    overflow-x: auto;
    position: relative;
}

.table-neraca {
    min-width: 1500px;
    border-collapse: separate;
    border-spacing: 0;
}

/* Freeze kolom pertama pada body */
.table-neraca tbody tr>td:first-child,
.table-neraca tbody tr>th:first-child {
    position: sticky;
    left: 0;
    z-index: 5;
    background: #f9f9f9;
    font-weight: 700;
    min-width: 130px;
    box-shadow: 2px 0 4px rgba(0, 0, 0, 0.08);
}

/* Freeze header BULAN */
.table-neraca thead tr:first-child>th:first-child {
    position: sticky;
    left: 0;
    z-index: 10;
    background: #ffffff;
    min-width: 130px;
    box-shadow: 2px 0 4px rgba(0, 0, 0, 0.08);
}

/* Supaya warna tetap rapi saat hover/striped */
.table-neraca tbody tr:nth-child(odd)>td:first-child,
.table-neraca tbody tr:nth-child(odd)>th:first-child {
    background: #f9f9f9;
}

.table-neraca tbody tr:nth-child(even)>td:first-child,
.table-neraca tbody tr:nth-child(even)>th:first-child {
    background: #ffffff;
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
</style>
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>BKU Neraca</h3>
        </div>

        <div class="title_right">
            <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
                <div class="input-group"></div>
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <ul class="nav navbar-left panel_toolbox">
                        <div class="pull-left">
                            <a onclick="window.history.back()" class="btn btn-sm btn-warning"><i
                                    class="glyphicon glyphicon-chevron-left"></i> kembali</a>
                        </div>
                    </ul>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br />
                    <form action="<?= $action; ?>" method="post" id="demo-form2" data-parsley-validate
                        class="form-horizontal form-label-left">
                        <div class="form-group required">
                            <label class="control-label col-md-5 col-sm-3 col-xs-12" for="last-name">Tahun</label>
                            <div class="col-md-2 col-sm-6 col-xs-12">
                                <select name="tahun" id="tahun" required class="form-control col-md-7 col-xs-12"
                                    <?= !empty($tahun) ? 'disabled' : '' ?>>
                                    <option value="">Pilih Tahun</option>
                                    <?php
                                        $tahun_mulai = 2023;
                                        $tahun_akhir = (int) date('Y');
                                        $tahun_terpilih = (string) ($tahun ?? '');

                                        for ($tahun_option = $tahun_akhir; $tahun_option >= $tahun_mulai; $tahun_option--):
                                    ?>
                                    <option value="<?= $tahun_option ?>"
                                        <?= $tahun_terpilih === (string) $tahun_option ? 'selected' : '' ?>>
                                        <?= $tahun_option ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <hr>

                        <button type="button" class="btn btn-sm btn-success hidden" id="tambah_neraca"
                            onclick="formModalTambah(`add`)">
                            <i class="glyphicon glyphicon-plus"></i> Tambah Neraca
                        </button>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-neraca" style="font-size: 8pt">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="text-center">KODE</th>
                                        <th rowspan="2" class="text-center">NAMA PERKIRAAN</th>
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
                                <tbody id="tbody-neraca">
                                    <tr>
                                        <td colspan="19" class="text-center text-muted">
                                            Silakan pilih tahun terlebih dahulu.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="modalFormNeraca" tabindex="-1" role="dialog" aria-labelledby="modalFormNeracaLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form id="formNeraca" method="post" action="<?= base_url('Neraca/save_modal') ?>">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                    <h4 class="modal-title" id="modalFormNeracaLabel">
                        Input Neraca
                    </h4>
                </div>

                <div class="modal-body" id="modalFormNeracaBody">
                    <div class="text-center">
                        Memuat form...
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success btn-simpan">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
<script>
$(document).ready(function() {

    $('#tahun').on('change', function() {
        var tahun = $(this).val();

        if (tahun == '') {
            $('#judul-tahun').html('SILAKAN PILIH TAHUN');

            $('#tbody-neraca').html(`
                <tr>
                    <td colspan="19" class="text-center text-muted">
                        Silakan pilih tahun terlebih dahulu.
                    </td>
                </tr>
            `);

            return;
        }

        $.ajax({
            url: "<?= base_url('Neraca/get_form') ?>",
            type: "POST",
            dataType: "json",
            data: {
                tahun: tahun
            },
            beforeSend: function() {
                $('#judul-tahun').html('MEMUAT DATA...');

                $('#tbody-neraca').html(`
                    <tr>
                        <td colspan="19" class="text-center">
                            <i class="glyphicon glyphicon-refresh"></i> Memuat data...
                        </td>
                    </tr>
                `);
            },
            success: function(res) {
                if (res.status == 'success') {
                    $('#tbody-neraca').html(res.html);
                    if (res.btn_tambah_neraca != 'hidden') {
                        $('#tambah_neraca').removeClass('hidden');
                    } else {
                        $('#tambah_neraca').removeClass('hidden').addClass('hidden');
                    }
                } else {
                    $('#tbody-neraca').html(`
                        <tr>
                            <td colspan="19" class="text-center text-danger">
                                ${res.message}
                            </td>
                        </tr>
                    `);
                }
            },
            error: function() {
                $('#tambah_neraca').addClass('hidden');
                $('#tbody-neraca').html(`
                    <tr>
                        <td colspan="19" class="text-center text-danger">
                            Gagal mengambil data periode.
                        </td>
                    </tr>
                `);
            }
        });
    });

    // otomatis load detail ketika masuk dari tombol View
    if ($('#tahun').val() !== '') {
        $('#tahun').trigger('change');
    }

});

function formModalTambah(tipe) {
    $('#modalFormNeraca').modal('show');

    $('#modalFormNeracaBody').html(`
        <div class="text-center">
            <i class="glyphicon glyphicon-refresh"></i> Memuat form...
        </div>
    `);

    let tahun = $('#tahun').val();

    $.ajax({
        url: "<?= base_url('Neraca/form_modal') ?>",
        type: "POST",
        data: {
            tahun: tahun,
            tipe: tipe
        },
        success: function(html) {
            // console.log(html)
            $('#modalFormNeracaBody').html(html);
            if (tipe === 'add' || tipe === 'edit') {
                $('.btn-simpan').show();
            } else {
                $('.btn-simpan').hide(); // Sembunyikan jika tipe = 'detail' / 'view'
            }
        },
        error: function() {
            $('#modalFormNeracaBody').html(`
                <div class="alert alert-danger">
                    Gagal memuat form neraca.
                </div>
            `);
        }
    });
}

function formModalEdit(tahun, idNeraca, tipe) {
    $('#modalFormNeraca').modal('show');

    $('#modalFormNeracaBody').html(`
        <div class="text-center">
            <i class="glyphicon glyphicon-refresh"></i> Memuat form...
        </div>
    `);

    $.ajax({
        url: "<?= base_url('Neraca/form_modal') ?>",
        type: "POST",
        data: {
            tahun: tahun,
            id_neraca: idNeraca,
            tipe: tipe
        },
        success: function(html) {
            // console.log(html)
            $('#modalFormNeracaBody').html(html);
            if (tipe === 'add' || tipe === 'edit') {
                $('.btn-simpan').show();
            } else {
                $('.btn-simpan').hide(); // Sembunyikan jika tipe = 'detail' / 'view'
            }
        },
        error: function() {
            $('#modalFormNeracaBody').html(`
                <div class="alert alert-danger">
                    Gagal memuat form neraca.
                </div>
            `);
        }
    });
}

$(document).on('input', '.input-rupiah', function() {
    let value = $(this).val();

    value = value.replace(/[^0-9,]/g, '');

    let parts = value.split(',');
    let angka = parts[0].replace(/\D/g, '');
    let desimal = parts[1] !== undefined ? ',' + parts[1].substring(0, 2) : '';

    angka = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    $(this).val(angka + desimal);
});

$(document).on('submit', '#formNeraca', function(e) {
    e.preventDefault();

    $.ajax({
        url: $('#formNeraca').attr('action'),
        type: 'POST',
        data: $('#formNeraca').serialize(),
        dataType: 'json',
        beforeSend: function() {
            $('#formNeraca button[type="submit"]').prop('disabled', true).text(
                'Menyimpan...');
        },
        success: function(res) {
            $('#formNeraca button[type="submit"]').prop('disabled', false).text(
                'Simpan');

            if (res.status == 'success') {
                $('#modalFormNeraca').modal('hide');

                // reload tabel periode yang sedang aktif
                $('#tahun').trigger('change');
            } else {
                alert(res.message);
            }
        },
        error: function() {
            $('#formNeraca button[type="submit"]').prop('disabled', false).text(
                'Simpan');
            alert('Terjadi kesalahan saat menyimpan data.');
        }
    });
});
</script>