<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_agenda extends CI_Model
{

  private $table = 'tb_agenda';

  public function getAll()
  {
    return $this->db->get($this->table)->result_array();
  }

  public function insert($data)
  {
    return $this->db->insert($this->table, $data);
  }

  public function getById($id)
  {
    return $this->db->get_where($this->table, ['id_agenda' => $id])->row_array();
  }

  public function update($id, $data)
  {
    $this->db->where('id_agenda', $id);
    return $this->db->update($this->table, $data);
  }

  public function delete($id)
  {
    return $this->db->delete($this->table, ['id_agenda' => $id]);
  }

  public function hapus($id)
  {
    return $this->db->delete('tb_agenda', ['id_agenda' => $id]);
  }
}
