<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEVICOMTE</title>
    <meta name="csrf-token" content="<?php echo csrf_token(); ?>">
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        h2 {
            font-family: 'Playfair Display', serif;
        }

        .card {
            border: none !important;
            
        }

        /* Partie Image vide d'info */
        .img-side {
            background-image: url('{{ url('asset/image/IMG-20260205-WA0105.jpg') }}');
            background-size: cover;
            background-position: center;
            min-height: 400px;
        }

        .form-control, .form-select {
           
            padding: 0.75rem 1rem;
            border-radius: 8px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
        }

        .price-display {
            background-color: #f1f8ff;
            border: 1px dashed #0d6efd;
            border-radius: 10px;
        }

        .btn-primary {
            padding: 1rem;
            font-weight: 600;
            border-radius: 8px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-xl-10">
                <div class="card overflow-hidden">
                    <div class="row g-0">
                        
                        <div class="col-12 col-lg-5 img-side">
                            </div>

                        <div class="col-12 col-lg-7 bg-white p-4 p-xl-5">
                            <h2 class="h3 mb-4 text-dark text-center text-lg-start">Réservez votre descente</h2>
                            
                            <form action="{{ url('bookings') }}" method="POST" id="bookingForm">
                                <?php echo csrf_field(); ?>
                                <div class="row gy-3">
                                    
                                    <div class="col-12">
                                        <label for="fullname" class="form-label fw-medium">Nom Complet <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Eric bay" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone" class="form-label fw-medium">Téléphone <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="date" class="form-label fw-medium">Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="date" name="date" required>
                                    </div>

                                        <div class="col-md-6">
                                            <label for="heure_debut" class="form-label fw-medium">
                                                Départ <span class="text-danger">*</span>
                                            </label>
                                            <input 
                                                type="time" 
                                                class="form-control" 
                                                id="heure_debut" 
                                                name="heure_debut" 
                                                min="09:00" 
                                                max="15:00" 
                                                step="3600"
                                                required>
                                            <small class="text-muted">Heure entre 09:00 et 13:00</small>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="heure_fin" class="form-label fw-medium">
                                                Retour max <span class="text-danger">*</span>
                                            </label>
                                            <input 
                                                type="time" 
                                                class="form-control" 
                                                id="heure_fin" 
                                                name="heure_fin" 
                                                min="14:00" 
                                                max="16:50" 
                                                step="600"
                                                required>
                                            <small class="text-muted">Heure entre 14:00 et 16:50</small>
                                        </div>

                                    <div class="col-md-6">
                                        <label for="parcours" class="form-label fw-medium">Type de Location <span class="text-danger">*</span></label>
                                        <select class="form-select" id="parcours" name="parcours" onchange="toggleDurationField()" required>
                                            <option value="" selected disabled>Choisir...</option>
                                            <option value="journee" data-price="150">Par heurs - 150$</option>
                                            <option value="multi" data-price="150">Par jours - 150$</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="adults" class="form-label fw-medium">Nombre de personnes</label>
                                        <input type="number" class="form-control" id="adults" name="adults" min="1" value="1" oninput="calculateTotal()">
                                    </div>

                                    <div id="duration-container" class="col-12" style="display: none;">
                                        <label for="nb_jours" class="form-label fw-medium">Nombre de jours</label>
                                        <input type="number" class="form-control" id="nb_jours" name="nb_jours" min="1" value="1" oninput="calculateTotal()">
                                    </div>

                                    <div class="col-12 mt-4">
                                        <div class="price-display p-3 d-flex justify-content-between align-items-center">
                                            <span class="text-muted small fw-bold uppercase">Estimation</span>
                                            <span id="total-price" class="h3 mb-0 text-primary">0$</span>
                                            <input type="hidden" id="total_price_input" name="total_price" value="0">
                                        </div>
                                    </div>

                                    <div class="col-12 mt-4">
                                    <input type="submit"  class="btn  btn-lg w-100"  style="color: #d5dae0; background-color: #3e3d3f;" value="Réserver Maintenant">
                                      
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleDurationField() {
    const parcoursSelect = document.getElementById('parcours');
    const durationContainer = document.getElementById('duration-container');
    const nbJoursInput = document.getElementById('nb_jours');

    if (parcoursSelect.value === 'multi') {
        durationContainer.style.display = 'block';
        nbJoursInput.required = true;
    } else {
        durationContainer.style.display = 'none';
        nbJoursInput.required = false;
        nbJoursInput.value = 1;
    }
    calculateTotal();
}

function calculateTotal() {
    const parcoursSelect = document.getElementById('parcours');
    if (!parcoursSelect.value) return;

    const selectedOption = parcoursSelect.options[parcoursSelect.selectedIndex];
    const pricePerUnit = parseFloat(selectedOption.getAttribute('data-price'));
    const nbPers = parseInt(document.getElementById('adults').value) || 0;
    const nbJours = parseInt(document.getElementById('nb_jours').value) || 1;
    
    const total = pricePerUnit * nbPers * nbJours;
    document.getElementById('total-price').innerText = total + "$";
    // update hidden input for server submission
    const totalInput = document.getElementById('total_price_input');
    if (totalInput) totalInput.value = total;
}

// AJAX submit with CSRF header

</script>

</body>
</html>