<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/exceljs@4.3.0/dist/exceljs.min.js"></script>

<style>
	table.dataTable thead th {
		border: 1px solid #7c7c7c;
		padding: 5px 0 !important;
	}

	table.dataTable td {
		padding: 5px 0 !important;
	}

	.ttjr {
		width: 160px;
	}

	.total {
		width: 130px;
	}

	.date-filter {
		display: flex;
		justify-content: center;
		margin: 10px 0;
	}

	.badge {
		color: #fff;
		margin: 2px;
	}

	/* Total rows styling */
	.shift-total-row {
		background: #e9ecef !important;
		font-weight: bold;
	}

	.function-total-row {
		background: #28a745 !important;
		color: #fff !important;
		font-weight: bold;
	}

	.dept-shift-total-row {
		background: #17a2b8 !important;
		color: #fff !important;
		font-weight: bold;
	}

	.dept-total-row {
		background: #dc3545 !important;
		color: #fff !important;
		font-weight: bold;
	}

	/* Double shift row styling */
	.double-shift-row {
		background: #fffbe6 !important;
		border-left: 4px solid #ffc107 !important;
	}

	.buttons-pdf {
		display: none !important;
	}

	table.dataTable tbody td {
		font-size: 11px;
		color: inherit;
	}

	h3 {
		font-size: 20px;
	}
</style>

<div class="container-fluid">

	<!-- Info cards -->
	<div class="row mb-3">
		<div class="col-md-8">
			<div class="white_card card_height_100 mb_30">
				<div class="white_card_header">
					<div class="box_header m-0">
						<h3 class="m-0">Légende</h3>
					</div>
				</div>
				<div class="white_card_body">
					<?php

					foreach ($typerhs as $ty): ?>
						<span class="badge" style="background:<?= h($ty['Typerh']['color']) ?>;">
							<?= h($ty['Typerh']['name']) ?>
						</span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="white_card card_height_100 mb_30">
				<div class="white_card_header">
					<div class="box_header m-0">
						<h3 class="m-0">Retards</h3>
					</div>
				</div>
				<div class="white_card_body">
					<span class="badge" style="background:#03ae4d;">1 Retard</span>
					<span class="badge" style="background:#91d14e;">2 Retard</span>
					<span class="badge" style="background:#d4e00c;">3 Retard</span>
					<span class="badge" style="background:#ffcc00;">+3 Retard</span>
				</div>
			</div>
		</div>
	</div>

	<!-- Title + Filter -->
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h3><?= h($title) ?></h3>
		<button class="btn btn-primary" data-toggle="modal" data-target="#popup_add">Filtrer</button>
	</div>

	<!-- ✅ Export Excel button -->
	<button id="btn_export_excel" class="btn btn-success" style="margin:10px 0;">
		<i class="fa fa-file-excel"></i> Export Excel (Coloré)
	</button>

	<!-- Filter Modal -->
	<div class="modal fade" id="popup_add" tabindex="-1">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<form method="post" action="<?= $this->Html->url(['action' => 'statwithhour']) ?>">
					<!-- Hidden fields that will be submitted -->
					<input type="hidden" name="daterange" id="daterange_hidden"
						value="<?= h($date_debut . ' / ' . $date_fin) ?>">
					<div class="modal-header">
						<h5 class="modal-title">Filtrer</h5>
						<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="col-md-6">
								<label><strong>Date début</strong></label>
								<input type="date" id="filter_date_debut" class="form-control" value="<?= h($date_debut) ?>">
							</div>
							<div class="col-md-6">
								<label><strong>Date fin</strong></label>
								<input type="date" id="filter_date_fin" class="form-control" value="<?= h($date_fin) ?>">
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button class="btn btn-secondary" data-dismiss="modal">Fermer</button>
						<button type="submit" class="btn btn-primary" id="apply_filter">Appliquer</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Main Table -->
	<div class="table-responsive">
		<table id="exemple" class="table table-bordered table-striped text-center" style="font-size:11px">

			<thead class="thead-dark">
				<tr>
					<th>MAT</th>
					<th>Mat Client</th>
					<th>Nom & Prénom</th>
					<th>Fonction</th>
					<th>Service</th>

					<?php
					$jours = ["Fri" => "Ve", "Sat" => "Sa", "Sun" => "Di", "Mon" => "Lu", "Tue" => "Ma", "Wed" => "Me", "Thu" => "Je"];
					for ($i = 0; $i <= $days; $i++) {
						$d = date('Y-m-d', strtotime($date_debut . " +$i days"));
						$jourLabel = $jours[date('D', strtotime($d))];
						$thStyle   = (date('D', strtotime($d)) === 'Sun') ? "background:#e74c3c;color:#fff;" : "";
						echo "<th style='$thStyle'>" . date('d', strtotime($d)) . "<br>" . $jourLabel . "</th>";
					}
					?>

					<th>Total (h)</th>
					<th>Excess (h)</th>

					<?php foreach ($TYPERH_FOR_REPORT as $ty): ?>
						<th><?php echo h($ty['name']); ?></th>
					<?php endforeach; ?>
				</tr>
			</thead>

			<tbody>
				<?php

				$GREEN = '#03ae4d';
				$LEMON = '#fff7cc';
				$GREY  = '#7f7f80';

				$globalTotals      = array_fill(0, $days + 1, 0);
				$globalGrand       = 0;
				$globalExcessGrand = 0;

				$usersCount = count($usersView);
				$uIdx = 0;

				$prevSociete  = null;
				$prevChantier = null;
				$prevSection  = null;

				foreach ($usersView as $u):

					$uid = (int)$u['User']['id'];

					$dept = isset($departements[$u['User']['departement_id']])
						? trim($departements[$u['User']['departement_id']])
						: '-';

					$totalMinutes = 0;
					$totalExcess  = 0;

					$curSociete  = !empty($u['Societe']['nom'])  ? trim($u['Societe']['nom'])  : '-';
					$curChantier = !empty($u['Chantier']['nom']) ? trim($u['Chantier']['nom']) : '-';
					$curSection  = !empty($u['Section']['name']) ? trim($u['Section']['name']) : '-';

					$groupChanged = (
						$curSociete  !== $prevSociete  ||
						$curChantier !== $prevChantier ||
						$curSection  !== $prevSection
					);

					if ($groupChanged) {
						$prevSociete  = $curSociete;
						$prevChantier = $curChantier;
						$prevSection  = $curSection;
						echo "<tr style='background:#1a1a2e;color:#fff;font-weight:bold;font-size:11px;height:30px;'>";
						echo "<td style='position:relative;padding:0;border:none;'>";
						echo "<div style='position:absolute;left:10px;top:50%;transform:translateY(-50%);white-space:nowrap;color:#fff;font-weight:bold;font-size:11px;'>📁 " . h($curSociete) . " › " . h($curChantier) . " › " . h($curSection) . "</div>";
						echo "</td>";
						echo "<td style='border:none;'></td><td style='border:none;'></td><td style='border:none;'></td><td style='border:none;'></td>";
						for ($j = 0; $j <= $days; $j++) echo "<td style='border:none;'></td>";
						echo "<td style='border:none;'></td><td style='border:none;'></td>";
						foreach ($TYPERH_FOR_REPORT as $ty) echo "<td style='border:none;'></td>";
						echo "</tr>";
					}
				?>

					<tr>
						<td><?php echo h($u['User']['mat']); ?></td>
						<td><?php echo !empty($u['User']['mat_client']) ? h($u['User']['mat_client']) : '-'; ?></td>
						<td>
							<?php echo $this->Html->link(
								$u['User']['name'],
								array('controller' => 'users', 'action' => 'view', $u['User']['id'], $date_debut, $date_fin)
							); ?>
						</td>
						<td><?php echo !empty($u['Poste']['poste']) ? h($u['Poste']['poste']) : '-'; ?></td>
						<td><?php echo !empty($u['Departement']['name']) ? h($u['Departement']['name']) : '-'; ?></td>

						<?php
						for ($i = 0; $i <= $days; $i++):
							$d = date('Y-m-d', strtotime($date_debut . " +$i days"));
							$data = isset($u['Etat'][$d][0]) ? $u['Etat'][$d][0] : null;

							if ($data && is_array($data)):
								$manual = isset($data['manual']) ? (int)$data['manual'] : 0;
								if ($manual === 1) {
									$bgStyle = "background:$LEMON;color:#000;font-weight:bold";
								} else {
									$bgStyle = "background:$GREEN;color:#fff";
								}

								$heures_str = isset($data['heures_pratiques_str']) ? $data['heures_pratiques_str'] : '';
								$heures_raw = isset($data['heures_pratiques']) ? (float)$data['heures_pratiques'] : 0;

								$mins = 0;
								if (!empty($heures_str) && strpos($heures_str, ':') !== false) {
									list($hh, $mm) = explode(':', $heures_str);
									$mins = ((int)$hh * 60) + (int)$mm;
								} else {
									$mins = (int)round($heures_raw * 60);
								}

								$totalMinutes      += $mins;
								$globalTotals[$i]  += $mins;
								$globalGrand       += $mins;

								$dayExcess          = isset($data['excess_hours']) ? (int)$data['excess_hours'] : 0;
								$totalExcess       += $dayExcess;
								$globalExcessGrand += $dayExcess;

								if ($mins > 0) {
									echo "<td style='$bgStyle'>" . h($heures_str) . "</td>";
								} else {
									// ✅ Use TYPE_COLORS for etat, fallback to GREY
									$etat = isset($data['etat']) ? strtoupper($data['etat']) : 'R';
									$etatColor = isset($TYPE_COLORS[$etat]) ? $TYPE_COLORS[$etat] : $GREY;
									echo "<td style='background:$etatColor;color:#fff;'>$etat</td>";
								}

							else:
								echo "<td style='background:$GREY;color:#fff;'>R</td>";
							endif;
						endfor;
						?>

						<td><?php
							$th = floor($totalMinutes / 60);
							$tm = $totalMinutes % 60;
							echo str_pad($th, 2, '0', STR_PAD_LEFT) . ':' . str_pad($tm, 2, '0', STR_PAD_LEFT);
							?></td>

						<td><?php
							$exh = floor($totalExcess / 60);
							$exm = $totalExcess % 60;
							echo str_pad($exh, 2, '0', STR_PAD_LEFT) . ':' . str_pad($exm, 2, '0', STR_PAD_LEFT);
							?></td>

						<?php foreach ($TYPERH_FOR_REPORT as $ty): ?>
							<td>0</td>
						<?php endforeach; ?>
					</tr>

					<?php
					$nextDept = null;
					if ($uIdx + 1 < $usersCount) {
						$nu = $usersView[$uIdx + 1];
						$nextDept = isset($departements[$nu['User']['departement_id']])
							? trim($departements[$nu['User']['departement_id']])
							: '-';
					}

					$endOfDept = ($nextDept !== $dept);
					if ($endOfDept):
					?>
						<!-- DEPARTMENT TOTAL -->
						<tr style="background:#256093;color:#fff;font-weight:bold;font-size:11px">
							<td><?php echo h($dept); ?> — TOTAL</td>
							<td>--</td>
							<td>--</td>
							<td>--</td>
							<td>--</td>
							<?php for ($i = 0; $i <= $days; $i++) echo "<td>--</td>"; ?>
							<td>--</td>
							<td>--</td>
							<?php foreach ($TYPERH_FOR_REPORT as $ty): ?>
								<td>--</td>
							<?php endforeach; ?>
						</tr>
					<?php endif; ?>

				<?php
					$uIdx++;
				endforeach;
				?>

				<!-- GLOBAL TOTAL -->
				<tr style="background:#2c3e50;color:#fff;font-weight:bold;font-size:11px">
					<td>GLOBAL TOTAL</td>
					<td>--</td>
					<td>--</td>
					<td>--</td>
					<td>--</td>

					<?php
					for ($i = 0; $i <= $days; $i++) {
						$gh = floor($globalTotals[$i] / 60);
						$gm = $globalTotals[$i] % 60;
						echo "<td>" . str_pad($gh, 2, '0', STR_PAD_LEFT) . ':' . str_pad($gm, 2, '0', STR_PAD_LEFT) . "</td>";
					}
					?>

					<td><?php
						$ght = floor($globalGrand / 60);
						$gtm = $globalGrand % 60;
						echo str_pad($ght, 2, '0', STR_PAD_LEFT) . ':' . str_pad($gtm, 2, '0', STR_PAD_LEFT);
						?></td>

					<td><?php
						$gexh = floor($globalExcessGrand / 60);
						$gexm = $globalExcessGrand % 60;
						echo str_pad($gexh, 2, '0', STR_PAD_LEFT) . ':' . str_pad($gexm, 2, '0', STR_PAD_LEFT);
						?></td>

					<?php foreach ($TYPERH_FOR_REPORT as $ty): ?>
						<td>--</td>
					<?php endforeach; ?>
				</tr>

			</tbody>
		</table>

	</div>

	<!-- ✅ Hidden colored table -->
	<table id="colored_table" style="display:none;">
		<thead>
			<tr>
				<th>MAT</th>
				<th>Mat Client</th>
				<th>Nom & Prénom</th>
				<th>Fonction</th>
				<th>Service</th>
				<?php for ($i = 0; $i <= $days; $i++):
					$d = date('Y-m-d', strtotime($date_debut . " +$i days"));
				?>
					<th><?= date('d', strtotime($d)) . ' ' . $jours[date('D', strtotime($d))] ?></th>
				<?php endfor; ?>
				<th>Total (h)</th>
				<th>Excess (h)</th>
				<?php foreach ($TYPERH_FOR_REPORT as $ty): ?>
					<th><?= h($ty['name']) ?></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<?php
			$prevSociete2  = null;
			$prevChantier2 = null;
			$prevSection2  = null;
			$uIdx2 = 0;
			$usersCount2 = count($usersView);

			foreach ($usersView as $u2):
				$uid2  = (int)$u2['User']['id'];
				$dept2 = isset($departements[$u2['User']['departement_id']])
					? trim($departements[$u2['User']['departement_id']]) : '-';

				$totalMinutes2 = 0;
				$totalExcess2  = 0;

				$curSociete2  = !empty($u2['Societe']['nom'])   ? trim($u2['Societe']['nom'])   : '-';
				$curChantier2 = !empty($u2['Chantier']['nom'])  ? trim($u2['Chantier']['nom'])  : '-';
				$curSection2  = !empty($u2['Section']['name'])  ? trim($u2['Section']['name'])  : '-';

				$groupChanged2 = ($curSociete2 !== $prevSociete2 || $curChantier2 !== $prevChantier2 || $curSection2 !== $prevSection2);

				if ($groupChanged2):
					$prevSociete2  = $curSociete2;
					$prevChantier2 = $curChantier2;
					$prevSection2  = $curSection2;
					$totalCols2    = 5 + ($days + 1) + 2 + count($TYPERH_FOR_REPORT);
					echo "<tr style='background:#1a1a2e;color:#fff;font-weight:bold;'>";
					echo "<td style='background:#1a1a2e;color:#fff;'>📁 " . h($curSociete2) . " › " . h($curChantier2) . " › " . h($curSection2) . "</td>";
					for ($j = 1; $j < $totalCols2; $j++) echo "<td style='background:#1a1a2e;color:#fff;'></td>";
					echo "</tr>";
				endif;

				echo "<tr>";
				echo "<td>" . h($u2['User']['mat']) . "</td>";
				echo "<td>" . (!empty($u2['User']['mat_client']) ? h($u2['User']['mat_client']) : '-') . "</td>";
				echo "<td>" . h($u2['User']['name']) . "</td>";
				echo "<td>" . (!empty($u2['User']['Emploi_occupe']) ? h($u2['User']['Emploi_occupe']) : '-') . "</td>";
				echo "<td>" . (!empty($u2['Departement']['name']) ? h($u2['Departement']['name']) : '-') . "</td>";

				for ($i = 0; $i <= $days; $i++):
					$d2    = date('Y-m-d', strtotime($date_debut . " +$i days"));
					$data2 = isset($u2['Etat'][$d2][0]) ? $u2['Etat'][$d2][0] : null;

					if ($data2 && is_array($data2)):
						$manual2 = isset($data2['manual']) ? (int)$data2['manual'] : 0;
						$bg2     = $manual2 === 1 ? '#fff7cc' : '#03ae4d';
						$color2  = $manual2 === 1 ? '#000000' : '#ffffff';

						$heures_str2 = isset($data2['heures_pratiques_str']) ? $data2['heures_pratiques_str'] : '';
						$heures_raw2 = isset($data2['heures_pratiques']) ? (float)$data2['heures_pratiques'] : 0;

						$mins2 = 0;
						if (!empty($heures_str2) && strpos($heures_str2, ':') !== false) {
							list($hh2, $mm2) = explode(':', $heures_str2);
							$mins2 = ((int)$hh2 * 60) + (int)$mm2;
						} else {
							$mins2 = (int)round($heures_raw2 * 60);
						}

						$totalMinutes2 += $mins2;
						$dayExcess2     = isset($data2['excess_hours']) ? (int)$data2['excess_hours'] : 0;
						$totalExcess2  += $dayExcess2;

						if ($mins2 > 0) {
							echo "<td style='background:$bg2;color:$color2;'>" . h($heures_str2) . "</td>";
						} else {
							$etat2 = isset($data2['etat']) ? strtoupper($data2['etat']) : 'R';
							echo "<td style='background:$bg2;color:$color2;'>$etat2</td>";
						}
					else:
						echo "<td style='background:#7f7f80;color:#ffffff;'>R</td>";
					endif;
				endfor;

				$th2 = floor($totalMinutes2 / 60);
				$tm2 = $totalMinutes2 % 60;
				echo "<td>" . str_pad($th2, 2, '0', STR_PAD_LEFT) . ':' . str_pad($tm2, 2, '0', STR_PAD_LEFT) . "</td>";
				$exh2 = floor($totalExcess2 / 60);
				$exm2 = $totalExcess2 % 60;
				echo "<td>" . str_pad($exh2, 2, '0', STR_PAD_LEFT) . ':' . str_pad($exm2, 2, '0', STR_PAD_LEFT) . "</td>";
				foreach ($TYPERH_FOR_REPORT as $ty) echo "<td>0</td>";
				echo "</tr>";

				// Dept total
				$nextDept2 = null;
				if ($uIdx2 + 1 < $usersCount2) {
					$nu2 = $usersView[$uIdx2 + 1];
					$nextDept2 = isset($departements[$nu2['User']['departement_id']])
						? trim($departements[$nu2['User']['departement_id']]) : '-';
				}
				if ($nextDept2 !== $dept2):
					$tc2 = 5 + ($days + 1) + 2 + count($TYPERH_FOR_REPORT);
					echo "<tr style='background:#e74c3c;color:#fff;font-weight:bold;'>";
					echo "<td style='background:#e74c3c;color:#fff;'>" . h($dept2) . " — TOTAL</td>";
					for ($k = 1; $k < $tc2; $k++) echo "<td style='background:#e74c3c;color:#fff;'>--</td>";
					echo "</tr>";
				endif;

				$uIdx2++;
			endforeach;

			// Global total
			$tc3 = 5 + ($days + 1) + 2 + count($TYPERH_FOR_REPORT);
			echo "<tr style='background:#2c3e50;color:#fff;font-weight:bold;'>";
			echo "<td style='background:#2c3e50;color:#fff;'>GLOBAL TOTAL</td>";
			echo "<td style='background:#2c3e50;color:#fff;'>--</td>";
			echo "<td style='background:#2c3e50;color:#fff;'>--</td>";
			echo "<td style='background:#2c3e50;color:#fff;'>--</td>";
			echo "<td style='background:#2c3e50;color:#fff;'>--</td>";
			for ($i = 0; $i <= $days; $i++):
				$gh2 = floor($globalTotals[$i] / 60);
				$gm2 = $globalTotals[$i] % 60;
				echo "<td style='background:#2c3e50;color:#fff;'>" . str_pad($gh2, 2, '0', STR_PAD_LEFT) . ':' . str_pad($gm2, 2, '0', STR_PAD_LEFT) . "</td>";
			endfor;
			$ght2 = floor($globalGrand / 60);
			$gtm2 = $globalGrand % 60;
			echo "<td style='background:#2c3e50;color:#fff;'>" . str_pad($ght2, 2, '0', STR_PAD_LEFT) . ':' . str_pad($gtm2, 2, '0', STR_PAD_LEFT) . "</td>";
			$gexh2 = floor($globalExcessGrand / 60);
			$gexm2 = $globalExcessGrand % 60;
			echo "<td style='background:#2c3e50;color:#fff;'>" . str_pad($gexh2, 2, '0', STR_PAD_LEFT) . ':' . str_pad($gexm2, 2, '0', STR_PAD_LEFT) . "</td>";
			foreach ($TYPERH_FOR_REPORT as $ty) echo "<td style='background:#2c3e50;color:#fff;'>--</td>";
			echo "</tr>";
			?>
		</tbody>
	</table>

</div>
<script>
	$(document).ready(function() {
		$('#btn_export_excel').on('click', async function() {

			var workbook = new ExcelJS.Workbook();
			var worksheet = workbook.addWorksheet('Rapport');

			// ✅ Headers from DOM
			var cols = [];
			$('#colored_table thead tr th').each(function() {
				cols.push({
					header: $(this).text().trim(),
					key: 'c' + cols.length,
					width: 12
				});
			});
			worksheet.columns = cols;

			// ✅ Body rows — read everything from DOM, add nothing
			$('#colored_table tbody tr').each(function() {
				var rowData = [];
				var styles = [];

				$(this).find('td').each(function() {
					rowData.push($(this).text().trim());
					var s = $(this).attr('style') || '';
					var bgM = s.match(/background\s*:\s*([^;]+)/i) || s.match(/background-color\s*:\s*([^;]+)/i);
					var fgM = s.match(/(?:^|;)\s*color\s*:\s*([^;]+)/i);
					var bold = s.indexOf('bold') !== -1;
					styles.push({
						bg: bgM ? bgM[1].trim().replace('#', '').toUpperCase() : null,
						fg: fgM ? fgM[1].trim().replace('#', '').toUpperCase() : null,
						bold: bold
					});
				});

				var excelRow = worksheet.addRow(rowData);

				excelRow.eachCell(function(cell, col) {
					var st = styles[col - 1];
					if (st.bg) cell.fill = {
						type: 'pattern',
						pattern: 'solid',
						fgColor: {
							argb: 'FF' + st.bg
						}
					};
					if (st.fg) cell.font = {
						color: {
							argb: 'FF' + st.fg
						},
						bold: st.bold
					};
					else if (st.bold) cell.font = {
						bold: true
					};
				});
			});

			// ✅ Download
			var title = $('.f_s_25').text().trim() || 'rapport';
			var buffer = await workbook.xlsx.writeBuffer();
			var blob = new Blob([buffer], {
				type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
			});
			var url = URL.createObjectURL(blob);
			var a = document.createElement('a');
			a.href = url;
			a.download = title + '.xlsx';
			document.body.appendChild(a);
			a.click();
			setTimeout(function() {
				document.body.removeChild(a);
				URL.revokeObjectURL(url);
			}, 100);
		});
	});
</script>

<script>
	$(function() {
		$('#daterange').daterangepicker({
			opens: 'left',
			locale: {
				format: 'YYYY-MM-DD',
				separator: ' / ',
				applyLabel: 'Appliquer',
				cancelLabel: 'Annuler',
				fromLabel: 'De',
				toLabel: 'À',
				weekLabel: 'S',
				daysOfWeek: ['Di', 'Lu', 'Ma', 'Me', 'Je', 'Ve', 'Sa'],
				monthNames: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
				firstDay: 1
			}
		});
	});
</script>
<script>
	$(function() {
		// ✅ On submit update hidden daterange field
		$('#apply_filter').on('click', function(e) {
			var debut = $('#filter_date_debut').val();
			var fin = $('#filter_date_fin').val();
			if (!debut || !fin) {
				alert('Veuillez sélectionner les deux dates.');
				e.preventDefault();
				return;
			}
			$('#daterange_hidden').val(debut + ' / ' + fin);
		});
	});
</script>