<!-- Favicons -->
<link href="{{ asset('asset/img/LogoPL.png')}}" rel="icon">
<link href="{{ asset('asset/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

<!-- Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<!-- Vendor CSS Files -->
<link href="{{ asset('asset/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
<link href="{{ asset('asset/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
<link href="{{ asset('asset/vendor/aos/aos.css')}}" rel="stylesheet">
<link href="{{ asset('asset/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">
<link href="{{ asset('asset/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">

<!-- Main CSS File -->
<link href="{{ asset('asset/css/main.css')}}" rel="stylesheet">

<style>
   .image-square {
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        transition: transform 0.3s ease-in-out;
    }

    .image-square img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.3s ease-in-out;
    }

    .custom-card:hover .image-square img {
        transform: scale(1.05);
    }

    .custom-card {
        border-radius: 12px;
        transition: transform 0.2s ease-in-out;
    }

    .custom-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }



</style>