
<?php echo $this->Form->create('Img',array('type'=>'file')); ?>


<?php echo $this->Form->file("image");

echo $this->Form->end(array('label' => 'Ajouter','class'=>'btn btn-success','div' =>null)); ?>