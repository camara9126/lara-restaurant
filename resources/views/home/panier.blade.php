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
        <!-- Navbar & Hero End -->
    </div>
        
        <!-- Menu Start -->
            <div class="container-xxl py-2 bg-dark hero-header mb-2">
                <div class="container text-center my-5 pt-2 pb-2">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Panier</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Panier</li>
                        </ol>
                    </nav>
                </div>
            </div>
             
                    @if(Cart::count() > 0)
                    <div class="container py-2">
                        <h1 class="">Votre panier</h1>
                        <div class="text-start mb-2">
                            <a href="{{route('home')}}" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left me-1"></i>
                            </a>
                        </div>
                        <div class="row g-2 g-sm-3 g-xl-4">
                            @if(Session::has('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ Session::get('success') }}
                                </div>
                            @elseif(Session::has('danger'))
                                <div class="alert alert-danger" role="alert">
                                    {{ Session::get('danger') }}
                                </div>
                            @endif
                            <div class="col-lg-8">
                                <!-- Cart Items -->
                                <div class="card d-flex flex-column">                                    
                                    <div class="card-body">
                                        <!-- 1er ligne-->
                                    @foreach(Cart::content() as $articles)
                                        <div class="row cart-item mb-2">
                                            <div class="col-md-5 col-5">
                                                <img src="{{asset('storage/'.$articles->model->image)}}" alt="{{$articles->model->nom}}" width="100" class="img-fluid rounded">
                                            </div>
                                            <div class="col-md-7 col-7">
                                                <p class="card-title m-0"><?= strtoupper($articles->name)?></p>
                                                <p class="text-muted m-0">Menu:
                                                     @foreach($menus as $menu)
                                                     @if($menu->id == $articles->model->menu_id)
                                                        <b>{{$menu->nom}}</b>
                                                    @endif
                                                    @endforeach
                                                    <!-- Prix plat -->
                                                    <p class="fw-bold mb-0">{{number_format($articles->price, 0, ',', ' ')}} FCFA&nbsp;({{$articles->options->model}})</p>
                                                </p>
                                            </div>
                                        </div>
                                        <!-- 2nd ligne-->
                                        <div class="row g-2 g-sm-3 g-xl-4">    
                                            <div class="col-md-6 col-6">
                                                <form action="{{route('panier.destroy', $articles->rowId)}}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn" >
                                                        <p class="text-primary"><i class ="bi bi-trash">&nbsp;Supprimer</i></p>
                                                    </button>
                                                </form>
                                            </div>
                                            <div class="col-md-6 col-6">
                                                <div class="input-group">
                                                    <a href="{{ route('panier.moins', $articles->rowId) }}" class="btn btn-primary btn-sm">+</a>
                                                    <span style="max-width:80px" id="qty-{{$articles->rowId}}" class="form-control text-center">{{$articles->qty}}</span>
                                                    <a href="{{ route('panier.plus', $articles->rowId) }}" class="btn btn-primary btn-sm">+</a>
                                                </div>
                                            </div>
                                            <!-- Total plat -->
                                            <p>Total plat : 
                                                <strong id="item-total-{{ $articles->rowId }}">
                                                    {{ number_format($articles->price * $articles->qty) }} FCFA
                                                </strong>
                                            </p>

                                            <hr>
                                        </div>
                                    @endforeach
                                    </div>
                                </div>
                                                                
                            </div>
                            <div class="col-lg-4">
                                <!-- Bouton whatsapp -->
                                <div class="card cart-summary">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-2 col-2">
                                               <a href="tel:+221785470838" target="_blank" class="btn btn-white mb-2 w-90 border" title="Appeler-Nous">
                                                <i class="bi bi-phone text-primary"></i>
                                            </a>
                                            </div>
                                            <div class="col-md-10 col-10">
                                                <a href="{{route('cart.whatsapp')}}" target="_blank" class="btn btn-primary mb-2 w-90" title="contact whatsapps"><i class="bi bi-whatsapp"></i>&nbsp;Commander ({{Cart::subtotal()}}&nbsp;FCFA)</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                        <h5 class="text-center">Votre panier est vide !</h5>
                    @endif
                    </div>
        <!-- Menu End -->
        
        
@include('partials.footer')
