<?php
function nilai($row, $field)
{
    if ($row && isset($row->$field)) {
        if($row->$field > 0){
            return number_format((float) $row->$field, 2, ',', '.');
        }else{
            return '';
        }
    }

    return '';
}
$disabled = '';
if($tipe=='view'){
    $disabled = 'disabled';
}
?>

<style>
.neraca-section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 18px 0 15px;
    color: #7389a3;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .3px;
    text-align: center;
}

.neraca-section-line {
    flex: 1;
    height: 1px;
    background: #d9e0e8;
}

.neraca-section-text {
    flex: 0 0 auto;
    white-space: nowrap;
}
</style>

<input type="hidden" name="id_neraca" value="<?= $row->id ?>">
<input type="hidden" name="tahun" value="<?= $tahun ?>">
<input type="hidden" name="kategori" value="<?= $row->fk_id_ms_kategori_neraca ?>">

<div class="alert alert-info">
    <b>Tahun:</b> <?= $tahun ?>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Kategori</label>
            <select class="form-control input-sm no-select2" name="kategori_temp" required disabled>
                <option value="<?= nilai($row, 'neraca_tahun_lalu_kredit') ?>" <?= $disabled ?>>Pilih</option>
                <?php
                    foreach ($ref_kategori as $k) {
                ?>
                <option value="<?= $k->id ?>" <?= $k->id==$row->fk_id_ms_kategori_neraca ? 'selected' : ''?>>
                    <?= '['.$k->kode.'] '.$k->nama_kategori_neraca ?></option>
                <?php
                    }
                ?>
            </select>
        </div>
    </div>

    <div class="col-md-12">
        <div class="neraca-section-title">
            <span class="neraca-section-line"></span>
            <span class="neraca-section-text">Neraca Tahun Lalu</span>
            <span class="neraca-section-line"></span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_tahun_lalu_debet">Debet</label>
            <input type="text" name="neraca_tahun_lalu_debet" id="neraca_tahun_lalu_debet"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_tahun_lalu_debet') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-6">

        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_tahun_lalu_kredit">Kredit</label>
            <input type="text" name="neraca_tahun_lalu_kredit" id="neraca_tahun_lalu_kredit"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_tahun_lalu_kredit') ?>"
                <?= $disabled ?>>
        </div>
    </div>


    <div class="col-md-12">
        <div class="neraca-section-title">
            <span class="neraca-section-line"></span>
            <span class="neraca-section-text">Neraca Mutasi</span>
            <span class="neraca-section-line"></span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_mutasi_debet">Debet</label>
            <input type="text" name="neraca_mutasi_debet" id="neraca_mutasi_debet"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_mutasi_debet') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-6">

        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_mutasi_kredit">Kredit</label>
            <input type="text" name="neraca_mutasi_kredit" id="neraca_mutasi_kredit"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_mutasi_kredit') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-12">
        <div class="neraca-section-title">
            <span class="neraca-section-line"></span>
            <span class="neraca-section-text">Neraca Percobaan</span>
            <span class="neraca-section-line"></span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_percobaan_debet">Debet</label>
            <input type="text" name="neraca_percobaan_debet" id="neraca_percobaan_debet"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_percobaan_debet') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-6">

        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_percobaan_kredit">Kredit</label>
            <input type="text" name="neraca_percobaan_kredit" id="neraca_percobaan_kredit"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_percobaan_kredit') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-12">
        <div class="neraca-section-title">
            <span class="neraca-section-line"></span>
            <span class="neraca-section-text">Neraca Sisa</span>
            <span class="neraca-section-line"></span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_sisa_debet">Debet</label>
            <input type="text" name="neraca_sisa_debet" id="neraca_sisa_debet"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_sisa_debet') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-6">

        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_sisa_kredit">Kredit</label>
            <input type="text" name="neraca_sisa_kredit" id="neraca_sisa_kredit"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_sisa_kredit') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-12">
        <div class="neraca-section-title">
            <span class="neraca-section-line"></span>
            <span class="neraca-section-text">Penyesuaian</span>
            <span class="neraca-section-line"></span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="penyesuaian_debet">Debet</label>
            <input type="text" name="penyesuaian_debet" id="penyesuaian_debet"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'penyesuaian_debet') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-6">

        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="penyesuaian_kredit">Kredit</label>
            <input type="text" name="penyesuaian_kredit" id="penyesuaian_kredit"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'penyesuaian_kredit') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-12">
        <div class="neraca-section-title">
            <span class="neraca-section-line"></span>
            <span class="neraca-section-text">Neraca Sisa Disesuaikan</span>
            <span class="neraca-section-line"></span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_sisa_disesuaikan_debet">Debet</label>
            <input type="text" name="neraca_sisa_disesuaikan_debet" id="neraca_sisa_disesuaikan_debet"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_sisa_disesuaikan_debet') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-6">

        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_sisa_disesuaikan_kredit">Kredit</label>
            <input type="text" name="neraca_sisa_disesuaikan_kredit" id="neraca_sisa_disesuaikan_kredit"
                class="form-control text-right input-rupiah"
                value="<?= nilai($row, 'neraca_sisa_disesuaikan_kredit') ?>" <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-12">
        <div class="neraca-section-title">
            <span class="neraca-section-line"></span>
            <span class="neraca-section-text">Rugi Laba</span>
            <span class="neraca-section-line"></span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="rugi_laba_debet">Debet</label>
            <input type="text" name="rugi_laba_debet" id="rugi_laba_debet" class="form-control text-right input-rupiah"
                value="<?= nilai($row, 'rugi_laba_debet') ?>" <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-6">

        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="rugi_laba_kredit">Kredit</label>
            <input type="text" name="rugi_laba_kredit" id="rugi_laba_kredit"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'rugi_laba_kredit') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-12">
        <div class="neraca-section-title">
            <span class="neraca-section-line"></span>
            <span class="neraca-section-text">Neraca Akhir</span>
            <span class="neraca-section-line"></span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_akhir_debet">Debet</label>
            <input type="text" name="neraca_akhir_debet" id="neraca_akhir_debet"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_akhir_debet') ?>"
                <?= $disabled ?>>
        </div>
    </div>

    <div class="col-md-6">

        <div class="input-group input-group-sm">
            <label class="input-group-addon" for="neraca_akhir_kredit">Kredit</label>
            <input type="text" name="neraca_akhir_kredit" id="neraca_akhir_kredit"
                class="form-control text-right input-rupiah" value="<?= nilai($row, 'neraca_akhir_kredit') ?>"
                <?= $disabled ?>>
        </div>
    </div>
</div>