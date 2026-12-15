<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Harga_model extends CI_Model {

	private $kategori_table_ready = null;
	private $jakarta_cache = [];

	public function is_kategori_ready()
	{
		if ($this->kategori_table_ready === null) {
			$this->kategori_table_ready = $this->db->table_exists('harga_kategori');
		}
		return $this->kategori_table_ready;
	}

	/**
	 * Cek apakah wilayah asal termasuk Jakarta (Muatan) atau di luar Jakarta (Bongkaran).
	 */
	public function is_jakarta($id_wilayah)
	{
		$id = (int)$id_wilayah;
		if ($id <= 0) {
			return false;
		}
		if (in_array($id, [8, 9], true)) {
			return true;
		}
		if (!array_key_exists($id, $this->jakarta_cache)) {
			$row = $this->db->select('nama')->where('id', $id)->get('wilayah')->row();
			$this->jakarta_cache[$id] = ($row && stripos((string)$row->nama, 'JAKARTA') !== false);
		}
		return $this->jakarta_cache[$id];
	}

	/**
	 * Tentukan harga STPK dengan prioritas:
	 * 1. Pengaturan harga berdasarkan Kategori + Ekspedisi + Dari (Jakarta=Muatan / Luar Jakarta=Bongkaran) + Bermuatan/Tidak
	 * 2. Fallback ke tabel harga (jika $prefer_route_harga = true) atau harga default Merk/Type (kat_kendaraan)
	 */
	public function resolve_harga($id_kat_kendaraan, $id_ekspedisi = 0, $dari = 0, $tujuan = 0, $muatan = 0, $prefer_route_harga = false)
	{
		$id_kat_kendaraan = (int)$id_kat_kendaraan;
		$id_ekspedisi     = (int)$id_ekspedisi;
		$dari             = (int)$dari;
		$tujuan           = (int)$tujuan;
		$is_bermuatan     = ((string)$muatan === '1');

		$kat = $this->db->select('id, id_kategori, harga, harga_muatan')
			->where('id', $id_kat_kendaraan)
			->get('kat_kendaraan')
			->row();

		$id_kategori = $kat ? (int)$kat->id_kategori : 0;

		if ($this->is_kategori_ready() && $id_kategori > 0 && $id_ekspedisi > 0) {
			$is_jakarta = $this->is_jakarta($dari);
			if ($is_jakarta) {
				$col = $is_bermuatan ? 'harga_muatan_isi' : 'harga_muatan_kosong';
			} else {
				$col = $is_bermuatan ? 'harga_bongkaran_isi' : 'harga_bongkaran_kosong';
			}

			$hk = $this->db->where('id_kategori', $id_kategori)
				->where('id_ekspedisi', $id_ekspedisi)
				->get('harga_kategori')
				->row();

			if ($hk && $hk->$col !== null && $hk->$col !== '') {
				return (float)$hk->$col;
			}
		}

		if ($prefer_route_harga && $id_kat_kendaraan > 0 && $id_ekspedisi > 0 && $dari > 0 && $tujuan > 0) {
			$h = $this->db->where('id_kat_kendaraan', $id_kat_kendaraan)
				->where('id_ekspedisi', $id_ekspedisi)
				->where('dari', $dari)
				->where('tujuan', $tujuan)
				->get('harga')
				->row();
			if ($h) {
				$val = $is_bermuatan ? $h->harga_muatan : $h->harga;
				if ($val !== null && $val !== '' && (float)$val > 0) {
					return (float)$val;
				}
			}
		}

		if ($kat) {
			$fallback = $is_bermuatan ? $kat->harga_muatan : $kat->harga;
			return ($fallback !== null && $fallback !== '') ? (float)$fallback : 0;
		}

		return 0;
	}

}

/* End of file Harga_model.php */
/* Location: ./application/models/Harga_model.php */
