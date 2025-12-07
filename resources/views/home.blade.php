@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="container py-5 text-center">
    <h1 class="gym-title-2">Anouar Gym</h1>



<div class="gym-hero">
    <div class="gym-content">
        <h2>Bienvenue à <strong>Anouar Gym</strong></h2>

        <p>
            Votre espace dédié au bien-être, à la performance et à la transformation physique.
            Découvrez une salle de sport moderne équipée des dernières machines, des coachs qualifiés à votre écoute,
            et un environnement motivant pour atteindre vos objectifs.
        </p>

        <p>
            Notre salle propose également des espaces séparés <strong>Hommes</strong> et <strong>Femmes</strong>,
            afin de garantir confort, intimité et tranquillité pour tous. <br>
            <strong>La salle n’est pas mixte.</strong>
        </p>

        <h4>Nos activités</h4>

        <ul class="gym-list">
            <li><i class="fas fa-dumbbell"></i> Musculation & Cardio</li>
            <li><i class="fas fa-user-check"></i> Coaching personnalisé</li>
            <li><i class="fas fa-clipboard-check"></i> Programmes sur mesure</li>
            <li><i class="fas fa-chart-line"></i> Suivi de progression</li>
            <li><i class="fas fa-people-group"></i> Cours collectifs</li>
        </ul>

        <p><strong>Votre transformation commence aujourd’hui.</strong></p>
    </div>
</div>




    <h2 class="gym-title-2">Nos Offres</h2>
    <div class="row g-4 justify-content-center">
        @foreach($offres->where('duree_mois', '1')->take(3) as $offre)

        <div class="col-12 col-sm-6 col-md-4">
            <a href="{{ route('offres.show', $offre) }}" class="text-decoration-none text-dark">
                <div class="card shadow-lg border-0 h-100 hover-shadow position-relative">
                    <div class="genre-badge position-absolute top-0 start-0 m-2 px-2 py-1 rounded text-white fw-bold"
                             style="background-color: {{ $offre->genre == 'homme' ? '#0d6efd' : '#dc3545' }}; font-size:0.8rem;">
                            {{ $offre->genre == 'homme' ? 'Homme' : 'Femme' }}
                        </div>
                    <div class="card-body text-center pt-5">
                        <h4 class="card-title fw-bold mt-3">{{ $offre->titre }}</h4>
                        <p class="card-text text-muted">{{ $offre->description }}</p>
                        <p class="text-primary fw-bold">Prix: {{ $offre->prix }} DH / {{ $offre->duree_mois }} mois</p>
                        <p class="text-success fw-bold">Prix Tapis Roulant: {{ $offre->prix_tapis_roulant ?? 0 }} DH</p>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <div class="mt-4">
        <a href="{{ route('offres.index') }}" class="btn btn-primary btn-lg shadow">Voir plus d'offres</a>
    </div>
</div>
    <h2 class="gym-title-2 text-center">Nos Compétitions</h2>
    
<div class="container py-5">
    @if($competitions->isEmpty())
        <p class="text-center text-muted fs-5">Aucune compétition maintenant .</p>
    @else
        <div class="row g-4 justify-content-center">
            @foreach($competitions->take(6) as $competition)
                <div class="col-12 col-sm-6 col-md-4">
                    <a href="{{ route('competitions.show', $competition) }}" class="text-decoration-none text-dark">
                        <div class="card shadow-lg border-0 h-100 hover-shadow position-relative">

                            {{-- Badge Homme fixe --}}
                            <div class="genre-badge position-absolute top-0 start-0 m-2 px-2 py-1 rounded text-white fw-bold"
                                 style="background-color: #0d6efd; font-size:0.8rem;">
                                Homme
                            </div>

                            {{-- Badge Status --}}
                            <div class="status-badge position-absolute top-0 end-0 m-2 px-2 py-1 rounded text-white fw-bold"
                                 style="background-color: {{ $competition->status == 'active' ? '#28a745' : '#dc3545' }}; font-size:0.8rem;">
                                {{ ucfirst($competition->status) }}
                            </div>

                            {{-- Image --}}
                            @if($competition->image)
                                <img src="{{ $competition->image }}" alt="{{ $competition->title }}"
                                     class="card-img-top" style="height:200px; object-fit:cover;">
                            @endif

                            <div class="card-body text-center pt-3">
                                <h4 class="card-title fw-bold mt-3">{{ $competition->title }}</h4>
                                <p class="card-text text-muted">{{ $competition->description }}</p>
                                <p ><strong>Date:</strong> {{ \Carbon\Carbon::parse($competition->date)->format('d/m/Y') }}</p>
                                <p ><strong>Lieu:</strong> {{ $competition->location ?? 'À définir' }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>


            <div class="text-center mt-4">
                <a href="{{ route('competitions.index') }}" class="btn btn-primary btn-lg shadow">Voir plus de compétitions </a>
            </div>
       
    @endif
</div>




<x-gallery :imagesfemme="$imagesfemme" :images="$images" />

<a href="https://wa.me/212656191714?text=أريد%20الحصول%20على%20مزيد%20من%20المعلومات%20حول%20الصالة%20الرياضية%20😊" class="whatsapp-float text-decoration-none" target="_blank">
    <i class="bi bi-whatsapp "></i> Salut 😛
</a>

<footer class="footer-custom mt-5 p-4 p-md-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-6">
                <h3 class="fw-bold mb-3 text-primary">Contact Infos:</h3>
                <div class="colors-line mb-3">
                    <span class="c-red"></span><span class="c-yellow"></span><span class="c-black"></span>
                </div>
                <p>
                    En face du Café Flamingo (الطبيب ديال الولادة)<br>
                    Ouled Hammou, Ouled Teyeb<br>
                    Fès, 30000<br> Maroc
                </p>

                <h5 class="fw-bold text-primary">Adresses Emails</h5>
                <p>anouargym2@gmail.com<br>
                    anouartitouani80@gmail.com</p>

                <h5 class="fw-bold text-primary">Téléphone</h5>
                
                    <p>+212 656-191714<br>
                    +212 660-266335
                </p>

                <h5 class="fw-bold text-primary">Suivez-nous</h5>
                <div class="d-flex gap-3">
                    <a href="https://www.instagram.com/anouar.gym2?igsh=MTczYm5xOTZjcnY5OA%3D%3D&utm_source=qr" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.facebook.com/share/1ATNTg7pcN/?mibextid=wwXIfr" target="_blank" class="social-icon"><i class="fab fa-facebook"></i></a>
                    <a href="https://www.tiktok.com/@anouar.gym?_r=1&_t=ZS-91lAHR1ZNvJ" target="_blank" class="social-icon"><i class="fab fa-tiktok"></i></a>

                </div>
            </div>

            <div class="col-12 col-md-6">
                <h3 class="fw-bold mb-3 text-primary">Localisation</h3>
                <div class="colors-line mb-3">
                    <span class="c-red"></span><span class="c-yellow"></span><span class="c-black"></span>
                </div>
                <div class="map-container">
               <iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d609.1216725774735!2d-4.995131137631428!3d33.962829245216916!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sfr!2sma!4v1764427341005!5m2!1sfr!2sma" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                </div>
        </div>
    </div>
</footer>

<style>
    .whatsapp-float {
        position: fixed;
        right: 20px;
        bottom: 20px;
        background: #25D366;
        color: #fff;
        padding: 12px 20px;
        border-radius: 40px;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
        z-index: 9999;
        transition: 0.3s ease;
    }

    @media (max-width: 576px) {
        .whatsapp-float {
            padding: 10px 15px;
            font-size: 1rem;
            right: 10px;
            bottom: 10px;
        }
    }

    .hover-shadow:hover { transform: scale(1.03); }

    .genre-badge { background: #0d6efd; font-size: 0.8rem; }

    .footer-custom { background: #F3F6FC; border-radius: 20px 20px 0 0; }

    .colors-line span { width: 40px; height: 6px; display: inline-block; border-radius: 4px; }
    .c-red { background: rgba(18, 74, 137, 1); }
    .c-yellow { background: #FFCC00; }
    .c-black { background: #000; }

    .social-icon {
        background: #fbe7e7;
        padding: 10px 15px;
        border-radius: 12px;
        font-size: 1.4rem;
        color: rgba(18, 74, 137, 1);
        transition: 0.3s;
    }
    .social-icon:hover { transform: scale(1.1); }
    .map-container {
    position: relative;
    width: 100%;
    padding-bottom: 56.25%; /* ratio 16:9 */
    height: 0;
    overflow: hidden;
    border-radius: 10px;
}

.map-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: 0;
}
.gym-hero {
    background: url('/storage/members/istockphoto-1303065420-612x612.webp') center/cover no-repeat;
    padding: 60px 20px;
    border-radius: 20px;
    position: relative;
    overflow: hidden;
}


.gym-hero::after {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.55); /* VRAI effet sombre */
    z-index: 1;
}


.gym-content {
    position: relative;
    color: #ffffffff;
    max-width: 700px;
    z-index: 2;
}

.gym-content h2 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.gym-content p {
    line-height: 1.8;
    font-size: 1.1rem;
    margin-bottom: 20px;
}

.gym-list {
    list-style: none;
    padding: 0;
    margin: 20px 0;
}

.gym-list li {
    margin-bottom: 12px;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
}

.gym-list li i {
    font-size: 1.3rem;
    margin-right: 10px;
    color: #ffdd57;
}
.gym-title-2 {
    font-size: 3rem;
    font-weight: 700;
    color: #124A89;
    letter-spacing: 1px;
    
    padding-left: 15px;
}


</style>
@endsection
