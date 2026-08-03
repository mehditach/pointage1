<div class="row m-t-25">
    <div class="col"></div>
    <div class="col-sm-10 col-lg-8">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle"><?php echo 'Insert planing'; ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php echo $this->Form->create('Pointage', array('type' => 'file')); ?>

                <div class='row form-group'>
                    <?php echo $this->Form->file('file', array('label' => false, 'class' => 'form-control', 'div' => array('class' => 'col-md-6 m-b-25'))); ?>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                <?php echo $this->Form->end(array('label' => 'Ajouter', 'class' => 'au-btn au-btn--green')); ?>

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
                            <tr <?php
                            $color = "green";
                            if ($planing['Planing']['erreur'] != 'Inserted')
                                $color = "red";
                            echo "style='color: $color;'";
                            ?>>
                                <td <?php echo "style='color: $color;'"; ?>><?php echo h($planing['Planing']['erreur']); ?>&nbsp;</td>
                                <td><?php echo $planing['Planing']['user']; ?></td>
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
