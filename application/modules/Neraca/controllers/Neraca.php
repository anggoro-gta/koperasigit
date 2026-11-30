<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Neraca extends CI_Controller {
	protected $table;
	
	function __construct(){
		parent::__construct();
		$this->load->library('datatables');
		$this->load->model('MNeraca');
		$this->table = 't_cb_neraca';
	}

	public function index()
	{
		$data = array();
		$data['Neraca'] = 'active';
		$data['act_add'] = base_url().'Neraca/create';

		$data['list_tahun'] = $this->db
			->select('tahun')
			->from($this->table)
			->group_by('tahun')
			->order_by('tahun', 'ASC')
			->get()
			->result();

		$this->template->load('Homeadmin/templateadmin','Neraca/list',$data);
	}

	public function getDatatables()
	{
		header('Content-Type: application/json');

		$tahun = $this->input->post('tahun', true);
		$tahun = !empty($tahun) ? (int) $tahun : 2024;

		$draw   = (int) $this->input->post('draw');
		$start  = (int) $this->input->post('start');
		$length = (int) $this->input->post('length');

		if ($length <= 0) {
			$length = 10;
		}

		$listRekap = $this->_getRekapTahunan($tahun);

		$data = array();

		foreach ($listRekap as $row) {

			$tahunRow = $row->tahun;

			$urlView = base_url('Neraca/create') . '?tahun=' . urlencode($tahunRow);

			$buttonView = '
				<a href="'.$urlView.'" class="btn btn-xs btn-info">
					<i class="glyphicon glyphicon-eye-open"></i> View
				</a>
			';

			$data[] = array(
				'id'                                 => $tahunRow,
				'tahun'                              => $tahunRow,

				'neraca_tahun_lalu_debet'            => $this->_rupiah($row->neraca_tahun_lalu_debet),
				'neraca_tahun_lalu_kredit'           => $this->_rupiah($row->neraca_tahun_lalu_kredit),

				'neraca_mutasi_debet'                => $this->_rupiah($row->neraca_mutasi_debet),
				'neraca_mutasi_kredit'               => $this->_rupiah($row->neraca_mutasi_kredit),
				'neraca_percobaan_debet'             => $this->_rupiah($row->neraca_percobaan_debet),
				'neraca_percobaan_kredit'            => $this->_rupiah($row->neraca_percobaan_kredit),

				'neraca_sisa_debet'                  => $this->_rupiah($row->neraca_sisa_debet),
				'neraca_sisa_kredit'                 => $this->_rupiah($row->neraca_sisa_kredit),
				'penyesuaian_debet'                  => $this->_rupiah($row->penyesuaian_debet),
				'penyesuaian_kredit'                 => $this->_rupiah($row->penyesuaian_kredit),
				'neraca_sisa_disesuaikan_debet'      => $this->_rupiah($row->neraca_sisa_disesuaikan_debet),
				'neraca_sisa_disesuaikan_kredit'     => $this->_rupiah($row->neraca_sisa_disesuaikan_kredit),

				'rugi_laba_debet'                    => $this->_rupiah($row->rugi_laba_debet),
				'rugi_laba_kredit'                   => $this->_rupiah($row->rugi_laba_kredit),
				'neraca_akhir_debet'                 => $this->_rupiah($row->neraca_akhir_debet),
				'neraca_akhir_kredit'                => $this->_rupiah($row->neraca_akhir_kredit),

				'neraca_tahun_lalu_debet_raw'        => (float) $row->neraca_tahun_lalu_debet,
				'neraca_tahun_lalu_kredit_raw'       => (float) $row->neraca_tahun_lalu_kredit,
				'neraca_mutasi_debet_raw'            => (float) $row->neraca_mutasi_debet,
				'neraca_mutasi_kredit_raw'           => (float) $row->neraca_mutasi_kredit,
				'neraca_percobaan_debet_raw'         => (float) $row->neraca_percobaan_debet,
				'neraca_percobaan_kredit_raw'        => (float) $row->neraca_percobaan_kredit,
				'neraca_sisa_debet_raw'              => (float) $row->neraca_sisa_debet,
				'neraca_sisa_kredit_raw'             => (float) $row->neraca_sisa_kredit,
				'penyesuaian_debet_raw'              => (float) $row->penyesuaian_debet,
				'penyesuaian_kredit_raw'             => (float) $row->penyesuaian_kredit,
				'neraca_sisa_disesuaikan_debet_raw'  => (float) $row->neraca_sisa_disesuaikan_debet,
				'neraca_sisa_disesuaikan_kredit_raw' => (float) $row->neraca_sisa_disesuaikan_kredit,
				'rugi_laba_debet_raw'                => (float) $row->rugi_laba_debet,
				'rugi_laba_kredit_raw'               => (float) $row->rugi_laba_kredit,
				'neraca_akhir_debet_raw'             => (float) $row->neraca_akhir_debet,
				'neraca_akhir_kredit_raw'            => (float) $row->neraca_akhir_kredit,

				'action'                             => $buttonView,
			);
		}

		$recordsTotal = count($data);

		$search = $this->input->post('search');
		$keyword = '';

		if (isset($search['value'])) {
			$keyword = strtolower(trim($search['value']));
		}

		if (!empty($keyword)) {
			$data = array_filter($data, function ($row) use ($keyword) {
				return strpos((string) $row['tahun'], $keyword) !== false
					|| strpos((string) $row['neraca_tahun_lalu_debet'], $keyword) !== false
					|| strpos((string) $row['neraca_tahun_lalu_kredit'], $keyword) !== false
					|| strpos((string) $row['neraca_mutasi_debet'], $keyword) !== false
					|| strpos((string) $row['neraca_mutasi_kredit'], $keyword) !== false
					|| strpos((string) $row['neraca_percobaan_debet'], $keyword) !== false
					|| strpos((string) $row['neraca_percobaan_kredit'], $keyword) !== false
					|| strpos((string) $row['neraca_sisa_debet'], $keyword) !== false
					|| strpos((string) $row['neraca_sisa_kredit'], $keyword) !== false
					|| strpos((string) $row['penyesuaian_debet'], $keyword) !== false
					|| strpos((string) $row['penyesuaian_kredit'], $keyword) !== false
					|| strpos((string) $row['neraca_sisa_disesuaikan_debet'], $keyword) !== false
					|| strpos((string) $row['neraca_sisa_disesuaikan_kredit'], $keyword) !== false
					|| strpos((string) $row['rugi_laba_debet'], $keyword) !== false
					|| strpos((string) $row['rugi_laba_kredit'], $keyword) !== false
					|| strpos((string) $row['neraca_akhir_debet'], $keyword) !== false
					|| strpos((string) $row['neraca_akhir_kredit'], $keyword) !== false;
			});

			$data = array_values($data);
		}

		$recordsFiltered = count($data);
		$totals = $this->_get_footer_totals($data);

		$dataPaging = array_slice($data, $start, $length);

		foreach ($dataPaging as $key => $row) {
			$dataPaging[$key]['no'] = $start + $key + 1;
		}

		echo json_encode(array(
			'draw'            => $draw,
			'recordsTotal'    => $recordsTotal,
			'recordsFiltered' => $recordsFiltered,
			'data'            => $dataPaging,
			'totals'          => $totals
		));
	}
	
	public function create()
	{
		$tahun = $this->input->get('tahun', true);
		
		$kategori = $this->db
			->select('id, kode, nama_kategori_neraca, tahun')
			->from('ms_cb_kategori_neraca')
			->where('tahun', $tahun)
			->order_by('id', 'ASC')
			->get()
			->result();

		$data = array(
			'action'       => base_url().'Neraca/save',
			'button'       => 'Simpan',
			'tahun'      => set_value('tahun', $tahun),
			'auto_load'    => !empty($tahun),
			'ref_kategori' => $kategori,
		);

		$data['Neraca'] = 'active';

		$this->template->load('Homeadmin/templateadmin', 'Neraca/form', $data);
	}

	public function get_form()
	{
		header('Content-Type: application/json');

		$tahun = $this->input->post('tahun', true);

		if (empty($tahun)) {
			echo json_encode(array(
				'status'  => 'warning',
				'message' => 'Tahun wajib dipilih.'
			));
			return;
		}

		
		$lock_data = false;
		$btn_tambah = '';

		$html = '';
			
		$neraca = $this->db
			->where('tahun', $tahun)
			->order_by('id', 'ASC')
			->get('t_cb_neraca')
			->result();

		$sum_neraca_tahun_lalu_debet        = 0;
		$sum_neraca_tahun_lalu_kredit       = 0;
		$sum_neraca_mutasi_debet            = 0;
		$sum_neraca_mutasi_kredit           = 0;
		$sum_neraca_percobaan_debet         = 0;
		$sum_neraca_percobaan_kredit        = 0;
		$sum_neraca_sisa_debet              = 0;
		$sum_neraca_sisa_kredit             = 0;
		$sum_penyesuaian_debet              = 0;
		$sum_penyesuaian_kredit             = 0;
		$sum_neraca_sisa_disesuaikan_debet  = 0;
		$sum_neraca_sisa_disesuaikan_kredit = 0;
		$sum_rugi_laba_debet                = 0;
		$sum_rugi_laba_kredit               = 0;
		$sum_neraca_akhir_debet             = 0;
		$sum_neraca_akhir_kredit            = 0;

		if (count($neraca) > 0) {
			
			foreach ($neraca as $row) {
				
				// Ambil kategori neraca sesuai tahun
				$kategori = $this->db
					->select('id, kode, nama_kategori_neraca, tahun')
					->from('ms_cb_kategori_neraca')
					->where('id', $row->fk_id_ms_kategori_neraca)
					->get()
					->row();

				$html .= '<tr>';
				$html .= '<th>'.$kategori->kode.'</th>';
				$html .= '<th>'.htmlspecialchars($kategori->nama_kategori_neraca, ENT_QUOTES, 'UTF-8').'</th>';

				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_tahun_lalu_debet).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_tahun_lalu_kredit).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_mutasi_debet).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_mutasi_kredit).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_percobaan_debet).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_percobaan_kredit).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_sisa_debet).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_sisa_kredit).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->penyesuaian_debet).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->penyesuaian_kredit).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_sisa_disesuaikan_debet).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_sisa_disesuaikan_kredit).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->rugi_laba_debet).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->rugi_laba_kredit).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_akhir_debet).'</td>';
				$html .= '<td class="text-right">'.$this->_rupiah_or_dash($row->neraca_akhir_kredit).'</td>';

				$sum_neraca_tahun_lalu_debet        += $row->neraca_tahun_lalu_debet;
				$sum_neraca_tahun_lalu_kredit       += $row->neraca_tahun_lalu_kredit;
				$sum_neraca_mutasi_debet            += $row->neraca_mutasi_debet;
				$sum_neraca_mutasi_kredit           += $row->neraca_mutasi_kredit;
				$sum_neraca_percobaan_debet         += $row->neraca_percobaan_debet;
				$sum_neraca_percobaan_kredit        += $row->neraca_percobaan_kredit;
				$sum_neraca_sisa_debet              += $row->neraca_sisa_debet;
				$sum_neraca_sisa_kredit             += $row->neraca_sisa_kredit;
				$sum_penyesuaian_debet              += $row->penyesuaian_debet;
				$sum_penyesuaian_kredit             += $row->penyesuaian_kredit;
				$sum_neraca_sisa_disesuaikan_debet  += $row->neraca_sisa_disesuaikan_debet;
				$sum_neraca_sisa_disesuaikan_kredit += $row->neraca_sisa_disesuaikan_kredit;
				$sum_rugi_laba_debet                += $row->rugi_laba_debet;
				$sum_rugi_laba_kredit               += $row->rugi_laba_kredit;
				$sum_neraca_akhir_debet             += $row->neraca_akhir_debet;
				$sum_neraca_akhir_kredit            += $row->neraca_akhir_kredit;

				$btn='<button type="button" 
										class="btn btn-xs btn-primary" 
										onclick="formModalEdit('.$tahun.', '.$row->id.', `edit`)">
									<i title="edit" class="glyphicon glyphicon-edit icon-white"></i>
								</button>';
				if($lock_data) {
					$btn = '<button type="button" 
										class="btn btn-xs btn-info" 
										onclick="formModalEdit('.$tahun.', '.$row->id.', `view`)">
									<i title="view" class="glyphicon glyphicon-eye-open icon-white"></i>
								</button>';				
				}
				
				$html .= '<td class="text-center freeze-action">
							'.$btn.'
						</td>';

				$html .= '</tr>';
			}
		}

		$html .= '<tr>
			<th class="text-left"></th>
			<th class="text-left">JUMLAH</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_tahun_lalu_debet).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_tahun_lalu_kredit).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_mutasi_debet).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_mutasi_kredit).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_percobaan_debet).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_percobaan_kredit).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_sisa_debet).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_sisa_kredit).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_penyesuaian_debet).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_penyesuaian_kredit).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_sisa_disesuaikan_debet).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_sisa_disesuaikan_kredit).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_rugi_laba_debet).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_rugi_laba_kredit).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_akhir_debet).'</th>
			<th class="text-right">'.$this->_rupiah_or_dash($sum_neraca_akhir_kredit).'</th>
			<th class="freeze-action"></th>
		</tr>';
		
		echo json_encode(array(
			'status'     => 'success',
			'html'       => $html,
			'tahun'      => $tahun,
			'total_row'  => count($neraca),
			'lock_data'  => $lock_data,
			'btn_tambah' => $btn_tambah
		));
	}

	public function form_modal()
	{
		$tahun       = $this->input->post('tahun', true);
		$tipe        = $this->input->post('tipe', true); // add = tambah form, edit = edit form
			
		if (empty($tahun)) {
			echo '<div class="alert alert-danger">Parameter tidak lengkap.</div>';
			return;
		}

		$kategori = $this->db
			->where('tahun', $tahun)
			->get('ms_cb_kategori_neraca')
			->result();

		if (empty($kategori)) {
			echo '<div class="alert alert-danger">Kategori neraca tidak ditemukan.</div>';
			return;
		}
			
		if($tipe=='edit' || $tipe=='view')
		{
			$id_neraca = $this->input->post('id_neraca', true);

			if (empty($id_neraca)) {
				echo '<div class="alert alert-danger">Parameter tidak lengkap.</div>';
				return;
			}

			$row = $this->db
				->where('tahun', $tahun)
				->where('id', $id_neraca)
				->get('t_cb_neraca')
				->row();

			$data = array(
				'tahun'        => $tahun,
				'ref_kategori' => $kategori,
				'tipe' 		   => $tipe,
				'row'          => $row,
			);

			$this->load->view('Neraca/form_modal_edit', $data);
		}
		else
		{
			$data = array(
				'tahun'        => $tahun,
				'ref_kategori' => $kategori,
				'tipe' 		   => $tipe,
			);

			$this->load->view('Neraca/form_modal_tambah', $data);
		}
	}

	public function save_modal()
	{
		header('Content-Type: application/json');
		
		$tahun             = $this->input->post('tahun', true);
		$id_neraca = $this->input->post('id_neraca', true);
		$kategori_id       = $this->input->post('kategori', true);

		if (empty($tahun)) {
			echo json_encode(array(
				'status'  => 'warning',
				'message' => 'Data parameter tidak lengkap.'
			));
			return;
		}

		if (empty($kategori_id)) {
			echo json_encode(array(
				'status'  => 'warning',
				'message' => 'Kategori neraca wajib dipilih.'
			));
			return;
		}

		// Satu kategori hanya boleh memiliki satu data neraca pada tahun yang sama.
		$this->db
			->where('tahun', $tahun)
			->where('fk_id_ms_kategori_neraca', $kategori_id);

		if (!empty($id_neraca)) {
			$this->db->where('id !=', $id_neraca);
		}

		if ($this->db->count_all_results('t_cb_neraca') > 0) {
			echo json_encode(array(
				'status'  => 'warning',
				'message' => 'Kode/kategori neraca tersebut sudah digunakan pada tahun yang dipilih.'
			));
			return;
		}

		$data = array(
			'tahun'                          => $tahun,
			'fk_id_ms_kategori_neraca'       => $kategori_id,
			'neraca_tahun_lalu_debet'        => $this->_to_decimal($this->input->post('neraca_tahun_lalu_debet', true)),
			'neraca_tahun_lalu_kredit'       => $this->_to_decimal($this->input->post('neraca_tahun_lalu_kredit', true)),
			'neraca_mutasi_debet'            => $this->_to_decimal($this->input->post('neraca_mutasi_debet', true)),
			'neraca_mutasi_kredit'           => $this->_to_decimal($this->input->post('neraca_mutasi_kredit', true)),
			'neraca_percobaan_debet'         => $this->_to_decimal($this->input->post('neraca_percobaan_debet', true)),
			'neraca_percobaan_kredit'        => $this->_to_decimal($this->input->post('neraca_percobaan_kredit', true)),
			'neraca_sisa_debet'              => $this->_to_decimal($this->input->post('neraca_sisa_debet', true)),
			'neraca_sisa_kredit'             => $this->_to_decimal($this->input->post('neraca_sisa_kredit', true)),
			'penyesuaian_debet'              => $this->_to_decimal($this->input->post('penyesuaian_debet', true)),
			'penyesuaian_kredit'             => $this->_to_decimal($this->input->post('penyesuaian_kredit', true)),
			'neraca_sisa_disesuaikan_debet'  => $this->_to_decimal($this->input->post('neraca_sisa_disesuaikan_debet', true)),
			'neraca_sisa_disesuaikan_kredit' => $this->_to_decimal($this->input->post('neraca_sisa_disesuaikan_kredit', true)),
			'rugi_laba_debet'                => $this->_to_decimal($this->input->post('rugi_laba_debet', true)),
			'rugi_laba_kredit'               => $this->_to_decimal($this->input->post('rugi_laba_kredit', true)),
			'neraca_akhir_debet'             => $this->_to_decimal($this->input->post('neraca_akhir_debet', true)),
			'neraca_akhir_kredit'            => $this->_to_decimal($this->input->post('neraca_akhir_kredit', true))
		);

		$row = $this->db
			->where('id', $id_neraca)
			->get('t_cb_neraca')
			->row();

		$this->db->trans_begin();

		if ($row) {
			$this->db
				->where('id', $row->id)
				->update('t_cb_neraca', $data);

			$message = 'Data neraca berhasil diperbarui.';
		} else {
			$data['user_act'] = $this->session->id;
			$data['time_act'] = date('Y-m-d H:i:s');
			$this->db->insert('t_cb_neraca', $data);

			$message = 'Data neraca berhasil disimpan.';
		}

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();

			echo json_encode(array(
				'status'  => 'error',
				'message' => 'Data gagal disimpan.'
			));
			return;
		}

		$this->db->trans_commit();

		echo json_encode(array(
			'status'  => 'success',
			'message' => $message
		));
	}

	private function _rupiah($angka)
	{
		if($angka < 1){
			return '-';
		}
		return number_format((float) $angka, 2, ',', '.');
	}

	private function _to_decimal($value)
	{
		$value = trim((string) $value);

		if ($value === '') {
			return 0;
		}

		// Bersihkan karakter selain angka, titik, koma, minus
		$value = preg_replace('/[^0-9,.\-]/', '', $value);

		/*
		* Format Indonesia:
		* 1.950.000      => 1950000
		* 1.950.000,50   => 1950000.50
		* 50.000         => 50000
		* 1,95           => 1.95
		*/

		if (strpos($value, ',') !== false) {
			// Ada koma berarti koma dianggap desimal
			$value = str_replace('.', '', $value);
			$value = str_replace(',', '.', $value);
		} else {
			// Tidak ada koma, semua titik dianggap pemisah ribuan
			$value = str_replace('.', '', $value);
		}

		return (float) $value;
	}

	private function _rupiah_or_dash($angka)
	{
		$angka = (float) $angka;

		if ($angka == 0) {
			return '-';
		}

		return $this->_rupiah($angka);
	}

	private function _get_footer_totals($rows)
	{
		$columns = array(
			'neraca_tahun_lalu_debet',
			'neraca_tahun_lalu_kredit',
			'neraca_mutasi_debet',
			'neraca_mutasi_kredit',
			'neraca_percobaan_debet',
			'neraca_percobaan_kredit',
			'neraca_sisa_debet',
			'neraca_sisa_kredit',
			'penyesuaian_debet',
			'penyesuaian_kredit',
			'neraca_sisa_disesuaikan_debet',
			'neraca_sisa_disesuaikan_kredit',
			'rugi_laba_debet',
			'rugi_laba_kredit',
			'neraca_akhir_debet',
			'neraca_akhir_kredit'
		);

		$totals = array();

		foreach ($columns as $column) {
			$total = 0;
			$rawColumn = $column . '_raw';

			foreach ($rows as $row) {
				$total += isset($row[$rawColumn]) ? (float) $row[$rawColumn] : 0;
			}

			$totals[$column] = $this->_rupiah_or_dash($total);
		}
		
		return $totals;
	}

	private function _getRekapTahunan($tahun = null)
	{
		$this->db->select("
			tahun,
			COALESCE(SUM(neraca_tahun_lalu_debet), 0) AS neraca_tahun_lalu_debet,
			COALESCE(SUM(neraca_tahun_lalu_kredit), 0) AS neraca_tahun_lalu_kredit,
			COALESCE(SUM(neraca_mutasi_debet), 0) AS neraca_mutasi_debet,
			COALESCE(SUM(neraca_mutasi_kredit), 0) AS neraca_mutasi_kredit,
			COALESCE(SUM(neraca_percobaan_debet), 0) AS neraca_percobaan_debet,
			COALESCE(SUM(neraca_percobaan_kredit), 0) AS neraca_percobaan_kredit,
			COALESCE(SUM(neraca_sisa_debet), 0) AS neraca_sisa_debet,
			COALESCE(SUM(neraca_sisa_kredit), 0) AS neraca_sisa_kredit,
			COALESCE(SUM(penyesuaian_debet), 0) AS penyesuaian_debet,
			COALESCE(SUM(penyesuaian_kredit), 0) AS penyesuaian_kredit,
			COALESCE(SUM(neraca_sisa_disesuaikan_debet), 0) AS neraca_sisa_disesuaikan_debet,
			COALESCE(SUM(neraca_sisa_disesuaikan_kredit), 0) AS neraca_sisa_disesuaikan_kredit,
			COALESCE(SUM(rugi_laba_debet), 0) AS rugi_laba_debet,
			COALESCE(SUM(rugi_laba_kredit), 0) AS rugi_laba_kredit,
			COALESCE(SUM(neraca_akhir_debet), 0) AS neraca_akhir_debet,
			COALESCE(SUM(neraca_akhir_kredit), 0) AS neraca_akhir_kredit
		", false);

		$this->db->from('t_cb_neraca');
		$this->db->where('tahun IS NOT NULL', null, false);

		if (!empty($tahun)) {
			$this->db->where('tahun', $tahun);
		}

		$this->db->group_by(array('tahun'));
		$this->db->order_by('tahun', 'DESC');

		return $this->db->get()->result();
	}
}
