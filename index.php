<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalorienbedarfs-Rechner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="bg-primary text-white py-4 mb-4 shadow-sm">
        <div class="container">
            <h1 class="mb-0"><i class="bi bi-calculator me-2"></i>Kalorienbedarfs-Rechner</h1>
        </div>
    </div>
    <div class="container pb-5">

        <?php
        $result = null;  // Speichert das Berechnungsergebnis
        $error = null;   // Speichert Fehlermeldungen

      //wurde Formular abgeschickt?
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            //Daten aus Formular holen
            $geschlecht = isset($_POST['geschlecht']) ? $_POST['geschlecht'] : '';
            $alter = floatval(isset($_POST['alter']) ? $_POST['alter'] : 0);
            $gewicht = floatval(isset($_POST['gewicht']) ? $_POST['gewicht'] : 0);
            $groesse = floatval(isset($_POST['groesse']) ? $_POST['groesse'] : 0);

            // Aktivitäten in Stunden
            $sitzend = floatval(isset($_POST['sitzend']) ? $_POST['sitzend'] : 0);
            $buero = floatval(isset($_POST['buero']) ? $_POST['buero'] : 0);
            $stehend = floatval(isset($_POST['stehend']) ? $_POST['stehend'] : 0);
            $anstrengend = floatval(isset($_POST['anstrengend']) ? $_POST['anstrengend'] : 0);

            //Eingaben überprüfen
            if (empty($geschlecht) || $alter <= 0 || $gewicht <= 0 || $groesse <= 0) {
                $error = "Bitte füllen Sie alle persönlichen Daten korrekt aus.";
            } else {
                // Gesamtstunden berechnen
                $gesamtStunden = $sitzend + $buero + $stehend + $anstrengend;

                // Prüfen ob mehr als 24 Stunden eingegeben wurden
                if ($gesamtStunden > 24) {
                    $error = "Die Summe der Aktivitäten darf 24 Stunden nicht überschreiten.";
                } else {

                    // Schlafzeit automatisch berechnen
                    $schlaf = 24 - $gesamtStunden;

                    // Grundumsatz berechnen (je nach Geschlecht)
                    if ($geschlecht === 'weiblich') {
                        $grundumsatz = 655.1 + (9.6 * $gewicht) + (1.8 * $groesse) - (4.7 * $alter);
                    } else {
                        $grundumsatz = 66.47 + (13.7 * $gewicht) + (5 * $groesse) - (6.8 * $alter);
                    }

                    // PAL= Physical Activity Level -Faktoren definieren
                    $pal_schlaf = 0.95;
                    $pal_sitzend = 1.2;
                    $pal_buero = 1.45;
                    $pal_stehend = 1.85;
                    $pal_anstrengend = 2.2;

                    // Durchschnittlichen PAL-Faktor berechnen
                    // Jede Aktivität wird mit ihrem PAL-Faktor multipliziert
                    // Dann durch 24 Stunden teilen = Durchschnitt
                    $pal_durchschnitt = (
                        ($schlaf * $pal_schlaf) +
                        ($sitzend * $pal_sitzend) +
                        ($buero * $pal_buero) +
                        ($stehend * $pal_stehend) +
                        ($anstrengend * $pal_anstrengend)
                    ) / 24;

                    //Gesamtkalorienbedarf berechnen
                    $kalorienbedarf = $grundumsatz * $pal_durchschnitt;

                    // speichern
                    $result = [
                        'kalorienbedarf' => round($kalorienbedarf, 0),
                        'grundumsatz' => round($grundumsatz, 0),
                        'pal_faktor' => round($pal_durchschnitt, 2),
                        'schlaf' => $schlaf,
                        'geschlecht' => $geschlecht
                    ];
                }
            }
        }

        if ($result): ?>
            <--- Ergebnis anzeigen -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body bg-primary text-white text-center p-4">
                    <h2 class="mb-3">
                        <i class="bi bi-check-circle me-2"></i>
                        Ihr täglicher Kalorienbedarf
                    </h2>
                    <div class="display-3 fw-bold my-3">
                        <?php echo $result['kalorienbedarf']; ?> <small class="fs-4">kcal</small>
                    </div>
                    <p class="mb-0">Diese Kalorienmenge benötigen Sie täglich, um Ihr aktuelles Gewicht zu halten.</p>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-heart-pulse fs-2 text-primary me-3"></i>
                                <div>
                                    <small class="text-muted d-block">Grundumsatz</small>
                                    <strong class="fs-5"><?php echo $result['grundumsatz']; ?> kcal</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-activity fs-2 text-success me-3"></i>
                                <div>
                                    <small class="text-muted d-block">PAL-Faktor</small>
                                    <strong class="fs-5"><?php echo $result['pal_faktor']; ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-moon-stars fs-2 text-info me-3"></i>
                                <div>
                                    <small class="text-muted d-block">Schlafzeit</small>
                                    <strong class="fs-5"><?php echo $result['schlaf']; ?> Stunden</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <form method="get">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-arrow-clockwise me-2"></i>Neue Berechnung
                    </button>
                </form>
            </div>
        <?php else: ?>
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <div><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>

        <-- Formular anzeigen -->
            <form method="post" action="" class="card">
                <div class="form-section">
                    <h2>Persönliche Daten</h2>

                    <div class="form-group">
                        <label for="geschlecht">Geschlecht</label>
                        <select name="geschlecht" id="geschlecht" required>
                            <option value="">Bitte wählen...</option>
                            <option value="maennlich" <?php echo (isset($_POST['geschlecht']) && $_POST['geschlecht'] === 'maennlich') ? 'selected' : ''; ?>>Männlich</option>
                            <option value="weiblich" <?php echo (isset($_POST['geschlecht']) && $_POST['geschlecht'] === 'weiblich') ? 'selected' : ''; ?>>Weiblich</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="alter">Alter (Jahre)</label>
                        <input type="number" name="alter" id="alter" min="1" max="120" step="1" value="<?php echo htmlspecialchars(isset($_POST['alter']) ? $_POST['alter'] : ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gewicht">Gewicht (kg)</label>
                        <input type="number" name="gewicht" id="gewicht" min="1" max="300" step="0.1" value="<?php echo htmlspecialchars(isset($_POST['gewicht']) ? $_POST['gewicht'] : ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="groesse">Körpergröße (cm)</label>
                        <input type="number" name="groesse" id="groesse" min="50" max="250" step="0.1" value="<?php echo htmlspecialchars(isset($_POST['groesse']) ? $_POST['groesse'] : ''); ?>" required>
                    </div>
                </div>

                <div class="form-section">
                    <h2>Tägliche Aktivitäten</h2>
                    <p>Geben Sie an, wie viele Stunden Sie pro Tag mit den folgenden Tätigkeiten verbringen. Die Schlafzeit wird automatisch berechnet.</p>

                    <div class="activity-grid">
                        <div class="activity-item">
                            <label class="activity-label">
                                Nur sitzend oder liegend
                                <small>PAL-Faktor: 1,2</small>
                            </label>
                            <input type="number" name="sitzend" min="0" max="24" step="0.5" value="<?php echo htmlspecialchars(isset($_POST['sitzend']) ? $_POST['sitzend'] : '0'); ?>">
                        </div>

                        <div class="activity-item">
                            <label class="activity-label">
                                Büroarbeit / sitzende Tätigkeit
                                <small>PAL-Faktor: 1,45</small>
                            </label>
                            <input type="number" name="buero" min="0" max="24" step="0.5" value="<?php echo htmlspecialchars(isset($_POST['buero']) ? $_POST['buero'] : '0'); ?>">
                        </div>

                        <div class="activity-item">
                            <label class="activity-label">
                                Stehend / Gehend
                                <small>PAL-Faktor: 1,85</small>
                            </label>
                            <input type="number" name="stehend" min="0" max="24" step="0.5" value="<?php echo htmlspecialchars(isset($_POST['stehend']) ? $_POST['stehend'] : '0'); ?>">
                        </div>

                        <div class="activity-item">
                            <label class="activity-label">
                                Körperlich anstrengend
                                <small>PAL-Faktor: 2,2</small>
                            </label>
                            <input type="number" name="anstrengend" min="0" max="24" step="0.5" value="<?php echo htmlspecialchars(isset($_POST['anstrengend']) ? $_POST['anstrengend'] : '0'); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <button class="btn btn-primary btn-lg w-100" type="submit">
                        <i class="bi bi-calculator me-2"></i>Kalorienbedarf berechnen
                    </button>
                </div>
            </form>

        <?php endif; ?>
    </div>
</body>
</html>
