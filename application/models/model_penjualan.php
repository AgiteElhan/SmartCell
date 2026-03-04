<?php
class model_penjualan extends CI_Model {

    public function generateNota()
    {
        $tanggal = date('Ymd');
        $this->db->like('no_nota', "PJ$tanggal", 'after');
        $this->db->order_by('no_nota', 'DESC');
        $last = $this->db->get('penjualan')->row();

        if ($last) {
            $urutan = (int)substr($last->no_nota, -4) + 1;
        } else {
            $urutan = 1;
        }

        return "PJ$tanggal" . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }

    // ======================================================
    // INSERT PENJUALAN + DETAIL (stok TIDAK dikurangi di sini)
    // ======================================================
    public function insertPenjualan($data, $detail)
    {
        $this->db->insert('penjualan', $data);
        $id_penjualan = $this->db->insert_id();

        foreach ($detail as $d) {
            $d['id_penjualan'] = $id_penjualan;
            $this->db->insert('penjualan_detail', $d);
        }

        return $id_penjualan;
    }

    // ======================================================
    // UPDATE MEMBER & LEVEL
    // ======================================================
    public function updateMember($id_member, $total)
    {
        $member = $this->db->get_where('member', ['id_member' => $id_member])->row();

        // Jika kolom total_belanja tidak ada, beri default 0
        $total_belanja = ($member->total_belanja ?? 0) + $total;

        // Tentukan level otomatis
        if ($total_belanja >= 10000000) {
            $level = 'Platinum';
        } elseif ($total_belanja >= 5000000) {
            $level = 'Gold';
        } elseif ($total_belanja >= 2000000) {
            $level = 'Silver';
        } else {
            $level = 'Bronze';
        }

        // UPDATE sesuai field tabel kamu
        $this->db->where('id_member', $id_member);
        $this->db->update('member', [
            'total_belanja' => $total_belanja,
            'level_member'  => $level   // disamakan dengan controller
        ]);
    }

    public function getById($id_penjualan)
    {
        $this->db->select('
            p.*,
            COALESCE(m.nama_member, p.nama_customer) AS nama_customer,
            m.level_member,
            o.nama_lengkap AS nama_operator,
            py.metode_pembayaran
        ', false); // ⬅️ penting

        $this->db->from('penjualan p');
        $this->db->join('member m', 'm.id_member = p.id_member', 'left');
        $this->db->join('operator o', 'o.operator_id = p.operator_id', 'left');
        $this->db->join('pembayaran py', 'py.id_pembayaran = p.id_pembayaran', 'left');
        $this->db->where('p.id_penjualan', $id_penjualan);

        return $this->db->get()->row();
    }


    public function getHeader($id_penjualan)
    {
        return $this->db
            ->select("
                p.id_penjualan,
                p.no_nota,
                p.tanggal,
                p.nama_customer,
                p.total_harga,
                p.diskon_member,
                p.total_bayar,

                op.nama_lengkap,
                m.nama_member,
                pb.metode_pembayaran,

                GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') AS nama_produk
            ", false)
            ->from('penjualan p')
            ->join('penjualan_detail pd', 'pd.id_penjualan = p.id_penjualan', 'left')
            ->join('produk pr', 'pr.id_produk = pd.id_produk', 'left')

            ->join('operator op', 'op.operator_id = p.operator_id', 'left')
            ->join('member m', 'm.id_member = p.id_member', 'left')
            ->join('pembayaran pb', 'pb.id_pembayaran = p.id_pembayaran', 'left')

            ->where('p.id_penjualan', $id_penjualan)
            ->group_by('p.id_penjualan')
            ->get()
            ->row();
    }


    public function getDetail($id_penjualan)
    {
        return $this->db
            ->select('
                pr.nama_produk,
                pd.imei,
                pd.harga_jual,
                pd.qty,
                pd.subtotal
            ')
            ->from('penjualan_detail pd')
            ->join('produk pr', 'pr.id_produk = pd.id_produk', 'left')
            ->where('pd.id_penjualan', $id_penjualan)
            ->get()
            ->result();
    }




    public function getAll($start_date = null, $end_date = null)
    {
        $this->db
            ->select("
                p.id_penjualan,
                p.no_nota,
                p.tanggal,
                p.nama_customer,
                p.total_harga,
                p.diskon_member,
                p.total_bayar,

                op.nama_lengkap,
                m.nama_member,
                pb.metode_pembayaran,

                pr.nama_produk,
                pd.imei,
                pd.harga_jual,
                pd.qty,
                pd.subtotal
            ", false)
            ->from('penjualan p')
            ->join('penjualan_detail pd', 'pd.id_penjualan = p.id_penjualan', 'left')
            ->join('produk pr', 'pr.id_produk = pd.id_produk', 'left')
            ->join('operator op', 'op.operator_id = p.operator_id', 'left')
            ->join('member m', 'm.id_member = p.id_member', 'left')
            ->join('pembayaran pb', 'pb.id_pembayaran = p.id_pembayaran', 'left');

        if ($start_date && $end_date) {
            $this->db->where('p.tanggal >=', $start_date);
            $this->db->where('p.tanggal <=', $end_date);
        }

        $this->db->order_by('p.tanggal', 'DESC');

        return $this->db->get()->result();
    }


    public function getData($search = null, $limit = 10, $offset = 0)
    {
        if ($search) {
            $where = "
                p.no_nota LIKE '%{$search}%'
                OR p.nama_customer LIKE '%{$search}%'
                OR op.nama_lengkap LIKE '%{$search}%'
                OR m.nama_member LIKE '%{$search}%'
                OR pr.nama_produk LIKE '%{$search}%'
            ";
            $this->db->where("($where)", null, false);
        }

        return $this->db
            ->select("
                p.id_penjualan,
                p.no_nota,
                p.tanggal,
                p.nama_customer,
                p.total_harga,
                p.diskon_member,
                p.total_bayar,

                op.nama_lengkap,
                m.nama_member,
                pb.metode_pembayaran,

                GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') AS nama_produk,
                SUM(pd.qty) AS total_qty
            ", false)
            ->from('penjualan p')
            ->join('penjualan_detail pd', 'pd.id_penjualan = p.id_penjualan', 'left')
            ->join('produk pr', 'pr.id_produk = pd.id_produk', 'left')
            ->join('operator op', 'op.operator_id = p.operator_id', 'left')
            ->join('member m', 'm.id_member = p.id_member', 'left')
            ->join('pembayaran pb', 'pb.id_pembayaran = p.id_pembayaran', 'left')
            ->group_by('p.id_penjualan')
            ->order_by('p.tanggal', 'DESC')
            ->limit($limit, $offset)   // 🔥 INI PENENTU PAGINATE
            ->get();
    }


}
