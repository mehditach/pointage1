<?php
echo $this->Html->css('date-picker');
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.js"></script>

<style>
  .badge-IN   { background:#ffc107; }   /* أصفر: manque IN */
  .badge-OUT  { background:#17a2b8; }   /* أزرق: manque OUT */
  .badge-BOTH { background:#dc3545; }   /* أحمر: IN & OUT */
</style>

<div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
  <div class="page_title_left">
    <h3 class="f_s_25 f_w_700 dark_text"><?= h($title); ?></h3>
  </div>
  <div class="page_title_right">
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#popup_add">Filtrer par dates</button>
  </div>
</div>

<!-- Modal filtre dates -->
<div class="modal fade" id="popup_add" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title">Filtrer</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form action="<?= $this->Html->url(array('action'=>'nopointage')); ?>" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label for="daterange">Select Date Range:</label>
            <input type="text" id="daterange" class="form-control" name="daterange"
                   value="<?= h($date_debut . ' / ' . $date_fin); ?>" />
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Fermer</button>
          <button type="submit" class="btn btn-success">Filter</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="table-responsive mt-3">
  <table class="table table-bordered table-striped text-center" id="tb-missing">
    <thead class="thead-dark">
      <tr>
        <th>MAT</th>
        <th>Nom</th>
        <th>Zone</th>
        <th>Fonction</th>
        <th>Cat</th>
        <th>CIN</th>
        <th>Manque</th>
        <th>VOIR</th>
      </tr>
    </thead>
    <tbody>
<?php
  // --- Tri personnalisé: Zone -> Fonction -> Cat (نفس المنهجية المستعملة عندك)
  $deptOrderMap = array_change_key_case(array_flip([
      'TMPA1','TMPA2','TMPA3','TMSA1','TMSA2','TMSA3'
  ]), CASE_UPPER);

  $funcOrderMap = array_change_key_case(array_flip([
      'SUPERVISEUR','SUPERVISEUR ADJOINT','OPERATEUR'
  ]), CASE_UPPER);

  $sortArray = [];
  foreach ($users as $idx => $row) {
      $cat      = isset($row['User']['categorie']) ? (int)$row['User']['categorie'] : 0;
      $fonction = isset($row['User']['Emploi_occupe']) ? trim($row['User']['Emploi_occupe']) : '';
      $zone     = (isset($row['User']['departement_id']) && isset($departements[$row['User']['departement_id']]))
                    ? trim($departements[$row['User']['departement_id']]) : '';

      $deptRank = $deptOrderMap[strtoupper($zone)]     ?? 99;
      $funcRank = $funcOrderMap[strtoupper($fonction)] ?? 99;
      $catRank  = in_array($cat, [0,1,2,3,4], true) ? $cat : 99;

      $sortArray[$idx] = sprintf('%02d|%02d|%02d|%06d', $deptRank, $funcRank, $catRank, $row['User']['id']);
  }
  asort($sortArray);
  $ordered = [];
  foreach ($sortArray as $idx => $v) $ordered[] = $users[$idx];

  if (empty($ordered)) {
      echo '<tr><td colspan="8"><em>Aucun employé à signaler dans cette période.</em></td></tr>';
  } else {
      foreach ($ordered as $u):
          $zoneName = isset($departements[$u['User']['departement_id']]) ? $departements[$u['User']['departement_id']] : '';
          $badge = isset($u['manque']) ? strtoupper($u['manque']) : '';
          $label = '--'; $cls = '';
          if     ($badge === 'IN')   { $label = 'IN';          $cls='badge-IN'; }
          elseif ($badge === 'OUT')  { $label = 'OUT';         $cls='badge-OUT'; }
          elseif ($badge === 'BOTH') { $label = 'IN & OUT';    $cls='badge-BOTH'; }
?>
      <tr>
        <td><?= h($u['User']['mat']); ?></td>
        <td><?= h($u['User']['name']); ?></td>
        <td><?= h($zoneName); ?></td>
        <td><?= h($u['User']['Emploi_occupe']); ?></td>
        <td><?= h($u['User']['categorie']); ?></td>
        <td><?= h($u['User']['CIN']); ?></td>
        <td><?php if ($cls) { echo '<span class="badge '.$cls.'">'.$label.'</span>'; } else { echo '--'; } ?></td>
        <td>
          <?= $this->Html->link(
                'VOIR',
                ['controller'=>'users','action'=>'view',$u['User']['id'],$date_debut,$date_fin],
                ['class'=>'btn btn-sm btn-primary']
          ); ?>
        </td>
      </tr>
<?php
      endforeach;
  }
?>
    </tbody>
  </table>
</div>

<script>
$(function(){
  // Date range picker en français (même config المستعملة عندك)
  $('#daterange').daterangepicker({
      opens: 'left',
      autoApply: false,
      showDropdowns: true,
      locale: {
        format: 'YYYY-MM-DD',
        separator: ' / ',
        applyLabel: 'Appliquer',
        cancelLabel: 'Annuler',
        fromLabel: 'De', toLabel: 'À',
        customRangeLabel: 'Plage personnalisée',
        weekLabel: 'S',
        daysOfWeek: ['Di','Lu','Ma','Me','Je','Ve','Sa'],
        monthNames: ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'],
        firstDay: 1
      }
  }, function(start, end){
      $('#daterange').val(start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
  });
});
</script>
