<?php

class my_model extends CI_Model {

//makes this to work with columns and without where,limit and offset
    function getData2($tablename1 = '',$tablename2 = '', $columns_arr1 = array(),$columns_arr2 = array(), $where_arr = array(), $limit = 0, $offset = 0, $orderby = array()) {
        $limit = ($limit == 0) ? Null : $limit;

        if (!empty($columns_arr1,$columns_arr2)) {
            $this->db->select(implode(',', $columns_arr1,$columns_arr2), FALSE);
        }
		
        if ($tablename == '') {
            return array();
        } else {
            $this->db->from($tablename);

            if (!empty($where_arr)) {
                $this->db->where($where_arr);
            }

            if ($limit > 0 AND $offset > 0) {
                $this->db->limit($limit, $offset);
            } elseif ($limit > 0 AND $offset == 0) {
                $this->db->limit($limit);
            }

            if (count($orderby) > 0) {
                $orderbyString = '';
                $orderbyString .= $orderby["field"] . ' ' . $orderby["order"] . '';
                $this->db->order_by($orderbyString);
            }

            $query = $this->db->get();

            return $query->result();
        }
    }
}
?>