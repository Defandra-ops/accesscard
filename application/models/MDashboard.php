<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MDashboard extends CI_Model
{
    public function count_tenant()
    {
        return $this->db->count_all('tenant');
    }

    public function count_card()
    {
        return $this->db->count_all('card');
    }

    public function count_device()
    {
        return $this->db->count_all('device');
    }

    public function count_today_success()
    {
        return $this->db
            ->where('status', 1)
            ->where('DATE(datetime)', date('Y-m-d'))
            ->count_all_results('report');
    }

    public function count_today_failed()
    {
        return $this->db
            ->where('status !=', 1)
            ->where('DATE(datetime)', date('Y-m-d'))
            ->count_all_results('report');
    }

    public function get_frequent_devices()
    {
        $sql = "
            SELECT 
                d.device AS device_name, 
                d.lokasi AS tower_name, 
                COUNT(r.acak) AS total_masuk
            FROM device d
            LEFT JOIN report r ON r.id_device = d.id AND r.status = 1
            GROUP BY d.id, d.device, d.lokasi
            ORDER BY total_masuk DESC
            LIMIT 8
        ";
        return $this->db->query($sql)->result();
    }

    public function get_daily_device()
    {
        $sql = "
            SELECT 
                d.device AS device_name,
                d.lokasi AS tower_name,
                DATE(r.datetime) AS date,
                COUNT(r.acak) AS total_masuk
            FROM report r
            LEFT JOIN device d ON r.id_device = d.id
            WHERE r.status = 1 
              AND r.datetime >= ?
            GROUP BY d.device, d.lokasi, DATE(r.datetime)
            ORDER BY DATE(r.datetime) ASC
        ";
        return $this->db->query($sql, [date('Y-m-d', strtotime('-7'))])->result();
    }

    public function get_filtered_daily($start, $end)
    {
        return $this->db
            ->select("DATE(r.datetime) AS date, d.device AS device_name, d.lokasi AS tower_name, COUNT(*) AS total_masuk")
            ->from('report r')
            ->join('device d', 'r.id_device = d.id')
            ->where('r.status', 1)
            ->where('DATE(r.datetime) >=', $start)
            ->where('DATE(r.datetime) <=', $end)
            ->group_by(['DATE(r.datetime)', 'd.device', 'd.lokasi'])
            ->order_by('DATE(r.datetime)', 'ASC')
            ->get()
            ->result();
    }

    public function getReport()
    {
        $this->db->select('t.nama, c.unit, a.datetime, a.card, t.tower, b.device, a.jenis, a.status')
            ->from('report a')
            ->join('device b', 'a.id_device = b.id', 'left')
            ->join('card c', 'a.card = c.number', 'left')
            ->join('tenant t', 'c.id_tenant = t.id_tenant', 'left')
            ->where('a.status', 1);

        $this->db->order_by('a.datetime', 'DESC');
        $this->db->limit(10);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function getReportFailed($limit = 10)
    {
        return $this->db
            ->select([
                'COALESCE(t.nama, "-")         AS nama',
                'COALESCE(c.unit, "-")         AS unit',
                'a.datetime',
                'a.card',
                'COALESCE(t.tower, d.lokasi)   AS tower',
                'd.device',
                'a.jenis',
                'a.status'
            ])
            ->from('report a')
            ->join('device d',  'a.id_device = d.id',        'left')
            ->join('card c',    'a.card      = c.number',    'left')
            ->join('tenant t',  'c.id_tenant = t.id_tenant', 'left')
            ->where('a.status !=', 1)
            ->where('t.xactive', 1)
            ->where('c.status', 0)
            ->order_by('a.datetime', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();
    }
}
