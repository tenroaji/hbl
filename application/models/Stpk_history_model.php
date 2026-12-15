<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stpk_history_model extends CI_Model {

	private $table_checked = null;
	private $lookup_cache = [];

	public function is_ready()
	{
		if ($this->table_checked === null) {
			$this->table_checked = $this->db->table_exists('histori_stpk');
		}
		return $this->table_checked;
	}

	public function get_rows_by_id($id)
	{
		if (!$this->is_ready()) {
			return [];
		}
		return $this->db->where('id', $id)->get('stpk')->result();
	}

	public function get_rows_by_nomor($nomor)
	{
		if (!$this->is_ready()) {
			return [];
		}
		return $this->db->where('nomor', $nomor)->get('stpk')->result();
	}

	public function get_rows_by_raw_where($where_sql)
	{
		if (!$this->is_ready()) {
			return [];
		}
		return $this->db->query("SELECT * FROM stpk a WHERE $where_sql")->result();
	}

	public function log_create($id_stpk, $data, $sumber, $id_user)
	{
		if (!$this->is_ready() || empty($id_stpk)) {
			return;
		}
		date_default_timezone_set('Asia/Makassar');
		$changes = [];
		$ignore = ['last_update', 'last_user', 'created_at', 'created_by'];
		foreach ((array)$data as $k => $v) {
			if (in_array($k, $ignore, true) || $v === null || $v === '') {
				continue;
			}
			$changes[$k] = ['lama' => null, 'baru' => $v];
		}

		$this->db->insert('histori_stpk', [
			'id_stpk'    => (int)$id_stpk,
			'nomor_stpk' => isset($data['nomor']) ? $data['nomor'] : null,
			'aksi'       => 'CREATE',
			'sumber'     => $sumber,
			'perubahan'  => json_encode($changes, JSON_UNESCAPED_UNICODE),
			'keterangan' => isset($data['keterangan']) ? $data['keterangan'] : null,
			'updated_by' => (int)$id_user,
			'updated_at' => date('Y-m-d H:i:s'),
		]);
	}

	public function log_diff_rows($before_rows, $new_data, $aksi, $sumber, $id_user, $keterangan = null)
	{
		if (!$this->is_ready() || empty($before_rows)) {
			return;
		}

		date_default_timezone_set('Asia/Makassar');
		$now = date('Y-m-d H:i:s');
		$ignore = ['last_update', 'last_user'];
		$numeric_fields = ['harga', 'realisasi', 'unit'];

		foreach ($before_rows as $before) {
			$changes = [];
			foreach ((array)$new_data as $field => $new_val) {
				if (in_array($field, $ignore, true)) {
					continue;
				}
				$old_val = property_exists($before, $field) ? $before->$field : null;

				if ($this->_values_equal($old_val, $new_val, in_array($field, $numeric_fields, true))) {
					continue;
				}

				$changes[$field] = [
					'lama' => $old_val,
					'baru' => $new_val,
				];
			}

			if (empty($changes) && $aksi !== 'DELETE') {
				continue;
			}

			$ket = $keterangan;
			if ($ket === null && isset($new_data['keterangan']) && $new_data['keterangan'] !== '') {
				$ket = $new_data['keterangan'];
			}

			$this->db->insert('histori_stpk', [
				'id_stpk'    => (int)$before->id,
				'nomor_stpk' => isset($before->nomor) ? $before->nomor : null,
				'aksi'       => $aksi,
				'sumber'     => $sumber,
				'perubahan'  => json_encode($changes, JSON_UNESCAPED_UNICODE),
				'keterangan' => $ket,
				'updated_by' => (int)$id_user,
				'updated_at' => $now,
			]);
		}
	}

	private function _values_equal($old_val, $new_val, $is_numeric = false)
	{
		if ($old_val === null && ($new_val === null || $new_val === '')) {
			return true;
		}
		if ($is_numeric && is_numeric($old_val) && is_numeric($new_val)) {
			return abs((float)$old_val - (float)$new_val) < 0.0001;
		}
		return (string)$old_val === (string)$new_val;
	}

	public function format_changes($perubahan_json)
	{
		$decoded = json_decode((string)$perubahan_json, true);
		if (!is_array($decoded) || empty($decoded)) {
			return [];
		}

		$labels = [
			'nomor'              => 'Nomor STPK',
			'status'             => 'Status',
			'id_kapal'           => 'Kapal',
			'id_voyage'          => 'Voyage',
			'dari'               => 'Asal (Dari)',
			'tujuan'             => 'Tujuan',
			'id_kategori'        => 'Merk / Type',
			'kategori_kendaraan' => 'Kategori Kendaraan',
			'id_ekspedisi'       => 'Ekspedisi',
			'muatan'             => 'Status Muatan',
			'harga'              => 'Harga',
			'realisasi'          => 'Harga Realisasi',
			'unit'               => 'Unit',
			'service'            => 'Service',
			'no_polisi'          => 'No Polisi',
			'no_rangka'          => 'No Rangka',
			'no_mesin'           => 'No Mesin',
			'warna'              => 'Warna',
			'nama_jenis'         => 'Jenis / Nama Kendaraan',
			'merk'               => 'Merk',
			'nama_pengirim'      => 'Nama Pengirim',
			'nama_penerima'      => 'Nama Penerima',
			'penanggung_jawab'   => 'Penanggung Jawab',
			'keterangan'         => 'Keterangan',
			'tgl_tiba'           => 'Tanggal Tiba',
			'foto'               => 'Foto Utama',
			'pic_foto'           => 'Foto PIC',
		];

		$result = [];
		foreach ($decoded as $field => $vals) {
			$old = isset($vals['lama']) ? $vals['lama'] : null;
			$new = isset($vals['baru']) ? $vals['baru'] : null;
			$result[] = [
				'field' => isset($labels[$field]) ? $labels[$field] : $field,
				'lama'  => $this->_format_field_value($field, $old),
				'baru'  => $this->_format_field_value($field, $new),
			];
		}
		return $result;
	}

	private function _format_field_value($field, $val)
	{
		if ($val === null || $val === '') {
			return '-';
		}

		switch ($field) {
			case 'status':
				$map = [
					'1'  => 'Penumpukan',
					'2'  => 'Di Kapal',
					'3'  => 'Sampai Tujuan',
					'4'  => 'Selesai',
					'5'  => 'Batal Penumpukan',
					'6'  => 'Batal Di Kapal',
					'7'  => 'Unit Singgah',
					'10' => 'Dihapus',
				];
				return isset($map[(string)$val]) ? $map[(string)$val] . " ($val)" : (string)$val;

			case 'muatan':
				return ((string)$val === '1') ? 'Bermuatan' : 'Tidak Bermuatan';

			case 'harga':
			case 'realisasi':
				return is_numeric($val) ? 'Rp ' . number_format((float)$val, 0, ',', '.') : (string)$val;

			case 'id_kapal':
				return $this->_lookup_name('kapal', 'id', 'nama', $val);

			case 'dari':
			case 'tujuan':
				return $this->_lookup_name('wilayah', 'id', 'nama', $val);

			case 'id_kategori':
				return $this->_lookup_name('kat_kendaraan', 'id', 'nama', $val);

			case 'id_ekspedisi':
				return $this->_lookup_name('ekspedisi', 'id', 'nama_ekspedisi', $val);

			case 'id_voyage':
				return $this->_lookup_name('voyage', 'id', 'no', $val);

			default:
				return (string)$val;
		}
	}

	private function _lookup_name($table, $pk, $col, $val)
	{
		$key = "$table:$val";
		if (!array_key_exists($key, $this->lookup_cache)) {
			$row = $this->db->select($col)->where($pk, $val)->get($table)->row();
			$this->lookup_cache[$key] = $row ? $row->$col : (string)$val;
		}
		return $this->lookup_cache[$key];
	}

}

/* End of file Stpk_history_model.php */
/* Location: ./application/models/Stpk_history_model.php */
