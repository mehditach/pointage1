<?php echo $this->Html->css('style'); ?>
<div class="white_card card_height_100 mb_30">
      <div class="white_card_header">
           <h3 class="box-title"><?php echo __('Notification par e-mail'); ?></h3>
		 
		 			<?php echo $this->Html->link(__(' Ajouter'), array('action' => 'add',),array( 'class'=>'color_button color_button2 ','style'=>'float: right;
    margin-top: -2rem;'));?>

      </div>
	<div class="white_card_body">
         <table id="example1" class="table table-bordered table-striped">
		 <thead>
			<tr>
							
							<th>Nom</th>
							<th>Adresse e-mail</th>
							<th>Type de message</th>
							<th>Type de répétition</th>
							<th>Employés</th>
							<th>Département</th>
							<th class="actions">#</th>
			</tr>
	</thead>
	<?php foreach ($mails as $mail): ?>
	<tr>
		
		<td><?php echo h($mail['Mail']['name']); ?>&nbsp;</td>
		<td><?php echo h($mail['Mail']['mails']); ?>&nbsp;</td>
		<td><?php echo $function[$mail['Mail']['function']].' ('.$mail['Mail']['variables'].")"; ?>&nbsp;</td>
		<td><?php echo $jours[$mail['Mail']['jour']].' à '.$mail['Mail']['heure']; ?>&nbsp;</td>
		<td><?php $user = explode(',',  $mail['Mail']['users']);
		
		foreach($user as &$value) 
		{
			$value = $users[$value];
		}
		$result = implode(',', $user);
		echo $result;
		; ?>&nbsp;</td>
		<td><?php 
		$departs = explode(',',$mail['Mail']['departements']);
		
		foreach($departs as &$value) 
		{
			$value = $departements[$value];
		}
		$result = implode(',', $departs);
		echo $result;  ?>&nbsp;</td>
		
		<td class="table-data-feature">
			<a href="/refplannings/edit/18" class="item item-edit fas fa-pencil-alt" data-toggle="tooltip" data-placement="top" title="Éditer"></a>
			<?php echo $this->Html->link(__('Tester'), array('action' => 'system_sendmail', $mail['Mail']['id']), array('class' => 'fa fa-pencil btn-wr btn btn-outline-warning')); ?>
			<?php echo $this->Form->postLink(__(''), array('action' => 'delete', $mail['Mail']['id']),array('class'=>' item item-remove far fa-trash-alt','data-toggle'=>'tooltip','data-placement'=>'top','title'=>'Supprimer'), __('Etes-vous sur de vouloir supprimer ?'));?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
	</div>
	</div>
	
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