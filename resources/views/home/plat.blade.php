<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="crsf-token" content="{{ csrf_token() }}">
    <title>O'Food - Restaurant Traiteur</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">  
    <meta name="theme-color" content="#ff9d1b">
    <meta name="google-site-verification" content="Xwx1kjHgpd3Q2cyQyA7s-5_MuTO_d0QpTQtblZtgL08" />

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Pacifico&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Boutton Reservation -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <!-- Icon Image -->
     <link rel="shortcut icon" href="{{asset('assets/img/new-logo.png')}}"/>

    <!-- Manifest -->
     <link rel="manifest" href="/manifest.json">
     <meta name="theme-color" content="#ff9d1b">
</head>

<body>
       
<div class="container-xxl bg-white p-0">
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Chargement...</span>
        </div>
    </div>
    <!-- Spinner End -->
            
           

    <!-- Navbar & Hero Start -->
    <div class="container-xxl position-relative p-0">
        
        <nav class="navbar navbar-expand-lg navbar-white bg-white px-4 px-lg-5 py-3 py-lg-0">
            <a href="{{route('home')}}" class="navbar-brand p-0">
                    <img src="{{asset('assets/img/new-logo.png')}}" width="80" alt="Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>&nbsp;
                <a href="{{route('panier.index')}}" class="">
                    <i class="fa fa-shopping-cart text-primary"><sup><b class="text-dark">{{Cart::count()}}</b></sup></i>&nbsp;
                </a>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0 pe-4">
                    <a href="{{route('home')}}" class="nav-item nav-link active">Accueil</a>
                    <a href="{{route('menu')}}" class="nav-item nav-link active">Nos Menus</a>
                    <a href="{{route('contact')}}" class="nav-item nav-link active">Contact</a>
                </div>                       
                @auth
                    <a href="{{route('dhome')}}" class="btn btn-success py-1 px-2">
                        <i class="fas fa-user"></i>
                    </a>
                @endauth
            </div>
            </div>
            
        </nav>   
    </div>
        <!-- Navbar & Hero End -->
        
    <!-- Reservation Start -->
        <div class="container-xl py-2 bg-dark hero-header mb-1">
                <div class="container text-center my-2 pt-2 pb-1">
                    <h1 class="display-3 text-white mb-0 animated slideInDown">
                        Menu
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Menu</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        @if(Session::has('success'))
                <div class="alert alert-success" role="alert">
                    {{ Session::get('success') }}
                </div>
            @elseif(Session::has('danger'))
                <div class="alert alert-danger" role="alert">
                    {{ Session::get('danger') }}
                </div>
            @endif
        <div class="container wow fadeInUp" data-wow-delay="0.1s">
            <div class="row g-2 g-sm-3 g-xl-4">
                @if($articles->count() > 0)
                @foreach($articles as $article)
                    <div class="col-md-6 col-4 mb-0 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="card profile-card w-100">
                            <div class="card-body text-center">
                                <!-- Detail Button -->
                               <a type="button" class="" style="color: #030b51;" data-bs-toggle="modal" data-bs-target="#productModal" data-id="{{ $article->id }}" data-image="{{ asset('storage/'.$article->image) }}" data-name="{{ $article->nom }}" data-description="{{ $article->description }}" data-price="{{ $article->prix }}" data-price2="{{ $article->prix2 }}" data-price3="{{ $article->prix3 }}">
                                    <img src="{{asset('storage/'.$article->image)}}" width="80" alt="User Profile" class="rounded-circle profile-img mb-3">
                               </a>
                               <a type="button" class="" style="color: #030b51;" data-bs-toggle="modal" data-bs-target="#productModal" data-id="{{ $article->id }}" data-image="{{ asset('storage/'.$article->image) }}" data-name="{{ $article->nom }}" data-description="{{ $article->description }}" data-price="{{ $article->prix }}" data-price2="{{ $article->prix2 }}" data-price3="{{ $article->prix3 }}">
                                    <b class="card-title mb-0" style="color: #030b51;">{{$article->nom}}</b>
                               </a>
                               
                            </div>
                        </div>
                    </div>
                @endforeach
                @else
                    <h5 class="text-center">Plat  Indisponible</h5>
                @endif
            </div>
        </div>

        <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="productModalLabel">Produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body">
                    <h3 class="title fw-bold mb-2"></h3>

                    <!-- Image du produit -->
                    <div class="col-12" style="align-items: center;">
                        <div class="d-flex justify-content-center">
                        <img id="image" src="image" class="image" style="align-items: center;" width="300" alt="Image produit">
                        </div>
                        <div class="text-center">
                            <span class="badge bg-success mb-2">Disponible</span>
                        </div>
                        <div class="text-center mb-2">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-half text-warning"></i>
                            <small class="text-muted">(4.5)</small>
                        </div>
                    </div>
                    <h5 class="mt-4"><i class="bi bi-card-text"></i>Description</h5>
                    <p class="description"></p>

                     <form action="{{route('panier.store')}}" method="post">
                        @csrf
                        <input type="hidden" name="id" id="article_id">
                            
                        <h4 class="price fw-bold text-primary mb-3"></h4>

                    <div class="d-grid gap-2 d-md-flex mt-4">
                        <button class="btn btn-primary flex-fill">
                            <i class="bi bi-cart-plus"></i> Ajouter
                        </button>
                        <a type="button" href="https://wa.me/221785470838" target="_blank" class="btn btn-success border" title="Appeler-Nous">
                            <i class="bi bi-whatsapp"> Contacter-Nous</i>
                        </a>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>

                </div>
            </div>
        </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('productModal');

    modal.addEventListener('show.bs.modal', function (event) {

        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const image = button.getAttribute('data-image');
        const description = button.getAttribute('data-description');
        const price = button.getAttribute('data-price');
        const price2 = button.getAttribute('data-price2');
        const price3 = button.getAttribute('data-price3');

        modal.querySelector('#article_id').value = id;
        modal.querySelector('.modal-title').textContent = name;
        modal.querySelector('.modal-body .image').src = image;
        modal.querySelector('.modal-body .title').textContent = name;
        modal.querySelector('.modal-body .description').textContent = description;
        modal.querySelector('.modal-body .price').textContent = price + ' FCFA';
        modal.querySelector('.modal-body .price2').textContent = price2 + ' FCFA';
        modal.querySelector('.modal-body .price3').textContent = price3 + ' FCFA';
    });

});
</script>

 @include('partials.footer')
