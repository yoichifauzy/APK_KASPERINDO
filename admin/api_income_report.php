<?php
require_once '../config/cek_login.php';
otorisasi(['admin']);
include '../config/database.php';
/** @var mysqli $conn */

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

function safeDate($s)
{
    $s = trim($s);
    if (!$s) return null;
    $t = strtotime($s);
    return $t ? date('Y-m-d', $t) : null;
}

function detectCreatorColumn($conn)
{
    $c1 = $conn->query("SHOW COLUMNS FROM pembayaran LIKE 'ditambahkan_oleh'");
    if ($c1 && $c1->num_rows > 0) return 'ditambahkan_oleh';
    $c2 = $conn->query("SHOW COLUMNS FROM pembayaran LIKE 'dibuat_oleh'");
    if ($c2 && $c2->num_rows > 0) return 'dibuat_oleh';
    return null;
}

$from = safeDate($_GET['from'] ?? null) ?? date('Y-m-d', strtotime('-29 days'));
$to = safeDate($_GET['to'] ?? null) ?? date('Y-m-d');
$category = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null;

if ($from && $to && $from > $to) {
    $tmp = $from;
    $from = $to;
    $to = $tmp;
}

$creator_col = detectCreatorColumn($conn);
$operator_join = '';
$operator_select = "'' AS operator_name";
if ($creator_col) {
    $operator_join = " LEFT JOIN user u_op ON p." . $creator_col . " = u_op.id_user";
    $operator_select = "COALESCE(u_op.username, CAST(p." . $creator_col . " AS CHAR)) AS operator_name";
}

if ($action === 'summary') {
    // summary KPIs and chart data
    $resp = ['ok' => true];

    $stmtAll = $conn->prepare("SELECT COALESCE(SUM(COALESCE(p.jumlah, k.jumlah)),0) AS total, COUNT(*) AS cnt, COALESCE(AVG(COALESCE(p.jumlah, k.jumlah)),0) AS avg FROM pembayaran p LEFT JOIN kas k ON p.id_kas = k.id_kas WHERE p.status='lunas'");
    $stmtAll->execute();
    $all = $stmtAll->get_result()->fetch_assoc();

    $resp['summary'] = [
        'all_income' => floatval($all['total'] ?? 0),
        'all_count' => intval($all['cnt'] ?? 0),
        'all_avg' => floatval($all['avg'] ?? 0),
        'range_from' => $from,
        'range_to' => $to
    ];

    $stmtRange = $conn->prepare("SELECT COALESCE(SUM(COALESCE(p.jumlah, k.jumlah)),0) AS total, COUNT(*) AS cnt, COALESCE(AVG(COALESCE(p.jumlah, k.jumlah)),0) AS avg FROM pembayaran p LEFT JOIN kas k ON p.id_kas = k.id_kas WHERE DATE(p.tanggal_bayar) BETWEEN ? AND ? AND p.status='lunas'");
    $stmtRange->bind_param('ss', $from, $to);
    $stmtRange->execute();
    $range = $stmtRange->get_result()->fetch_assoc();
    $resp['summary']['range_income'] = floatval($range['total'] ?? 0);
    $resp['summary']['range_count'] = intval($range['cnt'] ?? 0);
    $resp['summary']['range_avg'] = floatval($range['avg'] ?? 0);

    $today = date('Y-m-d');
    $stmtToday = $conn->prepare("SELECT COALESCE(SUM(COALESCE(p.jumlah, k.jumlah)),0) AS total FROM pembayaran p LEFT JOIN kas k ON p.id_kas = k.id_kas WHERE DATE(p.tanggal_bayar) = ? AND p.status='lunas'");
    $stmtToday->bind_param('s', $today);
    $stmtToday->execute();
    $todayRow = $stmtToday->get_result()->fetch_assoc();
    $resp['summary']['today'] = floatval($todayRow['total'] ?? 0);

    $stmtRangeExp = $conn->prepare("SELECT COALESCE(SUM(jumlah),0) AS total FROM kas WHERE DATE(tanggal) BETWEEN ? AND ? AND jenis='pengeluaran'");
    $stmtRangeExp->bind_param('ss', $from, $to);
    $stmtRangeExp->execute();
    $rre = $stmtRangeExp->get_result()->fetch_assoc();
    $resp['summary']['range_expense'] = floatval($rre['total'] ?? 0);

    // chart: group by date in range (daily)
    // build daily labels between from..to
    $labels = [];
    $income_by_date = [];
    $expense_by_date = [];
    $period = new DatePeriod(new DateTime($from), new DateInterval('P1D'), (new DateTime($to))->modify('+1 day'));
    foreach ($period as $dt) {
        $d = $dt->format('Y-m-d');
        $labels[] = $d;
        $income_by_date[$d] = 0;
        $expense_by_date[$d] = 0;
    }

    // income per day
    // income per day: normalize to DATE(tanggal_bayar) so grouping matches daily labels
    $sqlc = "SELECT DATE(p.tanggal_bayar) AS ddate, SUM(COALESCE(p.jumlah, k.jumlah)) as total FROM pembayaran p LEFT JOIN kas k ON p.id_kas = k.id_kas WHERE DATE(p.tanggal_bayar) BETWEEN ? AND ? AND p.status='lunas'";
    $pc = [$from, $to];
    if ($category) {
        $sqlc .= " AND COALESCE(p.id_kategori, k.id_kategori)=?";
        $pc[] = $category;
    }
    $sqlc .= " GROUP BY DATE(p.tanggal_bayar) ORDER BY DATE(p.tanggal_bayar)";
    $stmtc = $conn->prepare($sqlc);
    $stmtc->bind_param(str_repeat('s', count($pc)), ...$pc);
    $stmtc->execute();
    $rc = $stmtc->get_result();
    while ($row = $rc->fetch_assoc()) {
        $k = $row['ddate'];
        if (isset($income_by_date[$k])) $income_by_date[$k] = floatval($row['total']);
    }

    // expense per day (from kas table, tanggal)
    $sqle = "SELECT DATE(tanggal) as ddate, SUM(jumlah) as total FROM kas WHERE DATE(tanggal) BETWEEN ? AND ? AND jenis='pengeluaran'";
    $pe = [$from, $to];
    if ($category) {
        $sqle .= " AND id_kategori=?";
        $pe[] = $category;
    }
    $sqle .= " GROUP BY DATE(tanggal) ORDER BY DATE(tanggal)";
    $stmte = $conn->prepare($sqle);
    $stmte->bind_param(str_repeat('s', count($pe)), ...$pe);
    $stmte->execute();
    $re = $stmte->get_result();
    while ($row = $re->fetch_assoc()) {
        $k = $row['ddate'];
        if (isset($expense_by_date[$k])) $expense_by_date[$k] = floatval($row['total']);
    }

    $resp['chart'] = [
        'labels' => array_values($labels),
        'income' => array_values($income_by_date),
        'expense' => array_values($expense_by_date)
    ];

    // operator breakdown (sum of pembayaran per operator)
    if ($creator_col) {
        $sqlop = "SELECT " . $operator_select . ", SUM(COALESCE(p.jumlah, k.jumlah)) AS total FROM pembayaran p LEFT JOIN kas k ON p.id_kas = k.id_kas" . $operator_join . " WHERE DATE(p.tanggal_bayar) BETWEEN ? AND ? AND p.status='lunas' GROUP BY operator_name ORDER BY total DESC LIMIT 20";
        $stmtop = $conn->prepare($sqlop);
        $stmtop->bind_param('ss', $from, $to);
        $stmtop->execute();
        $rop = $stmtop->get_result();
        $op_labels = [];
        $op_data = [];
        while ($r = $rop->fetch_assoc()) {
            $op_labels[] = $r['operator_name'] ?: '-';
            $op_data[] = floatval($r['total']);
        }
        $resp['operators'] = ['labels' => $op_labels, 'data' => $op_data];
    } else {
        $resp['operators'] = ['labels' => [], 'data' => []];
    }

    // category breakdown: pemasukan per kategori (from pembayaran/kat. kas)
    $sqlcat = "SELECT kk.nama AS kategori, SUM(COALESCE(p.jumlah, k.jumlah)) AS total FROM pembayaran p LEFT JOIN kas k ON p.id_kas = k.id_kas LEFT JOIN kas_kategori kk ON kk.id_kategori = COALESCE(p.id_kategori, k.id_kategori) WHERE DATE(p.tanggal_bayar) BETWEEN ? AND ? AND p.status='lunas'";
    $pcat = [$from, $to];
    if ($category) {
        $sqlcat .= " AND COALESCE(p.id_kategori, k.id_kategori)=?";
        $pcat[] = $category;
    }
    $sqlcat .= " GROUP BY kk.nama ORDER BY total DESC LIMIT 10";
    $stmtcat = $conn->prepare($sqlcat);
    $stmtcat->bind_param(str_repeat('s', count($pcat)), ...$pcat);
    $stmtcat->execute();
    $rcat = $stmtcat->get_result();
    $labels = [];
    $cd = [];
    while ($r = $rcat->fetch_assoc()) {
        $labels[] = $r['kategori'] ?: 'Uncategorized';
        $cd[] = floatval($r['total']);
    }
    $resp['category'] = ['labels' => $labels, 'data' => $cd];

    echo json_encode($resp);
    exit;
}

if ($action === 'transactions') {
    // DataTables server-side processing
    $draw = intval($_GET['draw'] ?? 0);
    $start = intval($_GET['start'] ?? 0);
    $length = intval($_GET['length'] ?? 10);

    // base where
    $where = "WHERE DATE(p.tanggal_bayar) BETWEEN ? AND ? AND p.status='lunas'";
    $params = [$from, $to];
    $types = 'ss';
    if ($category) {
        $where .= " AND COALESCE(p.id_kategori, k.id_kategori)=?";
        $params[] = $category;
        $types .= 's';
    }

    // total records
    $countSql = "SELECT COUNT(*) as cnt FROM pembayaran p LEFT JOIN kas k ON p.id_kas = k.id_kas $where";
    $stmt = $conn->prepare($countSql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $tot = $stmt->get_result()->fetch_assoc()['cnt'];

    // data
    $dataSql = "SELECT p.id_pembayaran, p.tanggal_bayar, u.nama_lengkap, COALESCE(kk.nama,'') AS kategori, COALESCE(p.jumlah, k.jumlah) AS jumlah, p.metode, p.status, " . $operator_select . ", p.bukti FROM pembayaran p LEFT JOIN user u ON p.id_user=u.id_user LEFT JOIN kas k ON p.id_kas = k.id_kas LEFT JOIN kas_kategori kk ON kk.id_kategori = COALESCE(p.id_kategori, k.id_kategori)" . $operator_join . " $where ORDER BY p.tanggal_bayar DESC LIMIT ?, ?";
    $stmt2 = $conn->prepare($dataSql);
    // bind params + start,length
    $bindTypes = $types . 'ii';
    $bindParams = array_merge($params, [$start, $length]);
    $stmt2->bind_param($bindTypes, ...$bindParams);
    $stmt2->execute();
    $res = $stmt2->get_result();
    $rows = [];
    while ($r = $res->fetch_assoc()) {
        $rows[] = [
            'id_pembayaran' => $r['id_pembayaran'],
            'tanggal_bayar' => $r['tanggal_bayar'],
            'nama_lengkap' => $r['nama_lengkap'],
            'kategori' => $r['kategori'],
            'jumlah' => floatval($r['jumlah']),
            'metode' => $r['metode'],
            'status' => $r['status'],
            'operator' => $r['operator_name'],
            'bukti' => $r['bukti']
        ];
    }

    echo json_encode(['draw' => $draw, 'recordsTotal' => intval($tot), 'recordsFiltered' => intval($tot), 'data' => $rows]);
    exit;
}

// simple transactions list (for client-side DataTable) — reuse operator query
if ($action === 'transactions_simple') {
    try {
        $where = "WHERE DATE(p.tanggal_bayar) BETWEEN ? AND ? AND p.status='lunas'";
        $params = [$from, $to];
        if ($category) {
            $where .= " AND COALESCE(p.id_kategori, k.id_kategori)=?";
            $params[] = $category;
        }

        $sql = "SELECT p.id_pembayaran, p.tanggal_bayar, p.status, COALESCE(p.jumlah, k.jumlah) AS jumlah, p.bukti,
                   kk.nama AS kategori_nama,
                   u_siswa.nama_lengkap AS siswa_nama,
                   u_siswa.username AS siswa_username,
                   k.keterangan AS kas_ket, " . $operator_select . "
                FROM pembayaran p
                LEFT JOIN user u_siswa ON p.id_user = u_siswa.id_user
                LEFT JOIN kas k ON p.id_kas = k.id_kas
                LEFT JOIN kas_kategori kk ON kk.id_kategori = COALESCE(p.id_kategori, k.id_kategori)" . $operator_join . "
                " . $where . "
                ORDER BY p.tanggal_bayar DESC, p.id_pembayaran DESC";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException($conn->error ?: 'Gagal menyiapkan query transaksi');
        }
        $types = str_repeat('s', count($params));
        if ($types) {
            $stmt->bind_param($types, ...$params);
        }
        if (!$stmt->execute()) {
            throw new RuntimeException($stmt->error ?: 'Gagal menjalankan query transaksi');
        }
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) {
            $rows[] = [
                'id_pembayaran' => $r['id_pembayaran'],
                'tanggal_bayar' => $r['tanggal_bayar'],
                'nama_lengkap' => $r['siswa_nama'],
                'kategori' => $r['kategori_nama'],
                'jumlah' => floatval($r['jumlah']),
                'status' => $r['status'],
                'operator' => $r['operator_name'] ?? '',
                'bukti' => $r['bukti']
            ];
        }
        echo json_encode(['ok' => true, 'data' => $rows]);
    } catch (Throwable $e) {
        error_log('transactions_simple failed: ' . $e->getMessage());
        echo json_encode(['ok' => false, 'data' => [], 'error' => $e->getMessage()]);
    }
    exit;
}

// export csv or pdf (simple csv implementation)
if (isset($_GET['action']) && $_GET['action'] === 'export_csv') {
    $fname = 'income_report_' . date('Ymd_His') . '.csv';
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $fname . '"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Date', 'Name', 'Category', 'Amount', 'Method', 'Status', 'Operator']);
    $sql = "SELECT p.id_pembayaran, p.tanggal_bayar, u.nama_lengkap, COALESCE(kk.nama,'') AS kategori, COALESCE(p.jumlah, k.jumlah) AS jumlah, p.metode, p.status, " . $operator_select . " FROM pembayaran p LEFT JOIN user u ON p.id_user=u.id_user LEFT JOIN kas k ON p.id_kas = k.id_kas LEFT JOIN kas_kategori kk ON kk.id_kategori = COALESCE(p.id_kategori, k.id_kategori)" . $operator_join . " WHERE DATE(p.tanggal_bayar) BETWEEN ? AND ? AND p.status='lunas'";
    $p = [$from, $to];
    if ($category) {
        $sql .= " AND COALESCE(p.id_kategori, k.id_kategori)=?";
        $p[] = $category;
    }
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('s', count($p)), ...$p);
    $stmt->execute();
    $r = $stmt->get_result();
    while ($row = $r->fetch_assoc()) {
        fputcsv($out, [$row['id_pembayaran'], $row['tanggal_bayar'], $row['nama_lengkap'], $row['kategori'], $row['jumlah'], $row['metode'], $row['status'], $row['operator_name']]);
    }
    fclose($out);
    exit;
}

// simple PDF link could be added using existing export_pdf.php in operator folder, redirect there with params
if (isset($_GET['action']) && $_GET['action'] === 'export_pdf') {
    // redirect to operator/export_pdf.php if exists, else return JSON error
    $target = '../operator/export_pdf.php?from=' . urlencode($from) . '&to=' . urlencode($to) . '&category=' . urlencode($category);
    header('Location: ' . $target);
    exit;
}

echo json_encode(['ok' => false, 'error' => 'unknown action']);
exit;
