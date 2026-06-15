<?php

class my_model extends CI_Model {

    public function getData1($tblName) {
        $result = $this->db->get($tblName);
        return $result->result_array();
    }

    //makes this to work with columns and without where,limit and offset
    function getData($tablename = '', $columns_arr = array(), $where_arr = array(), $limit = 0, $offset = 0, $orderby = array()) {
        $limit = ($limit == 0) ? Null : $limit;

        if (!empty($columns_arr)) {
            $this->db->select(implode(',', $columns_arr), FALSE);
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
	
    function insertData($tablename, $data_arr) {
        $ret = $this->db->insert($tablename, $data_arr);
        return $ret;
    }
		
	function insertDataNew($tablename, $data_arr) {
        try {
            $this->db->insert($tablename, $data_arr);

            $ret = $this->db->insert_id() + 0;
            return $ret;
        } catch (Exception $err) {
            return $err->getMessage();
        }
    }

    public function verifyUserwithDB($user, $password) {
        $where_arr = array("user_name" => $user, "password" => $password, "deleted" => 0, "inactive" => 0);
		$this->db->select("*");
		$this->db->from("f_users");
		$this->db->where($where_arr);
		$data = $this->db->get();
		$result = $data->result();
		
        if (count($result)==1) {
            return true;
        } else {
            return false;
        }
    }
	
    function getcount($tablename, $where_arr = '') {
        $count = 0;
        if (count($where_arr) > 0) {
            $this->db->where($where_arr, NULL, FALSE);
        }
        if (isset($tablename)) {
            $count = $this->db->count_all($tablename);
        }
        return $count;
    }
	
    function getgriddata($tablename, $columns_arr, $where_arr, $like_arr, $sidx, $sord, $limit, $start) {
        if (!empty($where_arr)) {
            $this->db->where($where_arr, NULL, FALSE);
        }
        if (!empty($columns_arr)) {
            $this->db->select(implode(',', $columns_arr));
        }

        if (!empty($like_arr)) {
            foreach ($like_arr as $fld => $searchString) {
                $this->db->like($fld, $searchString, 'after');
            }
        }

        $this->db->order_by($sidx, $sord);
        $query = $this->db->get($tablename, $limit, $start);
        return $query->result();
    }
      
    function genericQuery($strSQL) { //SELECT queries
        if (!empty($strSQL)) {
            try {
                $query = $this->db->query($strSQL);
                if (!$query) {
                    throw new Exception($this->db->_error_message(), $this->db->_error_number());
                    return FALSE;
                } else {
                    return $query->result();
                }
            } catch (Exception $e) {
                return;
            }
        } else {
            return FALSE;
        }
    }

	function genquery($query) { //UPDATE queries
        $rst = $this->db->query($query);

        return $rst;
    }

	function deleteData($tablename, $dataset, $wherearr) {
        $rst = $this->db->update($tablename, $dataset, $wherearr);
        return $rst;
    }
	
	function permenentDelete($tablename, $wherearr) {
        $rst = $this->db->delete($tablename, $wherearr);
        return $rst;
    }

	function updateData($tablename, $data_arr, $where_arr) {
        try {
            $rst=$this->db->update($tablename, $data_arr, $where_arr);
            return $rst;
        } catch (Exception $err) {

            return $err->getMessage();
        }
    }	
	
	function getNextSerialNumber($name) {
    try {
        $strSQL = "SELECT serial from serials where code = '" . $name . "'";
        $query = $this->db->query($strSQL);
        $currentSN = $query->result();
        if ($currentSN) {
            $serailno = ((int) $currentSN[0]->serial) + 1;
        } else {
            $serailno = 0000000;
        }
    } catch (Exception $ex) {

        $serailno = 9000000;
    }
    return $serailno;
	}

	function increaseSerialNumber($name) {
    try {

        $strSQL = "UPDATE serials SET serial = serial + 1 WHERE code = '" . $name . "'";
        $query = $this->db->query($strSQL);
        $rtn = TRUE;
    } catch (Exception $ex) {

        $rtn = FALSE;
    }
    return $rtn;
	}	



}
