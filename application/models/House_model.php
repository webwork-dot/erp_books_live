<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * House Model
 *
 * Handles database operations for house management (erp_houses table).
 * Houses are vendor-agnostic (global), similar to the classes table.
 *
 * @package     ERP
 * @subpackage  Models
 * @category    Models
 */
class House_model extends CI_Model
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->ensure_table();
    }

    /**
     * Create erp_houses if missing (older tenant DBs may not have it).
     */
    public function ensure_table()
    {
        if ($this->db->table_exists('erp_houses')) {
            return;
        }

        $this->db->query("CREATE TABLE IF NOT EXISTS `erp_houses` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(100) NOT NULL,
            `color_code` varchar(20) DEFAULT NULL COMMENT 'Hex color for UI badge e.g. #FF0000',
            `status` enum('active','inactive') NOT NULL DEFAULT 'active',
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        // Seed common houses only on first create
        $this->db->query("INSERT INTO `erp_houses` (`name`, `color_code`, `status`) VALUES
            ('Red', '#DC2626', 'active'),
            ('Blue', '#2563EB', 'active'),
            ('Green', '#16A34A', 'active'),
            ('Yellow', '#CA8A04', 'active'),
            ('Vayu', '#7C3AED', 'active'),
            ('Jal', '#0891B2', 'active'),
            ('Agni', '#EA580C', 'active'),
            ('Prithvi', '#65A30D', 'active')");
    }

    /**
     * Get all active houses
     *
     * @return array
     */
    public function getAllHouses()
    {
        if (!$this->db->table_exists('erp_houses')) {
            return array();
        }
        $this->db->where('status', 'active');
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('erp_houses');
        return $query->result_array();
    }

    /**
     * Get house by ID
     *
     * @param  int $id
     * @return array|NULL
     */
    public function getHouseById($id)
    {
        if (!$this->db->table_exists('erp_houses')) {
            return NULL;
        }
        $this->db->where('id', (int)$id);
        $query = $this->db->get('erp_houses');
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        return NULL;
    }

    /**
     * Get multiple houses by array of IDs
     *
     * @param  array $ids
     * @return array
     */
    public function getHousesByIds(array $ids)
    {
        if (!$this->db->table_exists('erp_houses') || empty($ids)) {
            return array();
        }
        $ids = array_filter(array_map('intval', $ids));
        if (empty($ids)) {
            return array();
        }
        $this->db->where_in('id', $ids);
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('erp_houses');
        return $query->result_array();
    }

    /**
     * Create a new house
     *
     * @param  array $data  ['name', 'color_code', 'status']
     * @return int|FALSE    New house ID on success
     */
    public function createHouse($data)
    {
        $this->ensure_table();
        $allowed = array('name', 'color_code', 'status');
        $insert  = array_intersect_key($data, array_flip($allowed));
        if (empty($insert['name'])) {
            return FALSE;
        }
        if (!isset($insert['status'])) {
            $insert['status'] = 'active';
        }
        $this->db->insert('erp_houses', $insert);
        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id();
        }
        return FALSE;
    }

    /**
     * Update a house
     *
     * @param  int   $id
     * @param  array $data
     * @return bool
     */
    public function updateHouse($id, $data)
    {
        if (!$this->db->table_exists('erp_houses')) {
            return FALSE;
        }
        $allowed = array('name', 'color_code', 'status');
        $update  = array_intersect_key($data, array_flip($allowed));
        if (empty($update)) {
            return FALSE;
        }
        $this->db->where('id', (int)$id);
        $this->db->update('erp_houses', $update);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Delete a house (hard delete)
     *
     * @param  int $id
     * @return bool
     */
    public function deleteHouse($id)
    {
        if (!$this->db->table_exists('erp_houses')) {
            return FALSE;
        }
        $this->db->where('id', (int)$id);
        $this->db->delete('erp_houses');
        return $this->db->affected_rows() > 0;
    }
}
