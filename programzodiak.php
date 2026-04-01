<?php
date_default_timezone_set("Asia/Jakarta");
session_start();

if (!isset($_SESSION['zodiak_history'])) {
    $_SESSION['zodiak_history'] = [];
}

function isValidDateSimple($tgl, $bln) {
    if ($bln < 1 || $bln > 12) return false;
    if ($tgl < 1 || $tgl > 31) return false;

    // bulan max 30 hari
    if (($bln == 4 || $bln == 6 || $bln == 9 || $bln == 11) && $tgl > 30) return false;

    // februari max 29 (simple, tanpa tahun)
    if ($bln == 2 && $tgl > 29) return false;

    return true;
}

$bulanList = [
  1=>"Januari",2=>"Februari",3=>"Maret",4=>"April",5=>"Mei",6=>"Juni",
  7=>"Juli",8=>"Agustus",9=>"September",10=>"Oktober",11=>"November",12=>"Desember"
];

$error = null;

if (isset($_GET['clear'])) {
    $_SESSION['zodiak_history'] = [];
    header("Location: index.php");
    exit;
}


if (isset($_POST['nama'], $_POST['tanggal'], $_POST['bulan'])) {
    $nama = trim($_POST['nama']);
    $tgl  = intval($_POST['tanggal']);
    $bln  = intval($_POST['bulan']);

    if ($nama === "") {
        $error = "Nama wajib diisi.";
    } else if (!isValidDateSimple($tgl, $bln)) {
        $error = "Tanggal tidak valid. Cek tanggal & bulan.";
    } else {
        
        $zodiak = "";
        $ikon = "";
        $badge = "";
        $hex = "";
        $ciri = "";

        if (($tgl >= 21 && $bln == 3) || ($tgl <= 19 && $bln == 4)) $zodiak = "Aries";
        if (($tgl >= 20 && $bln == 4) || ($tgl <= 20 && $bln == 5)) $zodiak = "Taurus";
        if (($tgl >= 21 && $bln == 5) || ($tgl <= 20 && $bln == 6)) $zodiak = "Gemini";
        if (($tgl >= 21 && $bln == 6) || ($tgl <= 22 && $bln == 7)) $zodiak = "Cancer";
        if (($tgl >= 23 && $bln == 7) || ($tgl <= 22 && $bln == 8)) $zodiak = "Leo";
        if (($tgl >= 23 && $bln == 8) || ($tgl <= 22 && $bln == 9)) $zodiak = "Virgo";
        if (($tgl >= 23 && $bln == 9) || ($tgl <= 22 && $bln == 10)) $zodiak = "Libra";
        if (($tgl >= 23 && $bln == 10) || ($tgl <= 21 && $bln == 11)) $zodiak = "Scorpio";
        if (($tgl >= 22 && $bln == 11) || ($tgl <= 21 && $bln == 12)) $zodiak = "Sagitarius";
        if (($tgl >= 22 && $bln == 12) || ($tgl <= 19 && $bln == 1)) $zodiak = "Capricorn";
        if (($tgl >= 20 && $bln == 1) || ($tgl <= 18 && $bln == 2)) $zodiak = "Aquarius";
        if (($tgl >= 19 && $bln == 2) || ($tgl <= 20 && $bln == 3)) $zodiak = "Pisces";

        if ($zodiak == "Aries")        $ikon = "♈";
        if ($zodiak == "Taurus")       $ikon = "♉";
        if ($zodiak == "Gemini")       $ikon = "♊";
        if ($zodiak == "Cancer")       $ikon = "♋";
        if ($zodiak == "Leo")          $ikon = "♌";
        if ($zodiak == "Virgo")        $ikon = "♍";
        if ($zodiak == "Libra")        $ikon = "♎";
        if ($zodiak == "Scorpio")      $ikon = "♏";
        if ($zodiak == "Sagitarius")   $ikon = "♐";
        if ($zodiak == "Capricorn")    $ikon = "♑";
        if ($zodiak == "Aquarius")     $ikon = "♒";
        if ($zodiak == "Pisces")       $ikon = "♓";
    
        if ($zodiak == "Aries")      { $hex="#ef4444"; $badge="z-aries"; }
        if ($zodiak == "Taurus")     { $hex="#22c55e"; $badge="z-taurus"; }
        if ($zodiak == "Gemini")     { $hex="#f59e0b"; $badge="z-gemini"; }
        if ($zodiak == "Cancer")     { $hex="#38bdf8"; $badge="z-cancer"; }
        if ($zodiak == "Leo")        { $hex="#fb7185"; $badge="z-leo"; }
        if ($zodiak == "Virgo")      { $hex="#a3e635"; $badge="z-virgo"; }
        if ($zodiak == "Libra")      { $hex="#60a5fa"; $badge="z-libra"; }
        if ($zodiak == "Scorpio")    { $hex="#a855f7"; $badge="z-scorpio"; }
        if ($zodiak == "Sagitarius") { $hex="#f97316"; $badge="z-sagitarius"; }
        if ($zodiak == "Capricorn")  { $hex="#94a3b8"; $badge="z-capricorn"; }
        if ($zodiak == "Aquarius")   { $hex="#22d3ee"; $badge="z-aquarius"; }
        if ($zodiak == "Pisces")     { $hex="#34d399"; $badge="z-pisces"; }

        // CIRI / SIMBOL
        if ($zodiak == "Aries")        $ciri = "Domba jantan.";
        if ($zodiak == "Taurus")       $ciri = "Banteng.";
        if ($zodiak == "Gemini")       $ciri = "Anak kembar.";
        if ($zodiak == "Cancer")       $ciri = "Kepiting.";
        if ($zodiak == "Leo")          $ciri = "Singa.";
        if ($zodiak == "Virgo")        $ciri = "Gadis (Virgo).";
        if ($zodiak == "Libra")        $ciri = "Timbangan.";
        if ($zodiak == "Scorpio")      $ciri = "Kalajengking.";
        if ($zodiak == "Sagitarius")   $ciri = "Pemanah.";
        if ($zodiak == "Capricorn")    $ciri = "Kambing laut.";
        if ($zodiak == "Aquarius")     $ciri = "Pembawa air.";
        if ($zodiak == "Pisces")       $ciri = "Ikan.";

        $waktu = date("d M Y, H:i:s") . " WIB";

        $data = [
            'waktu' => $waktu,
            'nama' => $nama,
            'tgl' => $tgl,
            'bln' => $bln,
            'bulanNama' => $bulanList[$bln],
            'zodiak' => $zodiak,
            'ikon' => $ikon,
            'badge' => $badge,
            'hex' => $hex,
            'ciri' => $ciri
        ];

        array_unshift($_SESSION['zodiak_history'], $data);
        $_SESSION['zodiak_history'] = array_slice($_SESSION['zodiak_history'], 0, 20);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Program Zodiak</title>
  <style>
    :root{--bg:#0b1220;--stroke:#1f2f55;--text:#e5e7eb;--muted:#9aa7bd;}
    *{box-sizing:border-box}
    body{
      margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;
      background:
        radial-gradient(900px 500px at 15% 10%, rgba(124,58,237,.28), transparent 60%),
        radial-gradient(900px 500px at 80% 20%, rgba(59,130,246,.20), transparent 60%),
        var(--bg);
      color:var(--text);
    }
    .wrap{max-width:980px;margin:42px auto;padding:0 16px;}
    .title{font-size:22px;font-weight:1000;margin:0;}
    .sub{margin:6px 0 0;color:var(--muted);font-size:13px;}
    .card{
      margin-top:14px;
      background:linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02));
      border:1px solid var(--stroke);border-radius:18px;padding:16px;
      box-shadow:0 20px 60px rgba(0,0,0,.25);
      backdrop-filter: blur(6px);
    }
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
    @media(max-width:820px){.grid{grid-template-columns:1fr;}}
    label{display:block;font-size:12px;color:#cbd5e1;margin:10px 0 6px;}
    input,select{
      width:100%;padding:12px;border-radius:12px;
      border:1px solid var(--stroke);background:#08122a;color:var(--text);outline:none;
    }
    input:focus,select:focus{border-color:rgba(124,58,237,.65)}
    .row{display:flex;gap:10px;margin-top:14px;flex-wrap:wrap;}
    .btn{padding:12px 14px;border-radius:12px;border:0;cursor:pointer;font-weight:900;transition:transform .08s ease;}
    .btn:active{transform:scale(.98)}
    .btn-primary{background:linear-gradient(90deg,#7c3aed,#2563eb);color:white;}
    .btn-ghost{background:transparent;border:1px solid var(--stroke);color:#cbd5e1;}
    .panel{border:1px solid var(--stroke);border-radius:16px;padding:14px;background:#08122a;}
    .alert{padding:12px 14px;border-radius:14px;border:1px solid rgba(239,68,68,.35);background:rgba(239,68,68,.12);color:#fecaca;font-weight:800;}
    .muted{color:var(--muted);font-size:12px;}
    .big{font-size:18px;font-weight:1000;margin:0;}
    .badge{
      display:inline-flex;align-items:center;gap:10px;
      padding:8px 12px;border-radius:999px;font-size:13px;font-weight:1000;
      border:1px solid transparent;background:rgba(255,255,255,.03);
    }
    .badge .icon{font-size:18px;line-height:1;}
    .tableWrap{margin-top:12px;border:1px solid var(--stroke);border-radius:16px;overflow:hidden;}
    table{width:100%;border-collapse:separate;border-spacing:0;}
    th,td{padding:12px 10px;border-bottom:1px solid var(--stroke);font-size:13px;}
    th{background:#0a1635;color:#9db0d4;text-align:left;font-weight:900;}
    tr:hover td{background:#091536;}
    .empty{padding:14px;border:1px dashed var(--stroke);border-radius:14px;color:#9db0d4;text-align:center;}

    /* warna badge */
    .z-aries{border-color:rgba(239,68,68,.45);color:#fecaca;background:rgba(239,68,68,.12);}
    .z-taurus{border-color:rgba(34,197,94,.45);color:#bbf7d0;background:rgba(34,197,94,.12);}
    .z-gemini{border-color:rgba(245,158,11,.45);color:#fde68a;background:rgba(245,158,11,.12);}
    .z-cancer{border-color:rgba(56,189,248,.45);color:#bae6fd;background:rgba(56,189,248,.12);}
    .z-leo{border-color:rgba(251,113,133,.45);color:#fecdd3;background:rgba(251,113,133,.12);}
    .z-virgo{border-color:rgba(163,230,53,.45);color:#ecfccb;background:rgba(163,230,53,.12);}
    .z-libra{border-color:rgba(96,165,250,.45);color:#bfdbfe;background:rgba(96,165,250,.12);}
    .z-scorpio{border-color:rgba(168,85,247,.45);color:#e9d5ff;background:rgba(168,85,247,.12);}
    .z-sagitarius{border-color:rgba(249,115,22,.45);color:#fed7aa;background:rgba(249,115,22,.12);}
    .z-capricorn{border-color:rgba(148,163,184,.45);color:#e2e8f0;background:rgba(148,163,184,.12);}
    .z-aquarius{border-color:rgba(34,211,238,.45);color:#a5f3fc;background:rgba(34,211,238,.12);}
    .z-pisces{border-color:rgba(52,211,153,.45);color:#a7f3d0;background:rgba(52,211,153,.12);}
  </style>
</head>
<body>
  <div class="wrap">
    <h1 class="title">Program Cek Zodiak</h1>
    <p class="sub">Input nama + tanggal lahir. Output zodiak + ikon + ciri, masuk history.</p>

    <div class="card">
      <div class="grid">
        <!-- FORM -->
        <div>
          <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>

          <form method="post" class="panel">
            <label>Nama</label>
            <input type="text" name="nama" placeholder="contoh: Aren" required>

            <div class="grid" style="grid-template-columns:1fr 1fr;">
              <div>
                <label>Tanggal</label>
                <input type="number" name="tanggal" min="1" max="31" placeholder="1-31" required>
              </div>
              <div>
                <label>Bulan</label>
                <select name="bulan" required>
                  <option value="" disabled selected>Pilih bulan</option>
                  <?php foreach ($bulanList as $no => $namaBulan): ?>
                    <option value="<?= $no ?>"><?= $namaBulan ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="row">
              <button class="btn btn-primary" type="submit">Cek Zodiak</button>
<a class="btn btn-ghost" href="?clear=1" style="text-decoration:none; display:inline-block; line-height:normal;">
  Hapus History
</a>
            </div>
          </form>
        </div>

        <!-- HASIL TERAKHIR -->
        <div class="panel">
          <div class="muted">Hasil terakhir</div>

          <?php if (!empty($_SESSION['zodiak_history'])):
            $last = $_SESSION['zodiak_history'][0];
          ?>
            <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start; margin-top:10px;">
              <div>
                <p class="big"><?= htmlspecialchars($last['nama']) ?></p>
                <div class="muted">
                  Lahir: <?= $last['tgl'] ?> <?= htmlspecialchars($last['bulanNama']) ?> • <?= htmlspecialchars($last['waktu']) ?>
                </div>
              </div>

              <span class="badge <?= $last['badge'] ?>">
                <span class="icon"><?= htmlspecialchars($last['ikon']) ?></span>
                <?= htmlspecialchars($last['zodiak']) ?>
              </span>
            </div>

            <div style="margin-top:10px; font-size:13px; color:#cbd5e1;">
              Ciri: <b><?= htmlspecialchars($last['ciri']) ?></b>
            </div>

          <?php else: ?>
            <div class="empty" style="margin-top:10px;">Belum ada data. Isi form dulu.</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- HISTORY -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-top:14px;">
        <div style="font-weight:1000;">History</div>
        <div class="muted">Maks 20 data terakhir</div>
      </div>

      <?php if (!empty($_SESSION['zodiak_history'])): ?>
        <div class="tableWrap">
          <table>
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Zodiak</th>
                <th>Ciri</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($_SESSION['zodiak_history'] as $row): ?>
                <tr>
                  <td class="muted"><?= htmlspecialchars($row['waktu']) ?></td>
                  <td><?= htmlspecialchars($row['nama']) ?></td>
                  <td><?= $row['tgl'] ?> <?= htmlspecialchars($row['bulanNama']) ?></td>
                  <td>
                    <span class="badge <?= $row['badge'] ?>">
                      <span class="icon"><?= htmlspecialchars($row['ikon']) ?></span>
                      <?= htmlspecialchars($row['zodiak']) ?>
                    </span>
                  </td>
                  <td class="muted"><?= htmlspecialchars($row['ciri']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="empty" style="margin-top:10px;">History kosong.</div>
      <?php endif; ?>

    </div>
  </div>
</body>
</html>
