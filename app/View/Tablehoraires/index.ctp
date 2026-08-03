<?php echo $this->Html->css('dataTables.bootstrap');
        echo $this->Html->css('btn-style');
		?>	
<div class="card">
      <div class="card-header table-responsive">
           <h3 class="box-title" style="    display: inline-block;">La liste des planifications</h3>
		 	<?php echo $this->Html->link(__(''), array('action' => 'add'),array( 'class'=>'fa fa-plus btn-sc btn btn-outline-success','style'=>'float: right;'));?>

      </div>
	<div class="card-body">
         <table id="example1" class="table table-bordered table-striped">
		 <thead class="thead-dark">
			<tr>
							<th>Nom</th>
							<th>Lundi</th>
							<th>Mardi</th>
							<th>Mercredi</th>
							<th>Jeudi</th>
							<th>Vendredi</th>
							<th>Samedi</th>
							<th>Dimenche</th>
							<th class="actions">#</th>
			</tr>
	</thead>
	<?php foreach ($tablehoraires as $tablehoraire): ?>
	<tr>
		<td><?php echo h($tablehoraire['Tablehoraire']['name']); ?>&nbsp;</td>
		<td><?php echo $refplannings[$tablehoraire['Tablehoraire']['1']]; ?></td>
		<td><?php echo $refplannings[$tablehoraire['Tablehoraire']['2']]; ?></td>
		<td><?php echo $refplannings[$tablehoraire['Tablehoraire']['3']]; ?></td>
		<td><?php echo $refplannings[$tablehoraire['Tablehoraire']['4']]; ?></td>
		<td><?php echo $refplannings[$tablehoraire['Tablehoraire']['5']]; ?></td>
		<td><?php echo $refplannings[$tablehoraire['Tablehoraire']['6']]; ?></td>
		<td><?php echo $refplannings[$tablehoraire['Tablehoraire']['7']]; ?></td>
		<td class="actions">
			<?php echo $this->Form->postLink(__(''), array('action' => 'delete', $tablehoraire['Tablehoraire']['id']),array('class'=>'fa fa-trash btn-dn btn btn-outline-danger'), __('Etes-vous sur de vouloir supprimer ?'));?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
	</div>
	</div>
	<?php echo $this->Html->script('jquery-2.2.3.min');
        echo $this->Html->script('bootstrap.min');
        echo $this->Html->script('app.min');
        echo $this->Html->script('jquery.dataTables.min');
        echo $this->Html->script('jquery.slimscroll.min');
        echo $this->Html->script('fastclick');
        echo $this->Html->script('demo');
        ?>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.11.2/moment.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
<script src="//cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
<script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
<script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
<script src="//cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
<script src="//cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<script>
  $(function () {
    $('#example1').DataTable({
            "paging": false,
            "lengthChange": false,
            "searching": true,
            "ordering": false,
            "info": false,
            "autoWidth": true,
            "bSort": false,
            "iDisplayLength": 250,
            "aaSorting": [],
			dom: 'Bfrtip',
			buttons: [
				 'excel'
			]
        });
  });
</script>