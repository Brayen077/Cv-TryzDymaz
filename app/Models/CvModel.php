<?php

namespace App\Models;

use CodeIgniter\Model;

class CvModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getBiodata()
    {
        return $this->db->table('biodata')->where('id', 1)->get()->getRowArray();
    }

    public function getEducation()
    {
        return $this->db->table('education')->where('biodata_id', 1)->orderBy('tahun_lulus', 'DESC')->get()->getResultArray();
    }

    public function getExperience()
    {
        return $this->db->table('experience')->where('biodata_id', 1)->orderBy('tahun_mulai', 'DESC')->get()->getResultArray();
    }

    public function getSkills()
    {
        return $this->db->table('skills')->where('biodata_id', 1)->get()->getResultArray();
    }

    public function getPortfolios()
    {
        return $this->db->table('portfolios')->where('biodata_id', 1)->get()->getResultArray();
    }
}