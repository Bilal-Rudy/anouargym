@props(['images' => [], 'imagesfemme' => []])


<section class="gallery py-5">
    <div class="container">
        <h2 class="gym-title-2 text-center">Gallery</h2>
        <h4 class="text-primary fw-bold p-2 m-2 px-4 bg-white rounded shadow">
    Salle Des Hommes
</h4>

        <div class="gallery-grid">
            @foreach ($images as $index => $image)
                <div class="gallery-item">
                    <img src="{{ $image }}" alt="Gallery Image {{ $index + 1 }}">
                </div>
            @endforeach
        </div>
        <h4 class="text-primary fw-bold p-2 m-2 px-4 bg-white rounded shadow">
    Salle Des Femmes
</h4>

        <div class="gallery-grid">
            @foreach ($imagesfemme as $index => $img)
                <div class="gallery-item">
                    <img src="{{ $img }}" alt="Gallery Image {{ $index + 1 }}">
                </div>
            @endforeach
        </div>
    </div>
    <style>
 .gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 10px;
}

.gallery-item {
    position: relative;
    width: 100%;
    padding-top: 100%; /* مربع */
    overflow: hidden;
    border-radius: 10px;
}

.gallery-item img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover; /* باش يبقاو مربّعين */
    transition: transform 0.3s ease-in-out;
}

.gallery-item:hover img {
    transform: scale(1.05);
}
.gym-title-2 {
    font-size: 3rem;
    font-weight: 700;
    color: #124A89;
    letter-spacing: 1px;
    
    padding-left: 15px;
}


</style>
</section>
