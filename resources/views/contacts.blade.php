@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<!-- Hero Section -->
<section class="hero-section-contact text-white text-center py-5 mb-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="display-4 fw-bold mb-4">Contactez-moi</h1>
                <p class="lead mb-4">
                    Une idée de projet ? Une question ? N'hésitez pas à me contacter !
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h3 class="card-title fw-bold mb-4">Envoyez-moi un message</h3>
                        
                        <form id="contactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-bold">
                                        <i class="fas fa-user me-2"></i>Nom complet
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="name" name="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label fw-bold">
                                        <i class="fas fa-envelope me-2"></i>Email
                                    </label>
                                    <input type="email" class="form-control form-control-lg" id="email" name="email" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label fw-bold">
                                    <i class="fas fa-tag me-2"></i>Sujet
                                </label>
                                <input type="text" class="form-control form-control-lg" id="subject" name="subject" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label fw-bold">
                                    <i class="fas fa-comment-dots me-2"></i>Message
                                </label>
                                <textarea class="form-control form-control-lg" id="message" name="message" rows="5" required></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="privacy" required>
                                    <label class="form-check-label" for="privacy">
                                        J'accepte la <a href="#" class="text-primary">politique de confidentialité</a>
                                    </label>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg mb-4">
                    <div class="card-body p-4">
                        <h4 class="card-title fw-bold mb-4">Informations de contact</h4>
                        
                        <div class="contact-info mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-wrapper me-3">
                                    <i class="fas fa-envelope fa-2x text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Email</h6>
                                    <p class="mb-0 text-muted">contact@souleymane.com</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-wrapper me-3">
                                    <i class="fas fa-phone fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Téléphone</h6>
                                    <p class="mb-0 text-muted">+224 624 81 59 98</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-wrapper me-3">
                                    <i class="fas fa-map-marker-alt fa-2x text-danger"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Localisation</h6>
                                    <p class="mb-0 text-muted">Conakry, Guinée</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="social-links">
                            <h5 class="fw-bold mb-3">Réseaux sociaux</h5>
                            <div class="d-flex">
                                <a href="https://www.linkedin.com" target="_blank" class="btn btn-outline-primary btn-sm me-2">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <a href="https://github.com" target="_blank" class="btn btn-outline-dark btn-sm me-2">
                                    <i class="fab fa-github"></i>
                                </a>
                                <a href="https://twitter.com" target="_blank" class="btn btn-outline-info btn-sm me-2">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://instagram.com" target="_blank" class="btn btn-outline-danger btn-sm">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Working Hours -->
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3">Disponibilité</h5>
                        <div class="working-hours">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Lundi - Vendredi</span>
                                <span class="fw-bold">9:00 - 18:00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Samedi</span>
                                <span class="fw-bold">10:00 - 16:00</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Dimanche</span>
                                <span class="fw-bold text-muted">Fermé</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center display-5 fw-bold mb-5">Où me trouver</h2>
        <div class="row">
            <div class="col-lg-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-0">
                        <!-- Placeholder pour carte -->
                        <div class="map-placeholder bg-light" style="height: 400px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <i class="fas fa-map-marked-alt fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">Carte interactive</h4>
                                <p class="text-muted">Conakry, Guinée</p>
                                <button class="btn btn-primary">
                                    <i class="fas fa-directions me-2"></i>Obtenir l'itinéraire
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center display-5 fw-bold mb-5">Questions fréquentes</h2>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item border mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Quels types de projets développez-vous ?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Je développe principalement des applications web avec Laravel, des sites e-commerce, des applications mobiles hybrides, et des solutions sur mesure pour les entreprises.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Combien de temps prend un projet typique ?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                La durée dépend de la complexité du projet. Un site vitrine peut prendre 2-4 semaines, une application web complète 2-3 mois, et un projet complexe 4-6 mois ou plus.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Proposez-vous des services de maintenance ?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Oui, je propose des contrats de maintenance pour assurer la mise à jour, la sécurité et l'évolution de vos applications web après leur livraison.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<style>
/* Hero Section */
.hero-section-contact {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
}

.hero-section-contact::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff20" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,133.3C960,128,1056,96,1152,90.7C1248,85,1344,107,1392,117.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
    background-size: cover;
}

/* Cards */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
}

.icon-wrapper {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.contact-info:hover .icon-wrapper {
    background: rgba(0,0,0,0.1);
    transform: scale(1.1);
}

/* Form */
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

/* Map */
.map-placeholder {
    background: linear-gradient(45deg, #f8f9fa 25%, transparent 25%, transparent 75%, #f8f9fa 75%, #f8f9fa);
    background-size: 20px 20px;
    background-position: 0 0, 10px 10px;
}

/* Accordion */
.accordion-button:not(.collapsed) {
    background-color: #667eea;
    color: white;
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section-contact {
        padding: 3rem 0;
    }
    
    .display-4 {
        font-size: 2rem;
    }
    
    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
    }
}
</style>

<script>
// Formulaire de contact
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Simulation d'envoi
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Envoi en cours...';
    submitBtn.disabled = true;
    
    setTimeout(() => {
        submitBtn.innerHTML = '<i class="fas fa-check me-2"></i>Message envoyé !';
        submitBtn.classList.remove('btn-primary');
        submitBtn.classList.add('btn-success');
        
        // Réinitialiser le formulaire
        this.reset();
        
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.classList.remove('btn-success');
            submitBtn.classList.add('btn-primary');
            submitBtn.disabled = false;
        }, 3000);
    }, 2000);
});

// Animation des cartes au scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'all 0.6s ease';
    observer.observe(card);
});
</script>
@endsection