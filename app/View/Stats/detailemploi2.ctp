<?php
echo $this->Html->css('date-picker');
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- SheetJS + FileSaver -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/file-saver@2.0.5/dist/FileSaver.min.js"></script>

<!-- SheetJS pour Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.19.3/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/file-saver@2.0.5/dist/FileSaver.min.js"></script>

<style>
  .item-view {
    padding: 8px;
  }

  .buttons-pdf {
    display: none !important;
  }

  @media only screen and (max-width:700px) {
    .datepicker-here {
      width: 287px;
    }
  }

  .search-date {
    display: flex;
    justify-content: center;
    width: 100%;
    padding: 0 0 20px;
  }

  .item-view {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
  }

  table.dataTable thead th {
    border: 1px solid transparent;
  }

  .buttons-print {
    padding: 10px 18px !important;
    background: #08569a !important;
    color: #fff !important;
    border-radius: 5px !important;
    border: 0 solid !important;
  }

  .slash {
    display: none;
  }

  .total,
  .ttjr {
    width: 133px;
  }

  .date-filter {
    display: flex;
    justify-content: center;
    width: 100%;
    border-bottom: 1px solid #dedede;
    margin: 8px 10px 39px;
    padding: 0 0 32px;
  }

  .select2-container {
    width: 100% !important;
  }

  th {
    white-space: nowrap;
  }

  .dt-group .dataTables_filter,
  .dt-group .dataTables_length,
  .dt-group .dataTables_info,
  .dt-group .dataTables_paginate {
    display: none !important;
  }

  .dt-group thead .filters {
    display: none !important;
  }

  .dt-group .table-responsive {
    margin: 0;
  }

  .dt-group .table-responsive+.table-responsive {
    margin-top: 8px;
  }

  .export-toolbar {
    display: flex;
    gap: 10px;
    margin: 12px 0;
  }

  .export-toolbar .btn {
    border-radius: 6px;
    padding: 8px 14px;
    font-weight: 600;
  }

  .btn-excel {
    background: #198754;
    color: #fff;
  }

  .btn-xml {
    background: #8aa66b;
    color: #fff;
  }

  .btn-pdf {
    background: #dc3545;
    color: #fff;
  }

  #tbl_resume tfoot td {
    font-weight: 700;
    background: #f6f7fb;
  }

  @media print {
    .infos {
      display: flex;
    }

    @page {
      size: landscape
    }

    .print_table {
      display: block;
      page-break-inside: avoid;
    }

    .table td,
    .table th {
      padding: 0;
      margin: 0mm !important;
    }

    .table td a {
      text-decoration: none !important;
    }

    .table-earning {
      font-size: 11px;
      font-weight: 500;
    }

    .export-toolbar,
    .page_title_right {
      display: none !important;
    }
  }
</style>

<div class="row">
  <div class="col-md-12">
    <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
      <div class="page_title_left">
        <h3 class="f_s_25 f_w_700 dark_text"><?php echo h($title); ?></h3>
      </div>
      <div class="page_title_right">
        <button onclick="pdfprint()" class="btn btn-danger" style="margin-right:3px;">Imprimer / PDF</button>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#popup_add">Filtrer</button>
      </div>
    </div>
  </div>

  <!-- ===== Modal filtre ===== -->
  <div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content ">
        <div class="modal-header">
          <h5 class="modal-title">Filtrer par mois</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="<?php echo $this->Html->url(['action' => 'detailemploi2']); ?>" method="post" onsubmit="return select_date()" enctype="multipart/form-data">
          <div class="modal-body">
            <div class='row form-group filter'>
              <div class="col-md-12 row">
                <div class="col-12">
                  <h4 class="text-center m-b-25">Période</h4>
                </div>
                <div class="col-6">
                  <label>Mois</label>
                  <select class="form-control month">
                    <?php
                    $date_current = date("Y-m-d");
                    $date_currents = explode("-", $date_current);
                    for ($i = 1; $i <= 12; $i++) {
                      $class = ($i == $date_currents[1]) ? 'selected' : '';
                      $zero = ($i < 10) ? '0' : '';
                      echo "<option $class value='{$zero}{$i}'>{$zero}{$i}</option>";
                    }
                    ?>
                  </select>
                </div>
                <div class="col-6">
                  <label>Année</label>
                  <select class="form-control years">
                    <?php
                    for ($i = date("Y") - 5; $i <= date("Y"); $i++) {
                      $class = ($i == $date_currents[0]) ? 'selected' : '';
                      echo "<option $class value='{$i}'>{$i}</option>";
                    }
                    ?>
                  </select>
                </div>
              </div>
            </div>
            <input type="hidden" name="date" id="date_select">
          </div>
          <div class="modal-footer">
            <button type="button" class="color_button" data-dismiss="modal">Fermer</button>
            <button type="submit" class="filter color_button color_button3">Filtrer</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- ===== /Modal ===== -->


  <!-- ===== Export buttons ===== -->
  <div id="printArea" class="dt-group col-lg-12 m-t-25">
    <div class="export-toolbar mb-3">
      <button type="button" class="btn btn-success" onclick="exportExcel()">Export Excel</button>
      <button type="button" class="btn btn-xml" onclick="exportXML()">Export XML</button>
      <button type="button" class="btn btn-danger" onclick="pdfprint()">Export PDF</button>
    </div>

    <!-- ===== Tableau résumé ===== -->
    <h4 class="mb-3">Résumé par fonction / catégorie (heures travaillées 4–7h)</h4>
    <div class="table-responsive table--no-card">
      <table class="table table-bordered table-striped print_table" id="tbl_resume">
        <thead class="thead-dark">
          <tr>
            <th>Emploi occupé</th>
            <th>Catégorie</th>
            <th>Retard niv 1 (1h-2h)</th>
            <th>Retard niv 2 (2h-3h)</th>
            <th>Retard niv 3 (3h-4h)</th>
            <th>Retard niv 4 (4h-5h)</th>
            <th>Total les retards</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $TR1 = $TR2 = $TR3 = $TR4 = $TRT = 0;
          foreach ($buckets as $emploi => $cats):
            foreach ($cats as $cat => $row):
              $r1 = (int)($row['H7'] ?? 0);
              $r2 = (int)($row['H6'] ?? 0);
              $r3 = (int)($row['H5'] ?? 0);
              $r4 = (int)($row['H4'] ?? 0);
              $tot = $r1 + $r2 + $r3 + $r4;
              $TR1 += $r1;
              $TR2 += $r2;
              $TR3 += $r3;
              $TR4 += $r4;
              $TRT += $tot;
              if ($tot > 0):
          ?>
                <tr>
                  <td><?php echo h($emploi); ?></td>
                  <td><?php echo h($cat); ?></td>
                  <td><?php echo $r1; ?></td>
                  <td><?php echo $r2; ?></td>
                  <td><?php echo $r3; ?></td>
                  <td><?php echo $r4; ?></td>
                  <td><?php echo $tot; ?></td>
                </tr>

          <?php
              endif;
            endforeach;
          endforeach;
          ?>
        </tbody>
        <tfoot>
          <tr>
            <td><strong>Total:</strong></td>
            <td></td>
            <td><?php echo $TR1; ?></td>
            <td><?php echo $TR2; ?></td>
            <td><?php echo $TR3; ?></td>
            <td><?php echo $TR4; ?></td>
            <td><?php echo $TRT; ?></td>
          </tr>
          <?php
          // ===== Weighted hour calculation =====
          $W1 = 1;
          $W2 = 2;
          $W3 = 3;
          $W4 = 4;
          $H1 = $TR1 * $W1;
          $H2 = $TR2 * $W2;
          $H3 = $TR3 * $W3;
          $H4 = $TR4 * $W4;
          $TRH = $H1 + $H2 + $H3 + $H4;
          ?>
          <tr>
            <td><strong>Total heures pondérées:</strong></td>
            <td></td>
            <td><?php echo $H1; ?></td>
            <td><?php echo $H2; ?></td>
            <td><?php echo $H3; ?></td>
            <td><?php echo $H4; ?></td>
            <td><strong><?php echo $TRH; ?></strong></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- ===== Tableau détails ===== -->
    <h4 class="mt-4 mb-3">Détails des employés ayant travaillé moins de 8h</h4>
    <div class="table-responsive table--no-card">
      <table class="table table-bordered table-striped print_table" id="tbl_details">
        <thead class="thead-dark">
          <tr>
            <th>Matricule</th>
            <th>Nom complet</th>
            <th>Département</th>
            <th>Emploi</th>
            <th>Catégorie</th>
            <th>Date</th>
            <th>Entrée prévue</th>
            <th>Sortie prévue</th>
            <th>Entrée réelle</th>
            <th>Sortie réelle</th>
            <th>Heures manquantes</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($detailsHours)): ?>
            <tr>
              <td colspan="12" class="text-center text-muted">Aucun employé en retard pour cette période.</td>
            </tr>
            <?php else:
            $totalDelay = 0;
            foreach ($detailsHours as $r):
              $totalDelay += (float)$r['delay'];
            ?>
              <tr>
                <td><?php echo h($r['mat']); ?></td>
                <td><?php echo h($r['name']); ?></td>
                <td><?php echo h($r['dept']); ?></td>
                <td><?php echo h($r['emploi']); ?></td>
                <td><?php echo h($r['cat']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($r['date'])); ?></td>
                <td><?php echo h($r['in_plan']); ?></td>
                <td><?php echo h($r['out_plan']); ?></td>
                <td><?php echo h($r['in_real']); ?></td>
                <td><?php echo h($r['out_real']); ?></td>
                <td class="text-danger"><strong><?php echo h($r['delay']); ?> h</strong></td>
              </tr>
            <?php endforeach; ?>
            <tr class=" font-weight-bold">
              <td colspan="10" class="text-right">Total des heures manquantes :</td>
              <td class="text-danger"><?php echo number_format($totalDelay, 2); ?> h</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>



<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.2.3/js/dataTables.fixedHeader.min.js"></script>

<script>
  $(function() {
    $('.select_multi').select2();
  });

  function select_date() {
    var y = $(".years option:selected").val();
    var m = $(".month option:selected").val();
    var lastDay = new Date(parseInt(y), parseInt(m) - 1 + 1, 0).getDate();
    $("#date_select").val(y + '-' + m + '-01' + '/' + y + '-' + m + '-' + lastDay);
  }

  function tableToAOA(tbl) {
    const aoa = [];
    tbl.querySelectorAll('tr').forEach(tr => {
      const row = [];
      tr.querySelectorAll('th,td').forEach(td => row.push(td.innerText.trim()));
      aoa.push(row);
    });
    return aoa;
  }

  function exportExcel() {
    try {
      if (typeof XLSX === 'undefined') {
        console.warn('XLSX non chargé');
        return exportCSV();
      }
      const t1 = document.getElementById('tbl_resume');
      const t2 = document.getElementById('tbl_details');
      if (!t1 || !t2) {
        alert('Tables introuvables.');
        return;
      }

      const wb = XLSX.utils.book_new();
      const ws = XLSX.utils.table_to_sheet(t1, {
        raw: true,
        cellDates: true
      });
      XLSX.utils.sheet_add_aoa(ws, [
        ['']
      ], {
        origin: -1
      });
      const aoa2 = tableToAOA(t2);
      XLSX.utils.sheet_add_aoa(ws, aoa2, {
        origin: -1
      });
      XLSX.utils.book_append_sheet(wb, ws, 'Retards');

      const fname = 'Retards_<?php echo date("Ymd", strtotime($date_debut)); ?>_<?php echo date("Ymd", strtotime($date_fin)); ?>.xlsx';
      XLSX.writeFile(wb, fname, {
        bookType: 'xlsx',
        compression: true
      });
    } catch (e) {
      console.error(e);
      exportCSV();
    }
  }

  function exportCSV() {
    function tableToCSV(tbl) {
      const rows = tbl.querySelectorAll('tr');
      const out = [];
      rows.forEach(tr => {
        const cells = tr.querySelectorAll('th,td');
        const row = [];
        cells.forEach(td => row.push('"' + td.innerText.replace(/"/g, '""') + '"'));
        out.push(row.join(','));
      });
      return '\uFEFF' + out.join('\r\n');
    }
    const t1 = document.getElementById('tbl_resume'),
      t2 = document.getElementById('tbl_details');
    if (!t1 || !t2) {
      alert('Tables introuvables.');
      return;
    }

    saveAs(new Blob([tableToCSV(t1)], {
        type: 'text/csv;charset=utf-8;'
      }),
      'Resume_<?php echo date("Ymd", strtotime($date_debut)); ?>_<?php echo date("Ymd", strtotime($date_fin)); ?>.csv');
    saveAs(new Blob([tableToCSV(t2)], {
        type: 'text/csv;charset=utf-8;'
      }),
      'Details_<?php echo date("Ymd", strtotime($date_debut)); ?>_<?php echo date("Ymd", strtotime($date_fin)); ?>.csv');
  }

  function pdfprint() {
    const area = document.getElementById('printArea');
    if (!area) {
      window.print();
      return;
    }

    const w = window.open('', '_blank', 'width=1200,height=800');
    w.document.open();
    w.document.write(`<!DOCTYPE html>
      <html><head><meta charset="utf-8">
        <title><?php echo addslashes($title); ?></title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css">
        <style>
          body{padding:20px}
          .table{width:100%!important}
          .thead-dark th{background:#343a40;color:#fff}
          tfoot td{font-weight:700;background:#f6f7fb}
        </style>
      </head><body>${area.outerHTML}</body></html>`);
    w.document.close();
    w.focus();
    w.print();
    setTimeout(() => w.close(), 500);
  }

  function exportXML() {
    function tableToXML(tbl, sectionName) {
      var rows = tbl.querySelectorAll('tr');
      var xml = '  <' + sectionName + '>\n';
      for (var i = 0; i < rows.length; i++) {
        var cells = rows[i].querySelectorAll('th,td');
        if (!cells.length) continue;
        xml += '    <row>\n';
        for (var j = 0; j < cells.length; j++) {
          var tag = 'c' + (j + 1);
          var val = cells[j].innerText.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
          xml += '      <' + tag + '>' + val + '</' + tag + '>\n';
        }
        xml += '    </row>\n';
      }
      xml += '  </' + sectionName + '>\n';
      return xml;
    }
    var xml = '<' + '?xml version="1.0" encoding="UTF-8"?' + '>\n<retards>\n';
    xml += tableToXML(document.getElementById('tbl_resume'), 'resume');
    xml += tableToXML(document.getElementById('tbl_details'), 'details');
    xml += '</retards>\n';

    var blob = new Blob([xml], {
      type: 'application/xml'
    });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'Retards_<?php echo date("Ymd", strtotime($date_debut)); ?>_<?php echo date("Ymd", strtotime($date_fin)); ?>.xml';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
  }

  function toggleDebug(id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.style.display = (el.style.display === 'none' || el.style.display === '') ? 'table-row' : 'none';
  }
</script>