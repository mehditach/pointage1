<div class="box">
	<div class="box-header table-responsive">
<h2><?php echo __('Mail'); ?></h2>
		 			<?php echo $this->Html->link(__('Editer'), array('action' => 'edit'), array('class'=>'btn bg-purple btn-flat', 'style'=>'float:right;'));?>
</div>
<div class="box-body">
<table class="table table-striped">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<td>
			<?php echo h($mail['Mail']['id']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Users'); ?></th>
		<td>
			<?php echo h($mail['Mail']['users']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Departements'); ?></th>
		<td>
			<?php echo h($mail['Mail']['departements']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Name'); ?></th>
		<td>
			<?php echo h($mail['Mail']['name']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Mails'); ?></th>
		<td>
			<?php echo h($mail['Mail']['mails']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Function'); ?></th>
		<td>
			<?php echo h($mail['Mail']['function']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Heure'); ?></th>
		<td>
			<?php echo h($mail['Mail']['heure']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Jour'); ?></th>
		<td>
			<?php echo h($mail['Mail']['jour']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Variables'); ?></th>
		<td>
			<?php echo h($mail['Mail']['variables']); ?>
			&nbsp;
		</td>
		<th><?php echo __('Created'); ?></th>
		<td>
			<?php echo h($mail['Mail']['created']); ?>
			&nbsp;
		</td>
	</tr>
</table>
</div>
</div>

