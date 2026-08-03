<div class="row"> 
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text" ><?php echo "Params"; ?></h3>
                <ol class="breadcrumb page_bradcam mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);"> Params</a></li>
                    <li class="breadcrumb-item active">Tous</li>
                </ol>
            </div>
        </div>
    </div>       
    <div class="col-lg-12 m-t-25">

        <div class="table-responsive table--no-card ">
            <table class="table table-borderless table-striped table-earning" id="example">
                <thead class="thead-dark">
                    <tr>
                        <th>Debut de d'entree</th>
                        <th>Entre apres</th>
                        <th>Consideré comme retard</th>
                        <th>Sortie avant</th>
                        <th>Fin de sorrtie </th>
                        <th>Absent</th>
                        <th>#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($parms as $parm): ?>
                        <tr>
                            <td><?php echo h($parm['Parm']['in_avant']); ?>&nbsp;</td>
                            <td><?php echo h($parm['Parm']['in_apres']); ?>&nbsp;</td>
                            <td><?php echo h($parm['Parm']['in_retard']); ?>&nbsp;</td>
                            <td><?php echo h($parm['Parm']['out_avant']); ?>&nbsp;</td>
                            <td><?php echo h($parm['Parm']['out_apres']); ?>&nbsp;</td>

                            <td><?php echo h($parm['Parm']['absent']); ?>&nbsp;</td>
                            <td><div  class="table-data-feature">
                                    <?php echo $this->Html->link('', array('action' => 'edit', $parm['Parm']['id']), array('class' => 'item item-edit fas fa-pencil-alt', 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'title' => 'Éditer')); ?>
                                </div></td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>