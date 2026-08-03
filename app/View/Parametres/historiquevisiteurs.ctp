<style>
    /* Your existing CSS remains the same */
    .badge-actions {
        margin-left: 8px;
    }

    .badge-actions i {
        cursor: pointer;
        font-size: 15px;
        padding: 6px;
        border-radius: 50%;
        transition: 0.2s ease;
    }

    #exemple_wrapper .dt-buttons {
        display: none !important;
    }

    /* Or hide all buttons if needed */
    .dt-buttons {
        display: none !important;
    }

    .badge-actions .badge-edit {
        color: #555;
    }

    .badge-actions .badge-edit:hover {
        background: #e0e0e0;
        color: #111;
    }

    .badge-actions .badge-save {
        color: #28a745;
    }

    .badge-actions .badge-save:hover {
        background: #d4f4df;
    }

    table.dataTable thead th {
        border: 1px solid #7c7c7c;
    }

    .buttons-print {
        padding: 10px 18px !important;
        background: #08569a !important;
        color: white !important;
        border-radius: 5px !important;
        border: 0 solid !important;
    }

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
        /* Center the search row */
        width: 100%;
    }

    .search-box .search-row {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        flex-wrap: nowrap;
        max-width: 800px;
        /* Limit maximum width */
        width: 100%;
        /* Take available width */
    }

    .search-box .form-group {
        flex: 0 1 200px;
        /* Reduced fixed width instead of flex: 1 */
        margin-bottom: 0;
        min-width: 0;
    }

    .search-box .form-control {
        height: 38px;
        width: 100%;
        /* Ensure full width within form-group */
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
        margin-top: 0;
        font-size: 14px;
        /* Slightly smaller font */
    }

    .search-box .btn-search {
        background: #0785df;
        color: #fff;
        border: none;
        border-radius: 5px;
        transition: .3s;
    }

    .search-box .btn-search:hover {
        background: #0785df;
    }

    .search-box .btn-reset {
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 5px;
        transition: 0.3s;
    }

    .search-box .btn-reset:hover {
        background: #5a6268;
    }

    .search-box label {
        color: #333;
        margin-bottom: 5px;
        display: block;
        font-size: 14px;
        /* Slightly smaller label */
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

    table.dataTable thead th {
        padding: 5px 0px !important;
    }

    table.dataTable td {
        padding: 5px 0px !important;
    }

    .modal-body label {
        display: block;
        position: static;
        margin-bottom: 5px;
    }

    /* Alternative: Use auto width for inputs */
    .search-box .form-group.auto-width {
        flex: 0 1 auto;
        /* Auto width based on content */
        min-width: 180px;
        /* Minimum width */
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .search-box .search-row {
            max-width: 90%;
            /* Slightly smaller on medium screens */
        }

        .search-box .form-group {
            flex: 0 1 180px;
            /* Even smaller on medium screens */
        }
    }

    @media (max-width: 768px) {
        .search-box .search-row {
            flex-wrap: wrap;
            max-width: 100%;
            justify-content: center;
        }

        .search-box .form-group {
            flex: 0 1 100%;
            max-width: 300px;
            /* Limit width on mobile */
        }

        .search-box .button-group {
            flex: 0 1 100%;
            justify-content: center;
            margin-top: 15px;
        }

        .search-box .btn-search,
        .search-box .btn-reset {
            flex: 0 1 140px;
            /* Fixed width buttons on mobile */
        }
    }

    @media (max-width: 576px) {
        .search-box .search-row {
            gap: 10px;
        }

        .search-box .form-group {
            max-width: 100%;
        }

        .search-box .button-group {
            gap: 8px;
        }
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
                        <label for="filter-nom">Nom complet</label>
                        <input type="text" class="form-control" id="filter-nom" placeholder="Entrez le nom complet">
                    </div>
                    <!-- CIN Input -->
                    <div class="form-group">
                        <label for="filter-cin">CIN / Passeport</label>
                        <input type="text" class="form-control" id="filter-cin" placeholder="Entrez CIN ou Passeport">
                    </div>



                    <!-- Buttons -->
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

    <!-- No Results Message -->
    <div class="col-lg-12">
        <div class="no-results-message" id="no-results">
            <i class="fa fa-search fa-3x"></i>
            <p>Aucun visiteur trouvé avec ces critères</p>
        </div>
    </div>

    <!-- Main Table -->
    <div class="col-lg-12">
        <div class="table-responsive table--no-card" id="table-container" style="display: none;">
            <table class="table table-bordered text-center table-striped" id="exemple">
                <thead class="thead-dark">
                    <tr>
                        <th>Nom complet</th>
                        <th>CIN / Passeport</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Porte</th>
                        <th>Utilisateur à visiter</th>
                        <th>Badge N°</th>
                    </tr>
                </thead>

                <tbody id="visiteurs-tbody">
                    <!-- Results will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Hidden data for filtering -->
    <div style="display: none;" id="visiteurs-data">
        <?php if (!empty($visiteurs)) : ?>
            <?php foreach ($visiteurs as $r) : ?>
                <?php
                $badgeId   = $r['Visiteur']['badge'];
                $badgeName = (!empty($badgeId) && isset($usersDep10[$badgeId]))
                    ? $usersDep10[$badgeId]
                    : '---';
                ?>
                <div class="visitor-data"
                    data-id="<?= $r['Visiteur']['id']; ?>"
                    data-nom="<?= strtolower(h($r['Visiteur']['nom_complet'])); ?>"
                    data-cin="<?= strtolower(h($r['Visiteur']['cin'])); ?>"
                    data-nom-display="<?= h($r['Visiteur']['nom_complet']); ?>"
                    data-cin-display="<?= h($r['Visiteur']['cin']); ?>"
                    data-user-name="<?= h($r['User']['name']); ?>"
                    data-date-entree="<?= h($r['Visiteur']['date_entree']); ?>"
                    data-date-fin="<?= h($r['Visiteur']['date_fin']); ?>"
                    data-badge="<?= h($badgeName); ?>"
                    data-badge-id="<?= $r['Visiteur']['badge']; ?>">
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<script>
    var usersView = <?= json_encode($usersView); ?>;
</script>

<script>
    $(document).ready(function() {
        // Filter and display results
        function filterTable() {
            var cinFilter = $('#filter-cin').val().toLowerCase().trim();
            var nomFilter = $('#filter-nom').val().toLowerCase().trim();

            if (!cinFilter && !nomFilter) {
                alert('Veuillez entrer au moins un critère de recherche');
                return;
            }

            var tbody = $('#visiteurs-tbody');
            tbody.empty();

            var matchCount = 0;

            $('.visitor-data').each(function() {
                var data = $(this);
                var rowCin = data.data('cin');
                var rowNom = data.data('nom');

                var cinMatch = !cinFilter || rowCin.indexOf(cinFilter) > -1;
                var nomMatch = !nomFilter || rowNom.indexOf(nomFilter) > -1;

                if (cinMatch && nomMatch) {

                    var badgeId = data.data('badge-id');
                    var badgeName = data.data('badge') || '';

                    // DEFAULT EMPTY ROW
                    var printed = false;

                    if (badgeId && usersView[badgeId] && usersView[badgeId]['Etat']) {

                        $.each(usersView[badgeId]['Etat'], function(datetime, rows) {
                            rows.forEach(function(r) {
 var datePart = '';
                            var heurePart = '';

                            if (r.date) {
                                var split = r.date.split(' ');
                                datePart = split[0];
                                heurePart = split[1];
                            }
                                var row =
                                    '<tr>' +
                                    '<td>' + data.data('nom-display') + '</td>' +
                                    '<td>' + data.data('cin-display') + '</td>' +
                                      '<td>' + datePart + '</td>' +
                                '<td>' + heurePart + '</td>' +
                                    '<td>' + (r.pointeuse_name || '') + '</td>' +
                                    '<td>' + data.data('user-name') + '</td>' +
                                    '<td>' + badgeName + '</td>' +
                                    '</tr>';

                                tbody.append(row);
                                printed = true;
                                matchCount++;
                            });
                        });
                    }

                    // if no pointage → still show empty row
                    if (!printed) {
                        var row =
                            '<tr>' +
                            '<td>' + data.data('nom-display') + '</td>' +
                            '<td>' + data.data('cin-display') + '</td>' +
                             '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                            '<td>' + data.data('user-name') + '</td>' +
                            '<td>' + badgeName + '</td>' +
                            '</tr>';

                        tbody.append(row);
                        matchCount++;
                    }
                }

            });

            // Show/hide results
            if (matchCount === 0) {
                $('#no-results').show();
                $('#table-container').hide();
            } else {
                $('#no-results').hide();
                $('#table-container').show();
            }
        }

        // Search button click
        $('#btn-rechercher').on('click', function() {
            filterTable();
        });

        // Reset button click
        $('#btn-reset').on('click', function() {
            $('#filter-cin').val('');
            $('#filter-nom').val('');
            $('#visiteurs-tbody').empty();
            $('#no-results').hide();
            $('#table-container').hide();
        });

        // Filter on Enter key
        $('#filter-cin, #filter-nom').on('keypress', function(e) {
            if (e.which === 13) {
                filterTable();
            }
        });
    });
</script>