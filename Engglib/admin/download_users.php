<?php
require_once 'auth_check.php';
require_once '../db_config.php';

$type   = $_GET['type']   ?? 'registered';
$format = $_GET['format'] ?? 'excel';     


$map = [
    'registered'   => ['table' => 'registrations',    'label' => 'Registered Users',   'date_col' => 'registered_at',  'date_label' => 'Registered At'],
    'approved'     => ['table' => 'approved_users',   'label' => 'Approved Users',     'date_col' => 'approved_at',    'date_label' => 'Approved At'],
    'disapproved'  => ['table' => 'disapproved_users','label' => 'Disapproved Users',  'date_col' => 'disapproved_at', 'date_label' => 'Disapproved At'],
];
if (!isset($map[$type])) { http_response_code(400); exit('Invalid type'); }

$cfg        = $map[$type];
$table      = $cfg['table'];
$label      = $cfg['label'];
$date_col   = $cfg['date_col'];
$date_label = $cfg['date_label'];

$db   = getDB();
$res  = $db->query("SELECT * FROM `$table` ORDER BY `$date_col` DESC");
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;
$db->close();

$filename = strtolower(str_replace(' ', '_', $label)) . '_' . date('Ymd_His');
$headers_row = ['#', 'Full Name', 'Affiliation', 'Designation', 'Email', 'Contact No.', 'Registered At', $date_label];


if ($format === 'excel') {
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header("Content-Disposition: attachment; filename=\"{$filename}.xls\"");
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    $date_str = date('F d, Y g:i A');
    $total    = count($rows);

    $accent_map = [
        'registered'  => '00C8E0',
        'approved'    => '4ADE80',
        'disapproved' => 'F87171',
    ];
    $accent = $accent_map[$type] ?? '00C8E0';

    function xesc($s) {
        return htmlspecialchars((string)$s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    $data_rows_xml = '';
    $i = 1;
    foreach ($rows as $row) {
        $z        = ($i % 2 === 0) ? 'Z' : 'W';
        $num      = $i;
        $name     = xesc($row['fullname']);
        $affil    = xesc($row['affiliation']);
        $desig    = xesc($row['designation']);
        $email    = xesc($row['email']);
        $contact  = xesc($row['contactno'] ?: '-');
        $reg_dt   = xesc(date('M d, Y g:i A', strtotime($row['registered_at'])));
        $act_dt   = xesc(date('M d, Y g:i A', strtotime($row[$date_col])));

        $data_rows_xml .=
"<Row ss:Height=\"20\">".
"<Cell ss:StyleID=\"N{$z}\"><Data ss:Type=\"Number\">{$num}</Data></Cell>".
"<Cell ss:StyleID=\"B{$z}\"><Data ss:Type=\"String\">{$name}</Data></Cell>".
"<Cell ss:StyleID=\"D{$z}\"><Data ss:Type=\"String\">{$affil}</Data></Cell>".
"<Cell ss:StyleID=\"C{$z}\"><Data ss:Type=\"String\">{$desig}</Data></Cell>".
"<Cell ss:StyleID=\"D{$z}\"><Data ss:Type=\"String\">{$email}</Data></Cell>".
"<Cell ss:StyleID=\"D{$z}\"><Data ss:Type=\"String\">{$contact}</Data></Cell>".
"<Cell ss:StyleID=\"D{$z}\"><Data ss:Type=\"String\">{$reg_dt}</Data></Cell>".
"<Cell ss:StyleID=\"D{$z}\"><Data ss:Type=\"String\">{$act_dt}</Data></Cell>".
"</Row>\n";
        $i++;
    }

    $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
    $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
    $xml .= ' xmlns:o="urn:schemas-microsoft-com:office:office"' . "\n";
    $xml .= ' xmlns:x="urn:schemas-microsoft-com:office:excel"' . "\n";
    $xml .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">' . "\n";

    $xml .= '<Styles>' . "\n";
    $xml .= '<Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/><Font ss:Size="9"/></Style>' . "\n";
    $xml .= '<Style ss:ID="TI"><Font ss:Bold="1" ss:Size="13" ss:Color="#1A2540"/><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/></Style>' . "\n";
    $xml .= '<Style ss:ID="ME"><Font ss:Size="9" ss:Color="#888888"/><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/></Style>' . "\n";
    $xml .= '<Style ss:ID="HD"><Font ss:Bold="1" ss:Size="9" ss:Color="#FFFFFF"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Interior ss:Color="#' . $accent . '" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#FFFFFF"/></Borders></Style>' . "\n";
    $xml .= '<Style ss:ID="NW"><Font ss:Size="9" ss:Color="#999999"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
    $xml .= '<Style ss:ID="NZ"><Font ss:Size="9" ss:Color="#999999"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Interior ss:Color="#EDF2F7" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
    $xml .= '<Style ss:ID="BW"><Font ss:Bold="1" ss:Size="9" ss:Color="#1A2540"/><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
    $xml .= '<Style ss:ID="BZ"><Font ss:Bold="1" ss:Size="9" ss:Color="#1A2540"/><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Interior ss:Color="#EDF2F7" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
    $xml .= '<Style ss:ID="CW"><Font ss:Bold="1" ss:Size="9" ss:Color="#' . $accent . '"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
    $xml .= '<Style ss:ID="CZ"><Font ss:Bold="1" ss:Size="9" ss:Color="#' . $accent . '"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Interior ss:Color="#EDF2F7" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
    $xml .= '<Style ss:ID="DW"><Font ss:Size="9" ss:Color="#555555"/><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
    $xml .= '<Style ss:ID="DZ"><Font ss:Size="9" ss:Color="#555555"/><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Interior ss:Color="#EDF2F7" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
    $xml .= '<Style ss:ID="SM"><Font ss:Bold="1" ss:Size="9" ss:Color="#1A2540"/><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Interior ss:Color="#F0F7FF" ss:Pattern="Solid"/><Borders><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#' . $accent . '"/></Borders></Style>' . "\n";
    $xml .= '</Styles>' . "\n";

    $xml .= '<Worksheet ss:Name="' . xesc($label) . '">' . "\n";
    $xml .= '<Table ss:DefaultRowHeight="18">' . "\n";
    $xml .= '<Column ss:Width="35"/>' . "\n";
    $xml .= '<Column ss:Width="160"/>' . "\n";
    $xml .= '<Column ss:Width="145"/>' . "\n";
    $xml .= '<Column ss:Width="115"/>' . "\n";
    $xml .= '<Column ss:Width="200"/>' . "\n";
    $xml .= '<Column ss:Width="115"/>' . "\n";
    $xml .= '<Column ss:Width="140"/>' . "\n";
    $xml .= '<Column ss:Width="140"/>' . "\n";

    $xml .= '<Row ss:Height="30"><Cell ss:StyleID="TI" ss:MergeAcross="7"><Data ss:Type="String">eResources Day 2026 — ' . xesc($label) . '</Data></Cell></Row>' . "\n";
    $xml .= '<Row ss:Height="16"><Cell ss:StyleID="ME" ss:MergeAcross="7"><Data ss:Type="String">UP Diliman College of Engineering Library</Data></Cell></Row>' . "\n";
    $xml .= '<Row ss:Height="14"><Cell ss:StyleID="ME" ss:MergeAcross="7"><Data ss:Type="String">Downloaded: ' . $date_str . '    |    Total records: ' . $total . '</Data></Cell></Row>' . "\n";
    $xml .= '<Row ss:Height="10"><Cell ss:StyleID="ME"><Data ss:Type="String"></Data></Cell></Row>' . "\n";

    $xml .= '<Row ss:Height="26">';
    $xml .= '<Cell ss:StyleID="HD"><Data ss:Type="String">#</Data></Cell>';
    $xml .= '<Cell ss:StyleID="HD"><Data ss:Type="String">FULL NAME</Data></Cell>';
    $xml .= '<Cell ss:StyleID="HD"><Data ss:Type="String">AFFILIATION</Data></Cell>';
    $xml .= '<Cell ss:StyleID="HD"><Data ss:Type="String">DESIGNATION</Data></Cell>';
    $xml .= '<Cell ss:StyleID="HD"><Data ss:Type="String">EMAIL ADDRESS</Data></Cell>';
    $xml .= '<Cell ss:StyleID="HD"><Data ss:Type="String">CONTACT NO.</Data></Cell>';
    $xml .= '<Cell ss:StyleID="HD"><Data ss:Type="String">REGISTERED AT</Data></Cell>';
    $xml .= '<Cell ss:StyleID="HD"><Data ss:Type="String">' . xesc($date_label) . '</Data></Cell>';
    $xml .= '</Row>' . "\n";

    $xml .= $data_rows_xml;

    $xml .= '<Row ss:Height="10"><Cell ss:StyleID="ME"><Data ss:Type="String"></Data></Cell></Row>' . "\n";
    $xml .= '<Row ss:Height="20"><Cell ss:StyleID="SM" ss:MergeAcross="7"><Data ss:Type="String">Total: ' . $total . ' ' . xesc($label) . '    |    eResources Day 2026 — UP Diliman College of Engineering Library    |    Generated: ' . $date_str . '</Data></Cell></Row>' . "\n";

    $xml .= '</Table>' . "\n";
    $xml .= '<WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel">';
    $xml .= '<Selected/><FreezePanes/><FrozenNoSplit/>';
    $xml .= '<SplitHorizontal>5</SplitHorizontal><TopRowBottomPane>5</TopRowBottomPane>';
    $xml .= '<ActivePane>2</ActivePane>';
    $xml .= '<Panes><Pane><Number>3</Number></Pane><Pane><Number>2</Number><ActiveRow>5</ActiveRow></Pane></Panes>';
    $xml .= '<PageSetup><Layout x:Orientation="Landscape"/><PageMargins x:Bottom="0.75" x:Left="0.7" x:Right="0.7" x:Top="0.75"/></PageSetup>';
    $xml .= '</WorksheetOptions>';
    $xml .= '</Worksheet>' . "\n";
    $xml .= '</Workbook>' . "\n";

    echo $xml;
    exit;
}


if ($format === 'pdf') {

 
    header('Content-Type: text/html; charset=utf-8');

    $title    = "eResources Day 2026 — $label";
    $date_str = date('F d, Y  g:i A');

   
    $color_map = [
        'registered'  => ['accent' => '#901335', 'badge_bg' => 'rgba(144,19,53,0.12)', 'badge_border' => 'rgba(144,19,53,0.4)'],
        'approved'    => ['accent' => '#00573f', 'badge_bg' => 'rgba(0,87,63,0.12)', 'badge_border' => 'rgba(0,87,63,0.4)'],
        'disapproved' => ['accent' => '#f87171', 'badge_bg' => 'rgba(220,53,69,0.12)', 'badge_border' => 'rgba(220,53,69,0.4)'],
    ];
    $c = $color_map[$type];

    $rows_html = '';
    $i = 1;
    foreach ($rows as $row) {
        $zebra = ($i % 2 === 0) ? 'background:#f8faff;' : '';
        $rows_html .= '<tr style="' . $zebra . '">'
            . '<td style="color:#999;text-align:center">' . $i++ . '</td>'
            . '<td style="font-weight:600;color:#1a2540">' . htmlspecialchars($row['fullname']) . '</td>'
            . '<td>' . htmlspecialchars($row['affiliation']) . '</td>'
            . '<td><span style="background:' . $c['badge_bg'] . ';border:1px solid ' . $c['badge_border'] . ';border-radius:4px;padding:2px 7px;font-size:0.7rem;color:' . $c['accent'] . '">' . htmlspecialchars($row['designation']) . '</span></td>'
            . '<td style="color:#555">' . htmlspecialchars($row['email']) . '</td>'
            . '<td style="font-family:Arial,sans-serif;font-size:0.78rem">' . htmlspecialchars($row['contactno'] ?: '—') . '</td>'
            . '<td style="font-size:0.75rem;color:#777">' . date('M d, Y', strtotime($row['registered_at'])) . '<br><span style="color:#aaa">' . date('g:i A', strtotime($row['registered_at'])) . '</span></td>'
            . '<td style="font-size:0.75rem;color:' . $c['accent'] . '">' . date('M d, Y', strtotime($row[$date_col])) . '<br><span style="color:#aaa">' . date('g:i A', strtotime($row[$date_col])) . '</span></td>'
            . '</tr>';
    }

    $count = count($rows);
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<title>{$title}</title>
<style>
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family: Arial, sans-serif; background:#fff; color:#262626; font-size:0.82rem; }

  .page-wrap { max-width:1100px; margin:0 auto; padding:2rem 1.5rem; }

  .report-header { display:flex; align-items:center; gap:1.2rem; padding-bottom:1.2rem; border-bottom:3px solid {$c['accent']}; margin-bottom:1.5rem; }
  .report-logo   { height:56px; object-fit:contain; }
  .report-title  { flex:1; }
  .report-title h1 { font-size:1.25rem; font-weight:800; color:#1a2540; line-height:1.2; }
  .report-title p  { font-size:0.75rem; color:#888; margin-top:0.25rem; }
  .report-meta   { text-align:right; font-size:0.72rem; color:#aaa; line-height:1.7; }

  .stats-row { display:flex; gap:1rem; margin-bottom:1.5rem; }
  .stat-box  { flex:1; border:1px solid #e8edf5; border-radius:8px; padding:0.75rem 1rem; text-align:center; }
  .stat-box .num { font-size:1.6rem; font-weight:800; color:{$c['accent']}; }
  .stat-box .lbl { font-size:0.68rem; color:#999; text-transform:uppercase; letter-spacing:0.08em; }

  table { width:100%; border-collapse:collapse; font-size:0.78rem; }
  thead tr { background:{$c['accent']}; color:#fff; }
  thead th { padding:0.55rem 0.7rem; text-align:left; font-weight:700; font-size:0.7rem; text-transform:uppercase; letter-spacing:0.06em; white-space:nowrap; }
  tbody td { padding:0.5rem 0.7rem; border-bottom:1px solid #edf2f7; vertical-align:top; }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr:hover { background:#f0f7ff; }

  .footer { margin-top:1.5rem; padding-top:1rem; border-top:1px solid #e2e8f0; font-size:0.7rem; color:#bbb; text-align:center; }


  @media print {
    body { font-size:0.75rem; }
    .no-print { display:none !important; }
    .page-wrap { padding:0.5rem; }
    thead tr { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .stat-box .num { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
  }

 
  .print-bar {
    position:fixed; top:0; left:0; right:0; z-index:999;
    background:#1a2540; color:#fff; padding:0.6rem 1.5rem;
    display:flex; align-items:center; gap:1rem;
    box-shadow:0 2px 12px rgba(0,0,0,0.2);
  }
  .print-bar span { font-size:0.82rem; opacity:0.75; flex:1; }
  .btn-print, .btn-close {
    padding:0.4rem 1.1rem; border-radius:6px; border:none; cursor:pointer;
    font-size:0.8rem; font-weight:600; transition:all 0.2s;
  }
  .btn-print { background:{$c['accent']}; color:#fff; }
  .btn-print:hover { opacity:0.85; }
  .btn-close { background:rgba(255,255,255,0.1); color:#fff; }
  .btn-close:hover { background:rgba(255,255,255,0.2); }
  .print-spacer { height:44px; }
</style>
</head>
<body>

<div class="print-bar no-print">
  <span>Click "Save as PDF" in your browser's print dialog to download as PDF.</span>
  <button class="btn-print" onclick="window.print()">🖨 Print / Save as PDF</button>
</div>
<div class="print-spacer no-print"></div>

<div class="page-wrap">
  <div class="report-header">
    <img src="../img/logo5.png" alt="Logo" class="report-logo" />
    <div class="report-title">
      <h1>{$title}</h1>
      <p>UP Diliman College of Engineering Library</p>
    </div>
    <div class="report-meta">
      Downloaded<br>{$date_str}<br><strong>{$count} record(s)</strong>
    </div>
  </div>

  <div class="stats-row">
    <div class="stat-box"><div class="num">{$count}</div><div class="lbl">Total {$label}</div></div>
  </div>

  <table>
    <thead>
      <tr>
        <th>#</th><th>Full Name</th><th>Affiliation</th><th>Designation</th>
        <th>Email</th><th>Contact No.</th><th>Registered At</th><th>{$date_label}</th>
      </tr>
    </thead>
    <tbody>
      {$rows_html}
    </tbody>
  </table>

  <div class="footer">eResources Day 2026 — UP Diliman College of Engineering Library &nbsp;|&nbsp; Generated: {$date_str}</div>
</div>

<script>

if (new URLSearchParams(location.search).get('autoprint') === '1') window.print();
</script>
</body>
</html>
HTML;
    exit;
}

http_response_code(400);
echo 'Invalid format';
