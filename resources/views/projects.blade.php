@extends('layouts.app')

@section('title', 'Mes projets')


@section('content')
    <div class="container py-5">
        <h1 class="text-center mb-5">Listes des Projets</h1>
        
        <!-- Projets Web -->
        <section class="mb-5">
            <h2 class="mb-4 text-primary">
                <i class="fas fa-globe me-2"></i>Projets Web
            </h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 project-card">
                        <img src="https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?w=400&h=250&fit=crop" class="card-img-top" alt="E-commerce Platform">
                        <div class="card-body">
                            <h5 class="card-title">E-Commerce Platform</h5>
                            <p class="card-text">Plateforme de vente en ligne moderne avec panier, paiement et gestion des stocks.</p>
                            <div class="mb-3">
                                <span class="badge bg-primary me-2">Laravel</span>
                                <span class="badge bg-success me-2">Vue.js</span>
                                <span class="badge bg-info">MySQL</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i> Voir
                                </a>
                                <a href="#" class="btn btn-outline-dark btn-sm">
                                    <i class="fab fa-github me-1"></i> Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 project-card">
                        <img src="https://images.unsplash.com/photo-1559028006-448665bd7c7f?w=400&h=250&fit=crop" class="card-img-top" alt="Social Network">
                        <div class="card-body">
                            <h5 class="card-title">Social Network</h5>
                            <p class="card-text">Réseau social avec messagerie instantanée, publications et système d'amis.</p>
                            <div class="mb-3">
                                <span class="badge bg-primary me-2">React</span>
                                <span class="badge bg-success me-2">Node.js</span>
                                <span class="badge bg-warning">MongoDB</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i> Voir
                                </a>
                                <a href="#" class="btn btn-outline-dark btn-sm">
                                    <i class="fab fa-github me-1"></i> Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 project-card">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400&h=250&fit=crop" class="card-img-top" alt="Blog Platform">
                        <div class="card-body">
                            <h5 class="card-title">Blog Platform</h5>
                            <p class="card-text">Plateforme de blogging avec éditeur riche, commentaires et gestion des catégories.</p>
                            <div class="mb-3">
                                <span class="badge bg-primary me-2">Laravel</span>
                                <span class="badge bg-info me-2">Bootstrap</span>
                                <span class="badge bg-danger">Redis</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i> Voir
                                </a>
                                <a href="#" class="btn btn-outline-dark btn-sm">
                                    <i class="fab fa-github me-1"></i> Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Projets IA -->
        <section>
            <h2 class="mb-4 text-success">
                <i class="fas fa-brain me-2"></i>Projets Intelligence Artificielle
            </h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 project-card">
                        <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?w=400&h=250&fit=crop" class="card-img-top" alt="Chatbot IA">
                        <div class="card-body">
                            <h5 class="card-title">Chatbot Intelligent</h5>
                            <p class="card-text">Assistant virtuel avec NLP pour service client et support automatisé.</p>
                            <div class="mb-3">
                                <span class="badge bg-primary me-2">Python</span>
                                <span class="badge bg-success me-2">TensorFlow</span>
                                <span class="badge bg-info">NLP</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i> Voir
                                </a>
                                <a href="#" class="btn btn-outline-dark btn-sm">
                                    <i class="fab fa-github me-1"></i> Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 project-card">
                        <img src="https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=400&h=250&fit=crop" class="card-img-top" alt="Image Recognition">
                        <div class="card-body">
                            <h5 class="card-title">Reconnaissance d'Images</h5>
                            <p class="card-text">Système de classification d'images avec deep learning pour objets et visages.</p>
                            <div class="mb-3">
                                <span class="badge bg-warning me-2">PyTorch</span>
                                <span class="badge bg-danger me-2">CNN</span>
                                <span class="badge bg-primary">OpenCV</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i> Voir
                                </a>
                                <a href="#" class="btn btn-outline-dark btn-sm">
                                    <i class="fab fa-github me-1"></i> Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 project-card">
                        <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=400&h=250&fit=crop" class="card-img-top" alt="Predictive Analytics">
                        <div class="card-body">
                            <h5 class="card-title">Analyse Prédictive</h5>
                            <p class="card-text">Modèle de machine learning pour prévisions de ventes et tendances du marché.</p>
                            <div class="mb-3">
                                <span class="badge bg-success me-2">Scikit-learn</span>
                                <span class="badge bg-primary me-2">Pandas</span>
                                <span class="badge bg-info">Jupyter</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i> Voir
                                </a>
                                <a href="#" class="btn btn-outline-dark btn-sm">
                                    <i class="fab fa-github me-1"></i> Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    
    <style>
        .project-card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .project-card .card-img-top {
            height: 250px;
            object-fit: cover;
        }
        
        .badge {
            font-size: 0.75rem;
        }
        
        section h2 {
            border-bottom: 3px solid;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        
        .text-primary {
            border-color: #0d6efd !important;
        }
        
        .text-success {
            border-color: #198754 !important;
        }
    </style>
@endsection
