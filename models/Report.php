<?php
class Report
{
    private $conn;
    private $month;
    private $year;
    private $filters;

    public function __construct($conn, $month = null, $year = null, $filters = [])
    {
        $this->conn = $conn;
        $this->month = $month ?? date('m');  // Default ke bulan ini
        $this->year = $year ?? date('Y');    // Default ke tahun ini
        $this->filters = $filters;          // Filter tambahan
    }

    // Menyusun filter query SQL berdasarkan parameter
    private function buildFilterQuery(&$params, &$types)
    {
        $filterQuery = '';
        if (!empty($this->filters)) {
            foreach ($this->filters as $key => $value) {
                if (!empty($value)) {
                    $filterQuery .= " AND $key = ?";
                    $params[] = $value;
                    $types .= 's'; // Asumsikan semua filter adalah string
                }
            }
        }
        return $filterQuery;
    }

    // Mendapatkan metode pembayaran
    public function getPaymentMethods()
    {
        $paymentMethods = [];
        $sql_methods = "SELECT paymentMethod_tmpm FROM tbl_m_paymentmethod";
        $stmt_methods = $this->conn->prepare($sql_methods);
        $stmt_methods->execute();
        $result_methods = $stmt_methods->get_result();

        while ($row = $result_methods->fetch_assoc()) {
            $paymentMethods[] = $row['paymentMethod_tmpm'];
        }

        return $paymentMethods;
    }

    // Menghitung total penjualan pada bulan dan tahun tertentu
    public function getTotalSales()
    {
        $params = [$this->month, $this->year];
        $types = 'ii';
        $filterQuery = $this->buildFilterQuery($params, $types);

        $totalQuery = "SELECT SUM(totalOrder_tmo) AS totalPenjualan 
                       FROM tbl_m_order 
                       WHERE statusOrder_tmo = 'Close' 
                       AND MONTH(dateOrder_tmo) = ? AND YEAR(dateOrder_tmo) = ?" . $filterQuery;

        $stmt_total = $this->conn->prepare($totalQuery);
        $stmt_total->bind_param($types, ...$params);
        $stmt_total->execute();
        $totalResult = $stmt_total->get_result();
        $totalRow = $totalResult->fetch_assoc();

        return $totalRow['totalPenjualan'] ?? 0;
    }

    // Menghitung total jumlah item yang terjual
    public function getTotalItemsSold()
    {
        $params = [$this->month, $this->year];
        $types = 'ii';
        $filterQuery = $this->buildFilterQuery($params, $types);

        $itemTotalQuery = "SELECT SUM(t.quantity_tto) AS totalJumlahPenjualan
                           FROM tbl_t_order t
                           JOIN tbl_m_order o ON t.id_tmo = o.id_tmo
                           WHERE o.statusOrder_tmo = 'Close' 
                           AND MONTH(o.dateOrder_tmo) = ? AND YEAR(o.dateOrder_tmo) = ?" . $filterQuery;

        $stmt_itemTotal = $this->conn->prepare($itemTotalQuery);
        $stmt_itemTotal->bind_param($types, ...$params);
        $stmt_itemTotal->execute();
        $itemTotalResult = $stmt_itemTotal->get_result();
        $itemTotalRow = $itemTotalResult->fetch_assoc();

        return $itemTotalRow['totalJumlahPenjualan'] ?? 0;
    }

    // Mengambil data transaksi
    public function getTransactions()
    {
        $params = [$this->month, $this->year];
        $types = 'ii';
        $filterQuery = $this->buildFilterQuery($params, $types);

        $sql = "SELECT o.id_tmo, o.dateOrder_tmo, o.totalOrder_tmo, o.statusOrder_tmo, pm.paymentMethod_tmpm, o.typeOrder_tmo
                FROM tbl_m_order o
                JOIN tbl_m_paymentmethod pm ON o.id_tmpm = pm.id_tmpm
                WHERE o.statusOrder_tmo = 'Close' 
                AND MONTH(o.dateOrder_tmo) = ? AND YEAR(o.dateOrder_tmo) = ?" . $filterQuery . "
                ORDER BY o.dateOrder_tmo DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>
