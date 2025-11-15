@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-white text-center py-5 mb-5">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-12">
                <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown">
                    Bienvenue sur Mon Portfolio
                </h1>
                <p class="lead mb-4 animate__animated animate__fadeInUp">
                    Développeur passionné créant des applications web modernes et innovantes
                </p>
                <div class="hero-buttons animate__animated animate__fadeInUp">
                    <a href="/projects" class="btn btn-warning btn-lg me-3 mb-3 mb-lg-0">
                        <i class="fas fa-project-diagram me-2"></i> Voir mes projets
                    </a>
                    <a href="/contact" class="btn btn-outline-light btn-lg mb-3 mb-lg-0">
                        <i class="fas fa-envelope me-2"></i> Me contacter
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="display-5 fw-bold mb-4">À propos de moi</h2>
                <p class="lead mb-3">
                    Bonjour ! Je suis Souleymane Diallo, développeur web passionné avec une expertise dans les technologies modernes.
                </p>
                <p class="mb-4">
                    Je me spécialise dans la création d'applications web robustes et élégantes en utilisant Laravel, JavaScript, et diverses technologies frontend. Mon objectif est de transformer vos idées en réalité numérique.
                </p>
                <div class="skills mb-4">
                    <span class="badge bg-primary me-2 mb-2">Laravel</span>
                    <span class="badge bg-info me-2 mb-2">JavaScript</span>
                    <span class="badge bg-success me-2 mb-2">Bootstrap</span>
                    <span class="badge bg-warning me-2 mb-2">MySQL</span>
                    <span class="badge bg-danger me-2 mb-2">React</span>
                </div>
                <a href="/contact" class="btn btn-primary">
                    <i class="fas fa-user me-2"></i> En savoir plus
                </a>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <i class="fas fa-code fa-10x text-primary opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center display-5 fw-bold mb-5">Mes Services</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-laptop-code fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Développement Web</h4>
                        <p class="card-text">
                            Création d'applications web complètes et responsives avec les dernières technologies.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-mobile-alt fa-3x text-success"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Applications Mobiles</h4>
                        <p class="card-text">
                            Développement d'applications mobiles modernes et performantes pour iOS et Android.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <div class="card-body text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-palette fa-3x text-warning"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Design UI/UX</h4>
                        <p class="card-text">
                            Design d'interfaces utilisateur modernes et expérience utilisateur optimale.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-primary mb-2">50+</h3>
                    <p class="text-muted">Projets réalisés</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-success mb-2">30+</h3>
                    <p class="text-muted">Clients satisfaits</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-warning mb-2">5+</h3>
                    <p class="text-muted">Années d'expérience</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-danger mb-2">15+</h3>
                    <p class="text-muted">Technologies maîtrisées</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-4">Prêt à démarrer votre projet ?</h2>
        <p class="lead mb-4">
            Discutons de vos idées et transformons-les en réalité numérique
        </p>
        <a href="/contact" class="btn btn-warning btn-lg">
            <i class="fas fa-paper-plane me-2"></i> Me contacter maintenant
        </a>
    </div>
</section>
@endsection

@section('scripts')
<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff20" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,133.3C960,128,1056,96,1152,90.7C1248,85,1344,107,1392,117.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
    background-size: cover;
}

.min-vh-100 {
    min-height: 100vh !important;
}

/* Cards */
.hover-card {
    transition: all 0.3s ease;
}

.hover-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
}

.icon-wrapper {
    width: 80px;
    height: 80px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.hover-card:hover .icon-wrapper {
    background: rgba(0,0,0,0.1);
    transform: scale(1.1);
}

/* Stats */
.stat-item {
    transition: all 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-5px);
}

/* Animations */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate__fadeInDown {
    animation: fadeInDown 1s ease-out;
}

.animate__fadeInUp {
    animation: fadeInUp 1s ease-out;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section {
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
// Smooth scroll pour les liens
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Animation des stats au scroll
const observerOptions = {
    threshold: 0.5,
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

document.querySelectorAll('.stat-item').forEach(item => {
    item.style.opacity = '0';
    item.style.transform = 'translateY(20px)';
    item.style.transition = 'all 0.6s ease';
    observer.observe(item);
});
</script>
@endsection

    