<style>
    .present_row {
        background-color: #c6efce;
    }

    .absent_row {
        background-color: #ffc7ce;
    }

    .header_table {
        background: #2f4050;
        color: #fff;
    }

    .summary-bar {
        margin: 15px 0;
        font-weight: bold;
    }

    .summary-bar .present {
        color: green;
    }

    .summary-bar .absent {
        color: red;
    }

    table th,
    table td {
        text-align: center;
        padding: 6px;
    }
</style>



<!--SUMMARY CARDS -->
<?php if (!empty($all_users)): ?>
<div class="row" style="margin: 20px 0;">

    <div class="col-md-4">
        <div style="background:#2f4050; color:#fff; border-radius:8px; padding:20px; text-align:center; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
            <div style="font-size:32px; font-weight:bold;"><?= $total_count ?></div>
            <div style="font-size:14px; margin-top:5px;">👥 Vue complète</div>
        </div>
    </div>

    <div class="col-md-4">
        <div style="background:#1e8449; color:#fff; border-radius:8px; padding:20px; text-align:center; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
            <div style="font-size:32px; font-weight:bold;"><?= $present_count ?></div>
            <div style="font-size:14px; margin-top:5px;">✔ Présents</div>
        </div>
    </div>

    <div class="col-md-4">
        <div style="background:#c0392b; color:#fff; border-radius:8px; padding:20px; text-align:center; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
            <div style="font-size:32px; font-weight:bold;"><?= $absent_count ?></div>
            <div style="font-size:14px; margin-top:5px;">✖ Absents</div>
        </div>
    </div>

</div>
<?php endif; ?>
<!-- ✅ DATE PICKER -->
<form method="post">
    <div style="text-align:right; margin: 20px 0; display:flex; justify-content:flex-end; align-items:center; gap:10px;">
        <input type="text"
            name="date"
            class="datepicker-day"
            placeholder="Choisir une date"
            value="<?= !empty($date) ? date('d/m/Y', strtotime($date)) : '' ?>"
            style="width:200px; padding:6px 12px; border:1px solid #ccc; border-radius:4px;">
        <button type="submit" class="btn btn-primary">Afficher</button>
        <button type="button" class="btn btn-success" onclick="exportExcel()">
           Export Excel
        </button>
    </div>
</form>
<!-- ✅ TABLE -->
<table border="1" width="100%">

    <thead class="header_table">
        <tr>
            <th>Matricule Pointeuse</th>
            <th>Matricule PAIE</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>1ère Entrée</th>
            <th>Dernière Sortie</th>
            <th>Statut</th>
        </tr>
    </thead>

    <tbody>

        <?php if (!empty($all_users)): ?>

            <?php foreach ($all_users as $u): ?>

                <tr class="<?= $u['class']; ?>">

                    <td><?= h($u['mat']); ?></td>
                    <td><?= h($u['mat_client']); ?></td>
                    <td><?= h($u['nom']); ?></td>
                    <td><?= h($u['prenom']); ?></td>

                    <td><?= $u['entree'] ?: '-' ?></td>
                    <td><?= $u['sortie'] ?: '-' ?></td>

                    <td>
                        <?php if ($u['status'] == "Présent"): ?>
                            ✔ Présent
                        <?php else: ?>
                            ✖ Absent
                        <?php endif; ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">Aucune donnée</td>
            </tr>

        <?php endif; ?>

    </tbody>
</table>

<!-- ✅ DATEPICKER INIT (only if not global) -->
<script>
    $(document).ready(function() {
        $('.datepicker-day').datepicker({
            dateFormat: 'dd/mm/yyyy',
            autoClose: true
        });
    });
</script>
<!-- SheetJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
function exportExcel() {
    var date = "<?= $date ?>";
    var formattedDate = date ? date.replace(/\//g, '-') : new Date().toISOString().slice(0,10);

    var rows = document.querySelectorAll("table tbody tr");
    var tableData = [];

    rows.forEach(function(row) {
        var cells = row.querySelectorAll("td");
        if (cells.length > 0) {
            var rowData = {
                class: row.classList.contains('present_row') ? 'present' : (row.classList.contains('absent_row') ? 'absent' : ''),
                cells: []
            };
            for (var i = 0; i < cells.length; i++) {
                rowData.cells.push(cells[i].innerText.trim() || '-');
            }
            tableData.push(rowData);
        }
    });

    function escapeXml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    var lt = '<';
    var q  = '?';

    var xmlContent = lt + q + 'xml version="1.0" encoding="UTF-8"' + q + '>' + "\n";
    xmlContent += lt + q + 'mso-application progid="Excel.Sheet"' + q + '>' + "\n";
    xmlContent += '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' + "\n";
    xmlContent += '          xmlns:o="urn:schemas-microsoft-com:office:office"' + "\n";
    xmlContent += '          xmlns:x="urn:schemas-microsoft-com:office:excel"' + "\n";
    xmlContent += '          xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"' + "\n";
    xmlContent += '          xmlns:html="http://www.w3.org/TR/REC-html40">' + "\n";
    xmlContent += '<Styles>' + "\n";
    xmlContent += '  <Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Interior/></Style>' + "\n";
    xmlContent += '  <Style ss:ID="Header"><Interior ss:Color="#2F4050" ss:Pattern="Solid"/><Font ss:Color="#FFFFFF" ss:Bold="1"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/></Style>' + "\n";
    xmlContent += '  <Style ss:ID="Present"><Interior ss:Color="#C6EFCE" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/></Style>' + "\n";
    xmlContent += '  <Style ss:ID="Absent"><Interior ss:Color="#FFC7CE" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/></Style>' + "\n";
    xmlContent += '</Styles>' + "\n";
    xmlContent += '<Worksheet ss:Name="Pointage">' + "\n";
    xmlContent += '<Table ss:ExpandedColumnCount="7" ss:ExpandedRowCount="' + (tableData.length + 1) + '" x:FullColumns="1" x:FullRows="1">' + "\n";

    // Header row
    xmlContent += '<Row>';
    xmlContent += '<Cell ss:StyleID="Header"><Data ss:Type="String">Matricule Pointeuse</Data></Cell>';
    xmlContent += '<Cell ss:StyleID="Header"><Data ss:Type="String">Matricule PAIE</Data></Cell>';
    xmlContent += '<Cell ss:StyleID="Header"><Data ss:Type="String">Nom</Data></Cell>';
    xmlContent += '<Cell ss:StyleID="Header"><Data ss:Type="String">Pr\u00e9nom</Data></Cell>';
    xmlContent += '<Cell ss:StyleID="Header"><Data ss:Type="String">1\u00e8re Entr\u00e9e</Data></Cell>';
    xmlContent += '<Cell ss:StyleID="Header"><Data ss:Type="String">Derni\u00e8re Sortie</Data></Cell>';
    xmlContent += '<Cell ss:StyleID="Header"><Data ss:Type="String">Statut</Data></Cell>';
    xmlContent += '</Row>' + "\n";

    // Data rows
    for (var i = 0; i < tableData.length; i++) {
        var row = tableData[i];
        var styleID = row.class === 'present' ? 'Present' : (row.class === 'absent' ? 'Absent' : 'Default');
        xmlContent += '<Row>';
        for (var j = 0; j < row.cells.length; j++) {
            xmlContent += '<Cell ss:StyleID="' + styleID + '"><Data ss:Type="String">' + escapeXml(row.cells[j]) + '</Data></Cell>';
        }
        xmlContent += '</Row>' + "\n";
    }

    xmlContent += '</Table></Worksheet></Workbook>';

    var blob = new Blob([xmlContent], { type: 'application/vnd.ms-excel' });
    var link = document.createElement('a');
    var url = URL.createObjectURL(blob);
    link.href = url;
    link.download = 'pointage_' + formattedDate + '.xls';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}
</script>