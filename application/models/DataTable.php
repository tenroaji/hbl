<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DataTable extends CI_Model {

	function _get_datatables_query($query, $column_order, $column_search, $order) {
        $search_value = isset($_POST['search']['value']) ? trim($_POST['search']['value']) : '';

        if ($search_value !== '' && !empty($column_search)) {
            $i = 0;
            $last = count($column_search) - 1;
            foreach ($column_search as $item) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $search_value);
                } else {
                    $this->db->or_like($item, $search_value);
                }

                if ($i === $last) {
                    $this->db->group_end();
                }
                $i++;
            }
        }

        if (isset($_POST['order'])) {
            $order_col = $_POST['order']['0']['column'];
            if (isset($column_order[$order_col]) && $column_order[$order_col] !== null) {
                $this->db->order_by($column_order[$order_col], $_POST['order']['0']['dir']);
            }
        } else if (isset($order)) {
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables($query, $column_order, $column_search, $order) {
      $this->_get_datatables_query($query, $column_order, $column_search, $order);
      $clone = clone $query;
      if (isset($_POST['length']) && $_POST['length'] != -1) {
        $this->db->limit((int)$_POST['length'], isset($_POST['start']) ? (int)$_POST['start'] : 0);
      }
      $data['result'] = $query->get()->result();
      $data['count_filtered'] = $clone->count_all_results();
      return $data;
    }

    function get_datatables_no_limit($query, $column_order, $column_search, $order) {
      $this->_get_datatables_query($query, $column_order, $column_search, $order);
      $data['result'] = $query->get()->result();
      $data['count_filtered'] = count($data['result']);
      return $data;
    }
    public function count_all($query)
    {
      return $query->count_all_results();
    }

}

/* End of file DataTable.php */
/* Location: ./application/models/DataTable.php */