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

	.badge {
		color: #fff;
		margin: 2px;
	}

	.buttons-pdf {
		display: none !important;
	}

	/* Use colored ExcelJS export instead of DataTables plain Excel */
	.buttons-excel {
		display: none !important;
	}

	table.dataTable tbody td {
		font-size: 11px;
		color: inherit;
	}

	h3 {
		font-size: 20px;
	}

	.filter-panel {
		background: #f8f9fa;
		border: 1px solid #dee2e6;
		border-radius: 8px;
		padding: 15px;
		margin-bottom: 15px;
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
					<?php foreach ($typerhs as $ty): ?>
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

	<!-- Title + Buttons -->
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h3><?= h($title) ?></h3>
		<div style="display:flex;gap:8px;align-items:center;">
			<button type="button" id="btn_export_excel" class="btn btn-success btn-sm">
				📊 Export Excel (Coloré)
			</button>
			<button class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#filterPanel">
				🔍 Filtrer
			</button>
		</div>
	</div>

	<!-- Filter Panel -->
	<div class="collapse mb-3 <?php echo ($filter_societe || $filter_chantier || $filter_section || $filter_dept || $filter_poste || $filter_categorie) ? 'show' : ''; ?>" id="filterPanel">
		<div class="filter-panel">
			<form method="post" action="<?php echo $this->Html->url(['action' => 'statwithhour']); ?>">
				<input type="hidden" name="daterange" id="daterange_hidden" value="<?php echo h($date_debut . ' / ' . $date_fin); ?>">
				<div class="form-row">
					<div class="col-md-2 mb-2">
						<label class="small font-weight-bold">Date début</label>
						<input type="date" id="filter_date_debut" class="form-control form-control-sm" value="<?php echo h($date_debut); ?>">
					</div>
					<div class="col-md-2 mb-2">
						<label class="small font-weight-bold">Date fin</label>
						<input type="date" id="filter_date_fin" class="form-control form-control-sm" value="<?php echo h($date_fin); ?>">
					</div>
					<div class="col-md-2 mb-2">
						<label class="small font-weight-bold">Société</label>
						<select name="societe_id" class="form-control form-control-sm">
							<option value="">Tous</option>
							<?php foreach ($societes as $id => $nom): ?>
								<option value="<?php echo $id; ?>" <?php echo ($filter_societe == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-2 mb-2">
						<label class="small font-weight-bold">Chantier</label>
						<select name="chantier_id" class="form-control form-control-sm">
							<option value="">Tous</option>
							<?php foreach ($chantiers as $id => $nom): ?>
								<option value="<?php echo $id; ?>" <?php echo ($filter_chantier == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-2 mb-2">
						<label class="small font-weight-bold">Section</label>
						<select name="section_id" class="form-control form-control-sm">
							<option value="">Tous</option>
							<?php foreach ($sections as $id => $nom): ?>
								<option value="<?php echo $id; ?>" <?php echo ($filter_section == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-2 mb-2">
						<label class="small font-weight-bold">Service</label>
						<select name="departement_id" class="form-control form-control-sm">
							<option value="">Tous</option>
							<?php foreach ($departements as $id => $nom): ?>
								<option value="<?php echo $id; ?>" <?php echo ($filter_dept == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-2 mb-2">
						<label class="small font-weight-bold">Fonction</label>
						<select name="poste_id" class="form-control form-control-sm">
							<option value="">Tous</option>
							<?php foreach ($postes as $id => $nom): ?>
								<option value="<?php echo $id; ?>" <?php echo ($filter_poste == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-2 mb-2">
						<label class="small font-weight-bold">Catégorie</label>
						<select name="categorie_id" class="form-control form-control-sm">
							<option value="">Tous</option>
							<?php foreach ($categories as $id => $nom): ?>
								<option value="<?php echo $id; ?>" <?php echo ($filter_categorie == $id) ? 'selected' : ''; ?>><?php echo h($nom); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-2 mb-2 d-flex align-items-end" style="gap:5px;">
						<button type="submit" class="btn btn-primary btn-sm" id="apply_filter">Appliquer</button>
						<a href="<?php echo $this->Html->url(['action' => 'statwithhour']); ?>" class="btn btn-secondary btn-sm">Reset</a>
					</div>
				</div>
			</form>
		</div>
	</div>

	<!-- Main Table -->
	<div class="table-responsive">
		<table id="exemple" class="table table-bordered table-striped text-center" style="font-size:11px">
			<thead class="thead-dark">
				<tr>
					<th>Service</th>
					<th>Fonction</th>
					<th>Matricule</th>
					<th>Nom</th>
					<th>Prénom</th>
					<?php
					$jours = ["Fri" => "Ve", "Sat" => "Sa", "Sun" => "Di", "Mon" => "Lu", "Tue" => "Ma", "Wed" => "Me", "Thu" => "Je"];
					for ($i = 0; $i <= $days; $i++) {
						$d         = date('Y-m-d', strtotime($date_debut . " +$i days"));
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
				$today = date('Y-m-d');

				$globalTotals      = array_fill(0, $days + 1, 0);
				$globalGrand       = 0;
				$globalExcessGrand = 0;

				$usersCount = count($usersView);
				$uIdx       = 0;

				$prevSociete  = null;
				$prevChantier = null;
				$prevSection  = null;

				foreach ($usersView as $u):
					$uid  = (int)$u['User']['id'];
					$dept = isset($departements[$u['User']['departement_id']])
						? trim($departements[$u['User']['departement_id']]) : '-';

					$totalMinutes = 0;
					$totalExcess  = 0;

					$curSociete  = !empty($u['Societe']['nom'])  ? trim($u['Societe']['nom'])  : '-';
					$curChantier = !empty($u['Chantier']['nom']) ? trim($u['Chantier']['nom']) : '-';
					$curSection  = !empty($u['Section']['name']) ? trim($u['Section']['name']) : '-';

					$groupChanged = ($curSociete !== $prevSociete || $curChantier !== $prevChantier || $curSection !== $prevSection);

					if ($groupChanged) {
						$prevSociete  = $curSociete;
						$prevChantier = $curChantier;
						$prevSection  = $curSection;
						echo "<tr style='background:#1a1a2e;color:#fff;font-weight:bold;font-size:11px;height:30px;'>";
						echo "<td style='position:relative;padding:0;border:none;'>";
						echo "<div style='position:absolute;left:10px;top:50%;transform:translateY(-50%);white-space:nowrap;color:#fff;font-weight:bold;font-size:11px;'>📁 " . h($curSociete) . " › " . h($curChantier) . " › " . h($curSection) . "</div>";
						echo "</td>";
						echo "<td style='border:none;'></td>";
						echo "<td style='border:none;'></td>";
						echo "<td style='border:none;'></td>";
						echo "<td style='border:none;'></td>";
						for ($j = 0; $j <= $days; $j++) echo "<td style='border:none;'></td>";
						echo "<td style='border:none;'></td><td style='border:none;'></td>";
						foreach ($TYPERH_FOR_REPORT as $ty) echo "<td style='border:none;'></td>";
						echo "</tr>";
					}
				?>

					<tr>
						<td><?php echo !empty($u['Departement']['name']) ? h($u['Departement']['name']) : '-'; ?></td>
						<td><?php echo !empty($u['Poste']['poste']) ? h($u['Poste']['poste']) : '-'; ?></td>
						<td><?php echo !empty($u['User']['mat_client']) ? h($u['User']['mat_client']) : '-'; ?></td>
						<td><?php echo $this->Html->link(
								!empty($u['User']['nom']) ? h($u['User']['nom']) : '-',
								['controller' => 'users', 'action' => 'view', $u['User']['id'], $date_debut, $date_fin]
							); ?></td>
						<td><?php echo !empty($u['User']['prenom']) ? h($u['User']['prenom']) : '-'; ?></td>


						<?php
						for ($i = 0; $i <= $days; $i++):
							$d    = date('Y-m-d', strtotime($date_debut . " +$i days"));
							$data = isset($u['Etat'][$d][0]) ? $u['Etat'][$d][0] : null;
							$isSun     = (date('D', strtotime($d)) === 'Sun');
							$sunBorder = $isSun ? 'border-left:2px solid #e74c3c;border-right:2px solid #e74c3c;' : '';

							$hasRealCalcul = ($data && is_array($data) && isset($data['heure_entree']) && $data['heure_entree'] !== null);
							$hasAnyDayRecord = isset($dayPointages[$uid][$d]) || isset($dayPlannings[$uid][$d]);

							if ($d > $today):
								echo "<td style='background:#bcbeb6;color:#fff;$sunBorder'>RP</td>";
							elseif ($hasRealCalcul):
								$manual  = isset($data['manual']) ? (int)$data['manual'] : 0;
								$bgStyle = $manual === 1
									? "background:$LEMON;color:#000;font-weight:bold;$sunBorder"
									: "background:$GREEN;color:#fff;$sunBorder";

								$heures_str = isset($data['heures_pratiques_str']) ? $data['heures_pratiques_str'] : '';
								$heures_raw = isset($data['heures_pratiques']) ? (float)$data['heures_pratiques'] : 0;

								$mins = 0;
								if (!empty($heures_str) && strpos($heures_str, ':') !== false) {
									list($hh, $mm) = explode(':', $heures_str);
									$mins = ((int)$hh * 60) + (int)$mm;
								} else {
									$mins = (int)round($heures_raw * 60);
								}

								$totalMinutes     += $mins;
								$globalTotals[$i] += $mins;
								$globalGrand      += $mins;

								$dayExcess          = isset($data['excess_hours']) ? (int)$data['excess_hours'] : 0;
								$totalExcess       += $dayExcess;
								$globalExcessGrand += $dayExcess;

								if ($mins > 0) {
									echo "<td style='$bgStyle'>" . h($heures_str) . "</td>";
								} elseif ($d === $today) {
									echo "<td style='background:#ffc107;color:#000;$sunBorder'>0</td>";
								} else {
									$etat      = isset($data['etat']) ? strtoupper($data['etat']) : 'ABS';
									$etatColor = isset($TYPE_COLORS[$etat]) ? $TYPE_COLORS[$etat] : '#ff0000';
									echo "<td style='background:$etatColor;color:#fff;$sunBorder'>$etat</td>";
								}
							else:
								if ($d < $today && $hasAnyDayRecord) {
									echo "<td style='background:#7f7f80;color:#fff;$sunBorder'>0</td>";
								} elseif ($d === $today && isset($todayPointages[$uid])) {
									echo "<td style='background:#ffc107;color:#000;$sunBorder'>0</td>";
								} else {
									echo "<td style='background:#ff0000;color:#fff;$sunBorder'>ABS</td>";
								}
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
							? trim($departements[$nu['User']['departement_id']]) : '-';
					}
					$endOfDept = ($nextDept !== $dept);
					if ($endOfDept):
					?>
						<tr style="background:#65b8ff;color:#fff;font-weight:bold;font-size:11px">
							<td style="font-size:11px"><?php echo h($dept); ?> — TOTAL</td>
							<td>--</td>
							<td>--</td>
							<td>--</td>
							<td>--</td>
							<?php for ($i = 0; $i <= $days; $i++) echo "<td>--</td>"; ?>
							<td>--</td>
							<td>--</td>
							<?php foreach ($TYPERH_FOR_REPORT as $ty): ?><td>--</td><?php endforeach; ?>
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
					<?php foreach ($TYPERH_FOR_REPORT as $ty): ?><td>--</td><?php endforeach; ?>
				</tr>

			</tbody>
		</table>
	</div>



</div>

<script>
	$(document).ready(function() {

		// ✅ Update daterange before submit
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

		function normalizeColor(c) {
			c = (c || '').trim();
			if (!c || c === 'transparent' || c === 'inherit' || c === 'initial') return null;
			if (c.charAt(0) === '#') {
				var h = c.slice(1);
				if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
				if (h.length === 8) h = h.slice(-6);
				return h.toUpperCase();
			}
			var m = c.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/i);
			if (m) {
				var alpha = c.match(/rgba?\([^)]*,\s*([\d.]+)\s*\)/i);
				if (alpha && parseFloat(alpha[1]) === 0) return null;
				return [m[1], m[2], m[3]].map(function(x) {
					return ('0' + parseInt(x, 10).toString(16)).slice(-2);
				}).join('').toUpperCase();
			}
			return null;
		}

		function isUselessBg(hex) {
			if (!hex) return true;
			// skip default / stripe whites
			return ['FFFFFF', 'F8F9FA', 'F2F2F2', 'FAFAFA', 'EEEEEE', 'F5F5F5', '00000000'].indexOf(hex) !== -1;
		}

		function getCellStyle(el) {
			var s = el.getAttribute('style') || '';
			var bg = null;
			var fg = null;
			var bold = /font-weight\s*:\s*bold/i.test(s) || /bold/i.test(s);

			var bgM = s.match(/background(?:-color)?\s*:\s*([^;]+)/i);
			var fgM = s.match(/(?:^|;)\s*color\s*:\s*([^;]+)/i);
			if (bgM) bg = normalizeColor(bgM[1]);
			if (fgM) fg = normalizeColor(fgM[1]);

			// Group header rows: color is on <tr>, not <td>
			if (isUselessBg(bg)) {
				var tr = el.parentElement;
				if (tr && tr.tagName === 'TR') {
					var ts = tr.getAttribute('style') || '';
					var tbg = ts.match(/background(?:-color)?\s*:\s*([^;]+)/i);
					var tfg = ts.match(/(?:^|;)\s*color\s*:\s*([^;]+)/i);
					if (tbg) {
						var nb = normalizeColor(tbg[1]);
						if (!isUselessBg(nb)) bg = nb;
					}
					if (!fg && tfg) fg = normalizeColor(tfg[1]);
					if (/bold/i.test(ts)) bold = true;
				}
			}

			// Fallback: computed style (handles rgb())
			if (isUselessBg(bg) || !fg) {
				var cs = window.getComputedStyle(el);
				if (isUselessBg(bg)) {
					var cbg = normalizeColor(cs.backgroundColor);
					if (!isUselessBg(cbg)) bg = cbg;
				}
				if (!fg) {
					var cfg = normalizeColor(cs.color);
					if (cfg && cfg !== '212529' && cfg !== '000000') fg = cfg;
				}
				if (parseInt(cs.fontWeight, 10) >= 600) bold = true;
			}

			if (isUselessBg(bg)) bg = null;
			return { bg: bg, fg: fg, bold: bold };
		}

		function applyExcelStyle(cell, st) {
			cell.alignment = { vertical: 'middle', horizontal: 'center', wrapText: true };
			cell.border = {
				top: { style: 'thin', color: { argb: 'FFB0B0B0' } },
				left: { style: 'thin', color: { argb: 'FFB0B0B0' } },
				bottom: { style: 'thin', color: { argb: 'FFB0B0B0' } },
				right: { style: 'thin', color: { argb: 'FFB0B0B0' } }
			};
			if (st.bg) {
				cell.fill = {
					type: 'pattern',
					pattern: 'solid',
					fgColor: { argb: 'FF' + st.bg }
				};
			}
			var font = { name: 'Calibri', size: 10 };
			if (st.fg) font.color = { argb: 'FF' + st.fg };
			if (st.bold) font.bold = true;
			cell.font = font;
		}

		// ✅ Export Excel with same colors as the rapport
		$('#btn_export_excel').on('click', async function() {
			if (typeof ExcelJS === 'undefined') {
				alert('ExcelJS non chargé. Rechargez la page.');
				return;
			}

			var $btn = $(this);
			$btn.prop('disabled', true).text('⏳ Export...');

			try {
				var workbook = new ExcelJS.Workbook();
				var worksheet = workbook.addWorksheet('Rapport');
				var $table = $('#exemple');

				// Header
				var headerData = [];
				var headerStyles = [];
				$table.find('thead tr').first().find('th').each(function() {
					headerData.push($(this).text().replace(/\s+/g, ' ').trim());
					headerStyles.push(getCellStyle(this));
				});
				var headerRow = worksheet.addRow(headerData);
				headerRow.eachCell(function(cell, col) {
					var st = headerStyles[col - 1] || {};
					if (!st.bg) st.bg = '343A40';
					if (!st.fg) st.fg = 'FFFFFF';
					st.bold = true;
					applyExcelStyle(cell, st);
				});
				headerRow.height = 28;

				// Body
				$table.find('tbody tr').each(function() {
					var rowData = [];
					var styles = [];
					$(this).children('td').each(function() {
						rowData.push($(this).text().replace(/\s+/g, ' ').trim());
						styles.push(getCellStyle(this));
					});
					if (!rowData.length) return;

					var excelRow = worksheet.addRow(rowData);
					excelRow.eachCell(function(cell, col) {
						applyExcelStyle(cell, styles[col - 1] || {});
					});
				});

				// Column widths
				worksheet.columns.forEach(function(col, i) {
					col.width = (i < 5) ? 16 : 8;
				});
				if (worksheet.getColumn(1)) worksheet.getColumn(1).width = 22;
				if (worksheet.getColumn(4)) worksheet.getColumn(4).width = 14;

				var title = <?php echo json_encode($title); ?>;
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
			} catch (err) {
				console.error(err);
				alert('Erreur export Excel: ' + (err.message || err));
			} finally {
				$btn.prop('disabled', false).text('📊 Export Excel (Coloré)');
			}
		});

	});
</script>