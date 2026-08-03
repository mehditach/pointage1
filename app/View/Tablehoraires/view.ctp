<div class="box">
	<div class="box-header table-responsive">
<h2><?php echo __('Tablehoraire'); ?></h2>
		 			<?php echo $this->Html->link(__('Editer'), array('action' => 'edit'), array('class'=>'btn bg-purple btn-flat', 'style'=>'float:right;'));?>
</div>
<div class="box-body">
<table class="table table-striped">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<td>
			<?php echo h($tablehoraire['Tablehoraire']['id']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Name'); ?></th>
		<td>
			<?php echo h($tablehoraire['Tablehoraire']['name']); ?>
			&nbsp;
		</td>
		<th><?php echo __('1'); ?></th>
		<td>
			<?php echo h($tablehoraire['Tablehoraire']['1']); ?>
			&nbsp;
		</td>
		<th><?php echo __('2'); ?></th>
		<td>
			<?php echo h($tablehoraire['Tablehoraire']['2']); ?>
			&nbsp;
		</td>
		<th><?php echo __('3'); ?></th>
		<td>
			<?php echo h($tablehoraire['Tablehoraire']['3']); ?>
			&nbsp;
		</td>
		<th><?php echo __('4'); ?></th>
		<td>
			<?php echo h($tablehoraire['Tablehoraire']['4']); ?>
			&nbsp;
		</td>
		<th><?php echo __('5'); ?></th>
		<td>
			<?php echo h($tablehoraire['Tablehoraire']['5']); ?>
			&nbsp;
		</td>
		<th><?php echo __('6'); ?></th>
		<td>
			<?php echo h($tablehoraire['Tablehoraire']['6']); ?>
			&nbsp;
		</td>
		<th><?php echo __('7'); ?></th>
		<td>
			<?php echo h($tablehoraire['Tablehoraire']['7']); ?>
			&nbsp;
		</td>
	</tr>
</table>
</div>
</div>

