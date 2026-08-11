<?php $export_fragment = !empty($export_fragment); ?>
<?php
if (!isset($totalUsers)) $totalUsers = isset($usersView) ? count($usersView) : 0;
if (!isset($page)) $page = 1;
if (!isset($totalPages)) $totalPages = 1;
if (!isset($per_page)) $per_page = 50;
$isPaged = ($per_page !== 'all');
?>
<?php if (!$export_fragment): ?>
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/exceljs@4.3.0/dist/exceljs.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>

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
<?php endif; ?>

<?php if (!$export_fragment): ?>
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
			<button type="button" id="btn_export_pdf" class="btn btn-danger btn-sm">
				📄 Export PDF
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
					<div class="col-md-2 mb-2">
						<label class="small font-weight-bold">Par page</label>
						<select name="per_page" id="filter_per_page" class="form-control form-control-sm">
							<?php
							if (!isset($per_page)) $per_page = 50;
							if (!isset($perPageOptions)) $perPageOptions = [50, 100, 200, 500, 'all'];
							foreach ($perPageOptions as $opt):
								$label = ($opt === 'all') ? 'Tous' : $opt;
							?>
								<option value="<?php echo h($opt); ?>" <?php echo ((string)$per_page === (string)$opt) ? 'selected' : ''; ?>><?php echo h($label); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<input type="hidden" name="page" id="filter_page" value="<?php echo isset($page) ? (int)$page : 1; ?>">
					<div class="col-md-2 mb-2 d-flex align-items-end" style="gap:5px;">
						<button type="submit" class="btn btn-primary btn-sm" id="apply_filter">Appliquer</button>
						<a href="<?php echo $this->Html->url(['action' => 'statwithhour']); ?>" class="btn btn-secondary btn-sm">Reset</a>
					</div>
				</div>
			</form>
		</div>
	</div>

	<?php
	// pagination vars already set at top of view
	?>
	<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap" style="gap:8px;">
		<small class="text-muted">
			<?php
			$from = $isPaged ? (($page - 1) * (int)$per_page + 1) : 1;
			$to = $isPaged ? min($page * (int)$per_page, $totalUsers) : $totalUsers;
			if ($totalUsers === 0) {
				echo '0 employé';
			} else {
				echo 'Employés ' . (int)$from . '–' . (int)$to . ' / ' . (int)$totalUsers;
			}
			?>
		</small>
		<?php if ($isPaged && $totalPages > 1): ?>
			<nav>
				<ul class="pagination pagination-sm mb-0">
					<li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
						<a class="page-link js-goto-page" href="#" data-page="<?php echo max(1, $page - 1); ?>">‹</a>
					</li>
					<?php
					if (empty($paginationItems)) {
						$paginationItems = range(1, (int)$totalPages);
					}
					foreach ($paginationItems as $p):
						if ($p === '...'):
					?>
						<li class="page-item disabled"><span class="page-link">…</span></li>
					<?php else: ?>
						<li class="page-item <?php echo ((int)$p === (int)$page) ? 'active' : ''; ?>">
							<a class="page-link js-goto-page" href="#" data-page="<?php echo (int)$p; ?>"><?php echo (int)$p; ?></a>
						</li>
					<?php
						endif;
					endforeach;
					?>
					<li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
						<a class="page-link js-goto-page" href="#" data-page="<?php echo min($totalPages, $page + 1); ?>">›</a>
					</li>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
	<?php endif; /* !$export_fragment chrome */ ?>

	<?php if (!$export_fragment): ?>
	<!-- Main Table -->
	<div class="table-responsive">
	<?php endif; ?>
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
						$thStyle   = (date('D', strtotime($d)) === 'Sun') ? "background:rgb(153,180,5);color:#fff;" : "";
						echo "<th style='$thStyle'>" . date('d', strtotime($d)) . "<br>" . $jourLabel . "</th>";
					}
					?>
					<th>Total Normal</th>
					<th>Heures sup</th>
					<th>Total global</th>
					<?php foreach ($TYPERH_FOR_REPORT as $ty): ?>
						<th><?php echo h($ty['name']); ?></th>
					<?php endforeach; ?>
				</tr>
			</thead>

			<tbody>
				<?php
				if (!isset($heuresSupByUser) || !is_array($heuresSupByUser)) {
					$heuresSupByUser = [];
				}
				$GREEN = '#01b44fbd';
				$LEMON = '#fff7cc';
				$GREY  = '#7f7f80';
				$ABS   = '#bf0c0c96';
				$today = date('Y-m-d');

				$globalTotals      = array_fill(0, $days + 1, 0);
				$globalGrand       = 0;
				$globalHeuresSup   = 0;
				$globalTotalGlobal = 0;

				$prevSociete  = null;
				$prevChantier = null;
				$prevSection  = null;

				foreach ($usersView as $u):
					$uid  = (int)$u['User']['id'];

					$totalMinutes = 0;
					$userHeuresSupMins = 0;
					if (!empty($heuresSupByUser[$uid])) {
						$userHeuresSupMins = (int)round(((float)$heuresSupByUser[$uid]) * 60);
					}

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
						echo "<td style='border:none;'></td><td style='border:none;'></td><td style='border:none;'></td>";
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
							$sunBorder = $isSun ? 'border-left:2px solid rgb(153,180,5);border-right:2px solid rgb(153,180,5);' : '';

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

								if ($mins > 0) {
									echo "<td style='$bgStyle'>" . h($heures_str) . "</td>";
								} elseif ($d === $today) {
									echo "<td style='background:#ffc107;color:#000;$sunBorder'>0</td>";
								} else {
									$etat = isset($data['etat']) ? strtoupper(trim((string)$data['etat'])) : 'ABS';
									// Shift types J/N must never appear as cell status — show 0
									if ($etat === 'J' || $etat === 'N' || $etat === 'NJ' || $etat === '') {
										echo "<td style='background:#7f7f80;color:#fff;$sunBorder'>0</td>";
									} else {
										$etatColor = isset($TYPE_COLORS[$etat]) ? $TYPE_COLORS[$etat] : $ABS;
										echo "<td style='background:$etatColor;color:#fff;$sunBorder'>" . h($etat) . "</td>";
									}
								}
							else:
								if ($d < $today && $hasAnyDayRecord) {
									echo "<td style='background:#7f7f80;color:#fff;$sunBorder'>0</td>";
								} elseif ($d === $today && isset($todayPointages[$uid])) {
									echo "<td style='background:#ffc107;color:#000;$sunBorder'>0</td>";
								} else {
									echo "<td style='background:$ABS;color:#fff;$sunBorder'>ABS</td>";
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
							$shh = floor($userHeuresSupMins / 60);
							$smm = $userHeuresSupMins % 60;
							echo str_pad($shh, 2, '0', STR_PAD_LEFT) . ':' . str_pad($smm, 2, '0', STR_PAD_LEFT);
							$globalHeuresSup += $userHeuresSupMins;
							?></td>

						<td><?php
							$totalGlobalMins = $totalMinutes + $userHeuresSupMins;
							$ghh = floor($totalGlobalMins / 60);
							$gmm = $totalGlobalMins % 60;
							echo str_pad($ghh, 2, '0', STR_PAD_LEFT) . ':' . str_pad($gmm, 2, '0', STR_PAD_LEFT);
							$globalTotalGlobal += $totalGlobalMins;
							?></td>

						<?php foreach ($TYPERH_FOR_REPORT as $ty): ?>
							<td>0</td>
						<?php endforeach; ?>
					</tr>

				<?php endforeach; ?>

				<!-- GLOBAL TOTAL (page totals when paginated) -->
				<tr style="background:#2c3e50;color:#fff;font-weight:bold;font-size:11px">
					<td><?php echo !empty($isPaged) ? 'TOTAL PAGE' : 'GLOBAL TOTAL'; ?></td>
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
						$gsh = floor($globalHeuresSup / 60);
						$gsm = $globalHeuresSup % 60;
						echo str_pad($gsh, 2, '0', STR_PAD_LEFT) . ':' . str_pad($gsm, 2, '0', STR_PAD_LEFT);
						?></td>
					<td><?php
						$ggh = floor($globalTotalGlobal / 60);
						$ggm = $globalTotalGlobal % 60;
						echo str_pad($ggh, 2, '0', STR_PAD_LEFT) . ':' . str_pad($ggm, 2, '0', STR_PAD_LEFT);
						?></td>
					<?php foreach ($TYPERH_FOR_REPORT as $ty): ?><td>--</td><?php endforeach; ?>
				</tr>

			</tbody>
		</table>
	<?php if (!$export_fragment): ?>
	</div>



</div>

<script>
	$(document).ready(function() {

		var exportUrl = <?php echo json_encode($this->Html->url(['action' => 'statwithhour'])); ?>;
		var logoUrl = <?php echo json_encode($this->Html->url('/img/SGTM-logo.png')); ?>;

		function loadLogoBytes() {
			return fetch(logoUrl).then(function(r) {
				if (!r.ok) throw new Error('Logo introuvable');
				return r.arrayBuffer();
			});
		}

		function arrayBufferToBase64(buffer) {
			var bytes = new Uint8Array(buffer);
			var binary = '';
			var chunk = 0x8000;
			for (var i = 0; i < bytes.length; i += chunk) {
				binary += String.fromCharCode.apply(null, bytes.subarray(i, i + chunk));
			}
			return btoa(binary);
		}

		function submitFilters(opts) {
			opts = opts || {};
			var debut = $('#filter_date_debut').val();
			var fin = $('#filter_date_fin').val();
			if (!debut || !fin) {
				alert('Veuillez sélectionner les deux dates.');
				return false;
			}
			$('#daterange_hidden').val(debut + ' / ' + fin);
			if (opts.page != null) $('#filter_page').val(opts.page);
			if (opts.per_page != null) $('#filter_per_page').val(opts.per_page);
			$('#filterPanel form').submit();
			return true;
		}

		function buildExportFormData() {
			var debut = $('#filter_date_debut').val();
			var fin = $('#filter_date_fin').val();
			$('#daterange_hidden').val(debut + ' / ' + fin);
			var data = $('#filterPanel form').serializeArray();
			// force full dataset for export, keep current screen pagination unchanged
			data = data.filter(function(item) {
				return item.name !== 'per_page' && item.name !== 'page' && item.name !== 'auto_export' && item.name !== 'export_fragment';
			});
			data.push({ name: 'per_page', value: 'all' });
			data.push({ name: 'page', value: '1' });
			data.push({ name: 'export_fragment', value: '1' });
			return data;
		}

		function loadFullTable() {
			return $.ajax({
				url: exportUrl,
				type: 'POST',
				data: buildExportFormData()
			}).then(function(html) {
				var $wrap = $('<div>').html(html);
				var $table = $wrap.find('#exemple');
				if (!$table.length) {
					throw new Error('Table export introuvable');
				}
				return $table;
			});
		}

		// ✅ Update daterange before submit
		$('#apply_filter').on('click', function(e) {
			e.preventDefault();
			submitFilters({ page: 1 });
		});

		$('#filter_per_page').on('change', function() {
			submitFilters({ page: 1, per_page: $(this).val() });
		});

		$(document).on('click', '.js-goto-page', function(e) {
			e.preventDefault();
			if ($(this).parent().hasClass('disabled') || $(this).parent().hasClass('active')) return;
			submitFilters({ page: $(this).data('page') });
		});

		function normalizeColor(c) {
			c = (c || '').trim();
			if (!c || c === 'transparent' || c === 'inherit' || c === 'initial') return null;
			if (c.charAt(0) === '#') {
				var h = c.slice(1);
				if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
				if (h.length === 8) h = h.slice(0, 6); // RRGGBBAA → RRGGBB
				if (!/^[0-9A-Fa-f]{6}$/.test(h)) return null;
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

		/** Strip chars that break Excel sharedStrings.xml */
		function excelSafeText(v) {
			return String(v == null ? '' : v)
				.replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F]/g, '')
				.replace(/\uFEFF/g, '')
				.replace(/📁/g, '')
				.replace(/\u203A/g, '>') // ›
				.replace(/\s+/g, ' ')
				.trim();
		}

		function cellExportText(el) {
			// Prefer visible text; for day headers keep "21 Ma" instead of "21Ma"
			var html = el.innerHTML || '';
			if (/<br\s*\/?>/i.test(html)) {
				return excelSafeText(
					$('<div>').html(html.replace(/<br\s*\/?>/gi, ' ')).text()
				);
			}
			return excelSafeText($(el).text());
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

			// Only use computed style for attached DOM (not AJAX fragment)
			if (el.isConnected && (isUselessBg(bg) || !fg)) {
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
			st = st || {};
			cell.alignment = { vertical: 'middle', horizontal: 'center', wrapText: true };
			cell.border = {
				top: { style: 'thin', color: { argb: 'FFB0B0B0' } },
				left: { style: 'thin', color: { argb: 'FFB0B0B0' } },
				bottom: { style: 'thin', color: { argb: 'FFB0B0B0' } },
				right: { style: 'thin', color: { argb: 'FFB0B0B0' } }
			};
			if (st.bg && /^[0-9A-F]{6}$/.test(st.bg)) {
				cell.fill = {
					type: 'pattern',
					pattern: 'solid',
					fgColor: { argb: 'FF' + st.bg }
				};
			}
			var font = { name: 'Calibri', size: 10 };
			if (st.fg && /^[0-9A-F]{6}$/.test(st.fg)) {
				font.color = { argb: 'FF' + st.fg };
			}
			if (st.bold) font.bold = true;
			cell.font = font;
		}

		// ✅ Export Excel with same colors as the rapport (full data via AJAX — no page reload)
		$('#btn_export_excel').on('click', async function() {
			if (typeof ExcelJS === 'undefined') {
				alert('ExcelJS non chargé. Rechargez la page.');
				return;
			}

			var $btn = $(this);
			$btn.prop('disabled', true).text('⏳ Export...');

			try {
				var $table = await loadFullTable();
				// Attach briefly so layout/text reads are stable, then detach
				var $host = $('<div style="position:absolute;left:-99999px;top:0;width:1px;height:1px;overflow:hidden;"></div>').appendTo('body');
				$host.append($table);

				var workbook = new ExcelJS.Workbook();
				var worksheet = workbook.addWorksheet('Rapport');
				var title = <?php echo json_encode($title); ?>;

				// Logo + title row
				worksheet.addRow([]);
				worksheet.getRow(1).height = 45;
				try {
					var logoBuf = await loadLogoBytes();
					var logoId = workbook.addImage({
						base64: arrayBufferToBase64(logoBuf),
						extension: 'png'
					});
					worksheet.addImage(logoId, {
						tl: { col: 0, row: 0 },
						ext: { width: 120, height: 50 }
					});
				} catch (logoErr) {
					console.warn('Logo Excel:', logoErr);
				}
				worksheet.mergeCells(1, 3, 1, 8);
				var titleCell = worksheet.getCell(1, 3);
				titleCell.value = title;
				titleCell.font = { name: 'Calibri', size: 14, bold: true };
				titleCell.alignment = { vertical: 'middle', horizontal: 'left' };
				worksheet.addRow([]);

				// Header
				var headerData = [];
				var headerStyles = [];
				$table.find('thead tr').first().find('th').each(function() {
					headerData.push(cellExportText(this));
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
						rowData.push(cellExportText(this));
						styles.push(getCellStyle(this));
					});
					if (!rowData.length) return;

					var excelRow = worksheet.addRow(rowData);
					excelRow.eachCell(function(cell, col) {
						// Force plain string (avoids sharedStrings property corruption)
						cell.value = String(rowData[col - 1] == null ? '' : rowData[col - 1]);
						applyExcelStyle(cell, styles[col - 1] || {});
					});
				});

				$host.remove();

				// Column widths
				worksheet.columns.forEach(function(col, i) {
					col.width = (i < 5) ? 16 : 8;
				});
				if (worksheet.getColumn(1)) worksheet.getColumn(1).width = 22;
				if (worksheet.getColumn(4)) worksheet.getColumn(4).width = 14;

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

		// ✅ Export PDF landscape with colors (full data via AJAX — no page reload)
		$('#btn_export_pdf').on('click', function() {
			if (typeof window.jspdf === 'undefined' || typeof window.jspdf.jsPDF === 'undefined') {
				alert('Librairie PDF non chargée. Rechargez la page.');
				return;
			}

			var $btn = $(this);
			$btn.prop('disabled', true).text('⏳ PDF...');

			Promise.all([loadFullTable(), loadLogoBytes().catch(function() { return null; })]).then(function(results) {
				var $table = results[0];
				var logoBuf = results[1];
				try {
					var table = $table.get(0);
					if (!table) {
						alert('Table introuvable.');
						return;
					}

					function hexToRgb(hex) {
						if (!hex) return null;
						hex = String(hex).replace('#', '');
						if (hex.length === 8) hex = hex.slice(0, 6);
						if (hex.length !== 6) return null;
						return [
							parseInt(hex.slice(0, 2), 16),
							parseInt(hex.slice(2, 4), 16),
							parseInt(hex.slice(4, 6), 16)
						];
					}

					// Fast: only inline styles (avoid getComputedStyle on thousands of cells)
					function getStyleFast(el) {
						var s = el.getAttribute('style') || '';
						var bg = null, fg = null;
						var bold = /font-weight\s*:\s*bold/i.test(s);
						var bgM = s.match(/background(?:-color)?\s*:\s*([^;]+)/i);
						var fgM = s.match(/(?:^|;)\s*color\s*:\s*([^;]+)/i);
						if (bgM) bg = normalizeColor(bgM[1]);
						if (fgM) fg = normalizeColor(fgM[1]);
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
						if (isUselessBg(bg)) bg = null;
						return { bg: bg, fg: fg, bold: bold };
					}

					var head = [];
					var headStyles = [];
					$table.find('thead tr').first().find('th').each(function() {
						head.push(cellExportText(this));
						var st = getStyleFast(this);
						if (!st.bg) st.bg = '343A40';
						if (!st.fg) st.fg = 'FFFFFF';
						st.bold = true;
						headStyles.push(st);
					});

					var body = [];
					var bodyStyles = [];
					$table.find('tbody tr').each(function() {
						var row = [];
						var styles = [];
						$(this).children('td').each(function() {
							row.push(cellExportText(this));
							styles.push(getStyleFast(this));
						});
						if (row.length) {
							body.push(row);
							bodyStyles.push(styles);
						}
					});

					if (!head.length || !body.length) {
						alert('Aucune donnée à exporter.');
						return;
					}

					var title = <?php echo json_encode($title); ?>;
					var jsPDF = window.jspdf.jsPDF;
					var pdf = new jsPDF({
						orientation: 'landscape',
						unit: 'mm',
						format: 'a3'
					});

					var tableStartY = 14;
					if (logoBuf) {
						pdf.addImage('data:image/png;base64,' + arrayBufferToBase64(logoBuf), 'PNG', 8, 4, 28, 12);
						pdf.setFontSize(11);
						pdf.text(title, 40, 12);
						tableStartY = 20;
					} else {
						pdf.setFontSize(11);
						pdf.text(title, 8, 10);
					}

					pdf.autoTable({
						head: [head],
						body: body,
						startY: tableStartY,
						theme: 'grid',
						styles: {
							fontSize: 5,
							cellPadding: 0.4,
							halign: 'center',
							valign: 'middle',
							lineColor: [180, 180, 180],
							lineWidth: 0.1,
							overflow: 'linebreak',
							minCellHeight: 3.2
						},
						headStyles: {
							fontSize: 5,
							fillColor: [52, 58, 64],
							textColor: [255, 255, 255],
							fontStyle: 'bold'
						},
						margin: { top: tableStartY, left: 5, right: 5, bottom: 8 },
						tableWidth: 'auto',
						didParseCell: function(data) {
							if (data.section === 'head') {
								var hs = headStyles[data.column.index];
								if (hs) {
									var rgb = hexToRgb(hs.bg);
									if (rgb) data.cell.styles.fillColor = rgb;
									var frgb = hexToRgb(hs.fg);
									if (frgb) data.cell.styles.textColor = frgb;
									if (hs.bold) data.cell.styles.fontStyle = 'bold';
								}
								return;
							}
							if (data.section === 'body') {
								var rs = bodyStyles[data.row.index];
								if (!rs) return;
								var st = rs[data.column.index];
								if (!st) return;
								var brgb = hexToRgb(st.bg);
								if (brgb) {
									data.cell.styles.fillColor = brgb;
									data.cell.styles.textColor = hexToRgb(st.fg) || [255, 255, 255];
								} else if (st.fg) {
									var t = hexToRgb(st.fg);
									if (t) data.cell.styles.textColor = t;
								}
								if (st.bold) data.cell.styles.fontStyle = 'bold';
							}
						}
					});

					pdf.save(title + '.pdf');
				} catch (err) {
					console.error(err);
					alert('Erreur export PDF: ' + (err.message || err));
				} finally {
					$btn.prop('disabled', false).text('📄 Export PDF');
				}
			}).catch(function(err) {
				console.error(err);
				alert('Erreur export PDF: ' + (err.message || err));
				$btn.prop('disabled', false).text('📄 Export PDF');
			});
		});

	});
</script>
<?php endif; /* !$export_fragment scripts */ ?>