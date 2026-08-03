<style type="text/css">
    /* Base styles */
    body {
        font-family: Arial, sans-serif;
        color: #333;
        background-color: #f9f9f9;
    }
    
    .card {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-radius: 0.35rem;
        margin-bottom: 2rem;
    }
    
    .card-header {
        padding: 1rem 1.25rem;
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
    }
    
    .card-header h5 {
        margin: 0;
        font-weight: 600;
        color: #333;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .card-footer {
        padding: 1rem;
        background-color: #f8f9fc;
        border-top: 1px solid #e3e6f0;
    }
    
    /* Form element styling */
    label {
        display: inline-block;
        margin-bottom: 0.75rem;
        color: #232323;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .form-control {
        display: block;
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #d1d3e2;
        border-radius: 0.35rem;
        font-size: 1rem;
        color: #5a5c69;
    }
    
    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        outline: 0;
    }
    
    /* Layout spacing */
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -0.75rem;
        margin-left: -0.75rem;
    }
    
    .col-md-4 {
        padding-right: 0.75rem;
        padding-left: 0.75rem;
        margin-bottom: 1.5rem;
    }
    
    .m-t-25 {
        margin-top: 1.75rem;
    }
    
    /* Button styling */
    .au-btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 0.35rem;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        border: none;
        transition: all 0.2s ease-in-out;
    }
    
    .au-btn--green {
        background-color: #1cc88a;
        color: white;
    }
    
    .au-btn--green:hover {
        background-color: #169b6b;
    }
    
    /* Select2 enhancements */
    .select2-container {
        width: 100% !important;
        margin-bottom: 0.5rem;
    }
    
    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        border-radius: 0.35rem;
        border: 1px solid #d1d3e2;
    }
    
    .select2-container--default .select2-selection--multiple {
        min-height: 38px;
        padding: 2px;
    }
    
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #f1f3fa;
        border: 1px solid #d1d3e2;
        border-radius: 0.2rem;
        padding: 5px 8px;
        margin-top: 5px;
    }
    
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #4e73df;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <?php echo $this->Form->create('Droit'); ?>
            <div class="card-header with-border">
                <h5>Gestion des droits</h5>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="DroitUserId">Utilisateur</label>
                    <select name="data[Droit][user_id]" class="form-control user-select" onchange="location = this.value;">
                        <?php
                        foreach ($users as $key => $value) {
                            $selected = '';
                            if ($key == $user_id)
                                $selected = ' selected ';
                            echo "<option $selected value='" . $this->Html->url(array('action' => 'gestion', $key)) . "'>$value</option>";
                        }
                        ?>
                    </select>
                    
                    <div class="col-md-12 m-t-25">
                        <div class="row">
                        <?php
                        foreach ($controllers as $key => $value) {
                            $key = str_replace("Controller", "", $key);
                            if ($key == 'Apimobile' || $key == "Apimobilev1")
                                continue;
                            ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><?php
                                        if ($key == 'Games')
                                            echo 'Gammes';
                                        else
                                            echo $key;
                                        ?></label>
                                    <select multiple class="form-control permission-select" name="data[Droit][droit][]">
                                        <?php
                                        foreach ($value as $k => $view) {
                                            $pos = strpos($view, "_");
                                            if ($pos !== false)
                                                continue;
                                            $selected = '';
                                            foreach ($liste as $num => $name) {
                                                if ($name == "$key|$view") {
                                                    $selected = " selected ";
                                                    break;
                                                }
                                            }
                                            ?>
                                            <option <?php echo $selected; ?> value="<?php echo "$key|$view"; ?>"><?php echo $view; ?></option>
                                        <?php } ?>
                                    </select>
                                </div> 
                            </div>
                        <?php }
                        ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php echo $this->Form->end(array('label' => 'Enregistrer les droits', 'class' => 'au-btn au-btn--green', 'div' => array('class' => 'card-footer text-center'))); ?>
        </div>
    </div>
</div>
<!-- Include Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<!-- Include jQuery (which you already seem to have) -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<!-- Include Select2 JS *after* jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        // Initialize the user selection dropdown
        $('.user-select').select2({
            width: '100%', // Make it full width
            placeholder: 'Sélectionner un utilisateur'
        });
        
        // Initialize the permissions multi-select dropdowns
        $('.permission-select').select2({
            width: '100%',
            placeholder: 'Sélectionner des permissions',
            allowClear: true
        });
    });
</script>

<script type="text/javascript">
    $(".sidenav-link.droits, .sidenav-toggle.transactions").addClass("active");
</script>