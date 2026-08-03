<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="card ">
            <div class="card-header"><strong><?php echo 'Add Planing'; ?></strong>
            </div>

            <div class="card-body">

                <?php echo $this->Form->create('Planing', array('type' => 'file')); ?>
                <div class='row form-group'>
                    <?php echo $this->Form->input('type', array("type" => "file", 'label' => false, 'class' => 'form-control', 'placeholder' => 'type', 'div' => array('class' => 'col-md-6 m-b-25'))); ?>
                </div>                                  

            </div>
            <div class="card-footer text-center">
                <?php echo $this->Form->end(array('label' => 'Envoyer')); ?>
            </div>
        </div>

        <?php if (isset($erreurs)): ?>
            <div class="table-responsive table--no-card ">
                <table class="table table-borderless table-striped table-earning" id="example">
                    <thead class="thead-dark">
                        <tr>
                            <th>Error</th>
                            <th>Username</th>
                            <th>Planing</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($erreurs as $planing): ?>
                            <tr <?php $color="green"; if($planing['Planing']['erreur']!='Inserted') $color="red"; echo "style='color: $color;'"; ?>>
                                <td <?php echo "style='color: $color;'"; ?>><?php echo h($planing['Planing']['erreur']); ?>&nbsp;</td>
                                <td><?php if(isset($users[$planing['Planing']['user_id']])) 
                                    echo $users[$planing['Planing']['user_id']];
                                    else echo $planing['Planing']['user_id'];?></td>
                                <td><?php echo h($planing['Planing']['type']); ?>&nbsp;</td>
                                <td><?php echo h($planing['Planing']['date']); ?>&nbsp;</td>
                                
                            </tr> 
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        <?php endif; ?>


    </div>
    <div class="col"></div>
</div>
