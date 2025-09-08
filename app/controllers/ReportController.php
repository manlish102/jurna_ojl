<?php
class ReportController {
    private $journalModel;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->journalModel = new Journal($db);
    }

    public function generatePDF() {
        // Check if user is logged in and is kepala_sekolah
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kepala_sekolah') {
            header("Location: /ojl-jurnal/login");
            exit();
        }

        // Ambil data jurnal - tanpa parameter untuk melihat semua
        $stmt = $this->journalModel->readAll();
        $journals = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Load library Dompdf
        require_once __DIR__ . '/../../lib/dompdf/autoload.inc.php';

        // Buat konten HTML untuk PDF
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Laporan Jurnal Harian OJL</title>
            <style>
                body { font-family: DejaVu Sans, sans-serif; }
                h1 { text-align: center; color: #007bff; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
                tr:nth-child(even) { background-color: #f9f9f9; }
                .header { text-align: center; margin-bottom: 20px; }
                .footer { margin-top: 30px; text-align: right; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Laporan Jurnal Harian OJL</h1>
                <p>Periode: ' . date('d F Y', strtotime('-1 month')) . ' - ' . date('d F Y') . '</p>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jenis Kegiatan</th>
                        <th>Catatan Penting</th>
                        <th>Pembuat</th>
                    </tr>
                </thead>
                <tbody>';

        $no = 1;
        foreach ($journals as $journal) {
            $html .= '
                    <tr>
                        <td>' . $no++ . '</td>
                        <td>' . date('d M Y', strtotime($journal['tanggal'])) . '</td>
                        <td>' . $journal['jenis_kegiatan'] . '</td>
                        <td>' . substr($journal['catatan_penting'], 0, 100) . (strlen($journal['catatan_penting']) > 100 ? '...' : '') . '</td>
                        <td>' . $journal['full_name'] . '</td>
                    </tr>';
        }

        $html .= '
                </tbody>
            </table>
            
            <div class="footer">
                <p>Dicetak pada: ' . date('d F Y H:i:s') . '</p>
                <p>Oleh: ' . $_SESSION['full_name'] . ' (' . $_SESSION['role'] . ')</p>
            </div>
        </body>
        </html>';

        try {
            // Buat PDF
            $dompdf = new Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            
            // Output PDF
            $dompdf->stream('laporan-jurnal-ojl.pdf', array('Attachment' => 0));
        } catch (Exception $e) {
            echo "Error generating PDF: " . $e->getMessage();
        }
    }

    public function generateReportPage() {
        // Check if user is logged in and is kepala_sekolah
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kepala_sekolah') {
            header("Location: /ojl-jurnal/login");
            exit();
        }

        // Ambil data jurnal - tanpa parameter untuk melihat semua
        $stmt = $this->journalModel->readAll();
        $journals = $stmt->fetchAll(PDO::FETCH_ASSOC);

        include_once __DIR__ . '/../views/report/generate.php';
    }
}
?>