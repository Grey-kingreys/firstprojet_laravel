<!-- Footer -->
<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <!-- À propos -->
            <div class="col-md-4 mb-4">
                <h5 class="text-uppercase mb-3">À propos</h5>
                <p class="text-white-50">
                    Développeur passionné par la création d'applications web modernes et innovantes. 
                    Spécialisé en Laravel, JavaScript et nouvelles technologies.
                </p>
            </div>
            
            <!-- Liens rapides -->
            <div class="col-md-4 mb-4">
                <h5 class="text-uppercase mb-3">Liens rapides</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="/" class="text-white-50 text-decoration-none">
                            <i class="fas fa-home me-2"></i>Accueil
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="/projects" class="text-white-50 text-decoration-none">
                            <i class="fas fa-project-diagram me-2"></i>Projets
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="/contact" class="text-white-50 text-decoration-none">
                            <i class="fas fa-envelope me-2"></i>Contact
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="/about" class="text-white-50 text-decoration-none">
                            <i class="fas fa-user me-2"></i>À propos
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Contact -->
            <div class="col-md-4 mb-4">
                <h5 class="text-uppercase mb-3">Contact</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        <span class="text-white-50">contact@souleymane.com</span>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone me-2"></i>
                        <span class="text-white-50">+224 624 81 59 98</span>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <span class="text-white-50">Conakry, Guinée</span>
                    </li>
                </ul>
                
                <!-- Réseaux sociaux -->
                <div class="mt-3">
                    <a href="#" class="text-white me-3">
                        <i class="fab fa-linkedin fa-lg"></i>
                    </a>
                    <a href="#" class="text-white me-3">
                        <i class="fab fa-github fa-lg"></i>
                    </a>
                    <a href="#" class="text-white me-3">
                        <i class="fab fa-twitter fa-lg"></i>
                    </a>
                    <a href="#" class="text-white">
                        <i class="fab fa-instagram fa-lg"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <hr class="bg-white-50 my-4">
        
        <!-- Copyright -->
        <div class="text-center">
            <p class="mb-0 text-white-50">
                2025 Souleymane Diallo. Tous droits réservés.
            </p>
        </div>
    </div>
</footer>

<!-- Styles additionnels pour le footer -->
<style>
footer {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%) !important;
    box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
}

footer h5 {
    color: #ffc107;
    font-weight: 600;
    margin-bottom: 1.5rem;
}

footer a {
    transition: all 0.3s ease;
    position: relative;
}

footer a:hover {
    color: #ffc107 !important;
    transform: translateX(5px);
}

footer a::before {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: #ffc107;
    transition: width 0.3s ease;
}

footer a:hover::before {
    width: 100%;
}

footer .social-links a {
    display: inline-block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    text-align: center;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    transition: all 0.3s ease;
}

footer .social-links a:hover {
    background: #ffc107;
    color: #1a1a2e !important;
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(255,193,7,0.3);
}

/* Animation d'entrée */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

footer {
    animation: fadeInUp 0.8s ease-out;
}

/* Responsive */
@media (max-width: 768px) {
    footer .col-md-4 {
        margin-bottom: 2rem;
    }
    
    footer .text-center {
        text-align: left !important;
    }
}
</style>