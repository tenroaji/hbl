<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DataTable extends CI_Model {

	function _get_datatables_query($query, $column_order, $column_search, $order) {
    
    // $this->db->from($query);

        $i = 0;
     
        foreach ($column_search as $item) // loop column 
        {
            if(isset($_POST['search']['value'])) {
                 
                if ($i===0) {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if(count($column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) {
            $this->db->order_by($column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($order)) {
            $this->db->order_by(key($order), $order[key($order)]);
        }
      }
    function get_datatables($query, $column_order, $column_search, $order) {
      $this->_get_datatables_query($query, $column_order, $column_search, $order);
      if($_POST['length'] != -1)
      $clone = clone $query;
      $this->db->limit($_POST['length'], $_POST['start']);
      $data['result'] = $query->get()->result();
      $data['count_filtered'] = $clone->get()->num_rows();
      return $data;
    }
    function get_datatables_no_limit($query, $column_order, $column_search, $order) {
      $this->_get_datatables_query($query, $column_order, $column_search, $order);
      
      $clone = clone $query;
      $data['result'] = $query->get()->result();
      $data['count_filtered'] = $clone->get()->num_rows();
      return $data;
    }
    public function count_all($query)
    {
      return $query->count_all_results();
    }

}

/* End of file DataTable.php */
/* Location: ./application/models/DataTable.php */