<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set("Asia/Jakarta");

require_once __DIR__ . '/include/fungsi.php';
require_once __DIR__ . '/include/layout.php';
require_once __DIR__ . '/include/akun.php';

class Database
{
    private $db = "";
    private $servername = "sql105.infinityfree.com";
    private $username = "if0_43723321";
    private $password = "07nt7nol7";
    private $dbname = "if0_43723321_sidesa_db";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch (Exception $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    private function ident($name)
    {
        if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
            throw new InvalidArgumentException("Nama tabel/kolom tidak valid: $name");
        }
        return "`$name`";
    }

    private function kondisi($where)
    {
        $parts = [];
        foreach (array_keys($where) as $key) {
            $parts[] = $this->ident($key) . " = ?";
        }
        return implode(" AND ", $parts);
    }

    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM " . $this->ident($tabel));
        $query->execute();
        return $query->fetchAll();
    }

    public function getWhere($tabel, $where)
    {
        $query = $this->db->prepare("SELECT * FROM " . $this->ident($tabel) . " WHERE " . $this->kondisi($where));
        $query->execute(array_values($where));
        return $query->fetchAll();
    }

    public function get($tabel, $where)
    {
        $query = $this->db->prepare("SELECT * FROM " . $this->ident($tabel) . " WHERE " . $this->kondisi($where) . " LIMIT 1");
        $query->execute(array_values($where));
        return $query->fetch();
    }

    public function countWhere($tabel, $where = [])
    {
        $s = "SELECT COUNT(*) FROM " . $this->ident($tabel);
        if (!empty($where)) {
            $s .= " WHERE " . $this->kondisi($where);
        }
        $query = $this->db->prepare($s);
        $query->execute(array_values($where));
        return (int) $query->fetchColumn();
    }

    public function del($tabel, $where)
    {
        $query = $this->db->prepare("DELETE FROM " . $this->ident($tabel) . " WHERE " . $this->kondisi($where));
        $query->execute(array_values($where));
        return $query->rowCount();
    }

    public function insert($table, $data = [])
    {
        try {
            $cols = [];
            foreach (array_keys($data) as $c) {
                $cols[] = $this->ident($c);
            }
            $placeholder = rtrim(str_repeat('?,', count($data)), ',');
            $statement = $this->db->prepare("INSERT INTO " . $this->ident($table) . " (" . implode(',', $cols) . ") VALUES ($placeholder)");
            $statement->execute(array_values($data));
            return 1;
        } catch (PDOException $e) {
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $set = [];
            foreach (array_keys($setvals) as $key) {
                $set[] = $this->ident($key) . " = ?";
            }
            $stmt = $this->db->prepare("UPDATE " . $this->ident($tabel) . " SET " . implode(", ", $set) . " WHERE " . $this->kondisi($condition));
            $stmt->execute(array_merge(array_values($setvals), array_values($condition)));
            return 1;
        } catch (PDOException $e) {
            return 0;
        }
    }

    // SQL bebas. Pakai tanda ? untuk nilai dari user, jangan digabung langsung ke string.
    public function sql($sql, $params = [])
    {
        $query = $this->db->prepare($sql);
        $query->execute($params);
        if ($query->columnCount() > 0) {
            return $query->fetchAll();
        }
        return [];
    }

    public function lastId()
    {
        return $this->db->lastInsertId();
    }
}
