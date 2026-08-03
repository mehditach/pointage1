<!-- Include required CSS -->
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/css/bootstrap.min.css" />

<!-- Include required JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.js"></script>

<style>
    .search-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .search-box .search-container {
        display: flex;
        justify-content: center;
        width: 100%;
    }

    .search-box .search-row {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        flex-wrap: nowrap;
        max-width: 600px;
        width: 100%;
    }

    .search-box .form-group {
        flex: 1;
        margin-bottom: 0;
        min-width: 0;
    }

    .search-box .form-control {
        height: 38px;
        width: 100%;
    }

    .search-box .button-group {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        flex-shrink: 0;
        margin-top: 24px;
    }

    .search-box .btn-search,
    .search-box .btn-reset {
        height: 38px;
        padding: 8px 20px;
        white-space: nowrap;
        font-size: 14px;
    }

    .search-box .btn-search {
        background: #0785df;
        color: #fff;
        border: none;
        border-radius: 5px;
    }

    .search-box .btn-reset {
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 5px;
    }

    .search-box label {
        color: #333;
        margin-bottom: 5px;
        display: block;
        font-size: 14px;
    }

    .no-results-message {
        display: none;
        text-align: center;
        padding: 40px;
        color: #999;
        font-size: 16px;
        background: #f8f9fa;
        border-radius: 5px;
        margin-top: 20px;
    }

    .initial-message {
        text-align: center;
        padding: 60px 20px;
        color: #666;
        font-size: 18px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-top: 20px;
    }

    table.dataTable thead th {
        border: 1px solid #7c7c7c;
        padding: 5px !important;
    }

    table.dataTable td {
        padding: 5px !important;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
            <div class="page_title_left">
                <h3 class="f_s_25 f_w_700 dark_text"><?php echo $title; ?></h3>
            </div>
        </div>
    </div>

    <!-- Search Box -->
    <div class="col-lg-12 m-t-25">
        <div class="search-box">
            <div class="search-container">
                <div class="search-row">
                    <div class="form-group">
                        <label for="daterange">Période de sortie</label>
                        <input type="text" id="daterange" class="form-control" name="daterange"
                            placeholder="Sélectionner une période" autocomplete="off">
                    </div>
                    <div class="button-group">
                        <button type="button" class="btn btn-search" id="btn-rechercher">
                            <i class="fa fa-search"></i> Rechercher
                        </button>
                        <button type="button" class="btn btn-reset" id="btn-reset">
                            <i class="fa fa-undo"></i> Réinitialiser
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Initial Message -->
    <div class="col-lg-12">
        <div class="initial-message" id="initial-message">
            <i class="fa fa-calendar fa-4x"></i>
            <p style="margin-top: 15px; font-weight: 500;">Veuillez sélectionner une période et cliquer sur "Rechercher"
            </p>
        </div>
    </div>

    <!-- No Results Message -->
    <div class="col-lg-12">
        <div class="no-results-message" id="no-results">
            <i class="fa fa-search fa-3x"></i>
            <p>Aucune autorisation trouvée pour cette période</p>
        </div>
    </div>

    <!-- Main Table -->
    <div class="col-lg-12">
        <div class="table-responsive table--no-card" id="table-container" style="display: none;">
            <table class="table table-bordered text-center table-striped" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom complet</th>
                        <th>Matricule</th>
                        <th>Personne autorisée</th>
                        <th>Date de sortie</th>
                        <th>Motif</th>
                    </tr>
                </thead>
                <tbody id="autorisations-tbody">
                </tbody>
            </table>
        </div>
    </div>

    <!-- Hidden data -->
    <!-- FIX 1: Changed $r['User']['name'] to $r['UserPrincipal']['name'] -->
    <div style="display: none;" id="autorisations-data">
        <?php if (!empty($autorisations)): ?>
            <?php foreach ($autorisations as $r): ?>
                <div class="authorization-data" data-id="<?= $r['Autorisation']['id']; ?>"
                    data-nom-display="<?= h($r['UserSecond']['name']); ?>" 
                    data-mat-display="<?= h($r['UserSecond']['mat']); ?>"
                    data-cin-display="<?= h($r['Autorisation']['cin']); ?>"
                    data-user-name="<?= h($r['UserPrincipal']['name']); ?>" data-date="<?= h($r['Autorisation']['date']); ?>"
                    data-motif="<?= h($r['Autorisation']['motif']); ?>">
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    $(document).ready(function () {

        $('#daterange').daterangepicker({
            opens: 'left',
            autoUpdateInput: false,
            showDropdowns: true,
            locale: {
                format: 'YYYY-MM-DD',
                separator: ' / ',
                applyLabel: 'Appliquer',
                cancelLabel: 'Annuler',
                fromLabel: 'De',
                toLabel: 'À',
                customRangeLabel: 'Plage personnalisée',
                weekLabel: 'S',
                daysOfWeek: ['Di', 'Lu', 'Ma', 'Me', 'Je', 'Ve', 'Sa'],
                monthNames: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
                    'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
                firstDay: 1
            }
        });

        $('#daterange').on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + ' / ' + picker.endDate.format('YYYY-MM-DD'));
        });

        $('#daterange').on('cancel.daterangepicker', function () {
            $(this).val('');
        });

        function filterTable() {
            var daterangeValue = $('#daterange').val().trim();

            if (!daterangeValue) {
                alert('Veuillez sélectionner une période');
                return;
            }

            var dates = daterangeValue.split(' / ');
            if (dates.length !== 2) {
                alert('Format de date invalide');
                return;
            }

            var startDate = dates[0]; // "YYYY-MM-DD"
            var endDate = dates[1]; // "YYYY-MM-DD"

            $('#initial-message').hide();

            var tbody = $('#autorisations-tbody');
            tbody.empty();

            var matchCount = 0;

            $('.authorization-data').each(function () {
                var data = $(this);

                // FIX 2: Use .attr() instead of .data() to read the raw value
                var recordDate = data.attr('data-date');

                if (recordDate) {
                    // FIX 3: Simple string comparison instead of moment.js
                    // "2026-01-28 18:00:10".substring(0,10) = "2026-01-28"
                    var recordDay = recordDate.substring(0, 10);

                    if (recordDay >= startDate && recordDay <= endDate) {
                        matchCount++;

                        var row = '<tr>' +
    '<td>' + data.attr('data-nom-display') + '</td>' +
    '<td>' + data.attr('data-mat-display') + '</td>' +
    '<td>' + data.attr('data-user-name') + '</td>' +
    '<td>' + recordDate + '</td>' +
    '<td>' + (data.attr('data-motif') || '---') + '</td>' +
    '</tr>';

                        tbody.append(row);
                    }
                }
            });

            if (matchCount === 0) {
                $('#no-results').show();
                $('#table-container').hide();
            } else {
                $('#no-results').hide();
                $('#table-container').show();
            }
        }

        $('#btn-rechercher').on('click', function () {
            filterTable();
        });

        $('#btn-reset').on('click', function () {
            $('#daterange').val('');
            $('#autorisations-tbody').empty();
            $('#no-results').hide();
            $('#table-container').hide();
            $('#initial-message').show();
        });

        $('#daterange').on('keypress', function (e) {
            if (e.which === 13) {
                filterTable();
            }
        });
    });
</script>