<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - MUSICS</title>
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/music.css') }}">
    

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

@include('include.header')

<div class="container">
    <!-- Main Content -->
    <div class="main-content">

        <!-- Hero Section -->
        <div class="hero-section">
            <div class="hero-image">
                <img src="{{ asset('img/banner1.png') }}" alt="Singer">
            </div>
            <div class="hero-content">
                <h1 class="hero-title"> TUNE IN</h1>
                <h2 class="hero-subtitle">Record Breaking Albums!</h2>
                <p class="hero-description">
                    Dream your moments with Softex Music, One More Of A Stranger, Endless Things, The Heartbeat Stops, Softex Music, and many more...
                </p>
                <div class="hero-buttons">
                    <button class="hero-btn listen-btn">Listen Now</button>
                    <button class="hero-btn queue-btn">Add To Queue</button>
                </div>
            </div>
        </div>
<div class="search-section">
    <div class="search-container">
        <input type="text" class="search-input" placeholder="Search all musics..." id="searchInput">
        <button class="search-btn" onclick="searchProducts()"><i class="fa fa-search"></i></button>
    </div>
</div>

<!-- Filters -->
<div class="filter-section">
<div class="subcategory-buttons">
    <button class="sub-btn active" data-id="all">All Categories</button>

    @if($category && $category->subcategories->count())
        @foreach($category->subcategories as $sub)
            <button class="sub-btn" data-id="{{ $sub->id }}">{{ $sub->name }}</button>
        @endforeach
    @endif
</div>
</div>

        <!-- Recently Uploaded -->
        <div class="recently-played">
            <div class="section-header">
                <h3 class="section-title">Recently Uploaded</h3>
                
            </div>

            <div class="musics-grid" id="albumsGrid">
                @foreach ($musics as $music)
                    <div class="music-card"
     data-file="{{ asset($music->file_path) }}"
     data-title="{{ $music->title }}"
     data-artist="{{ $music->type }}"
     data-subcategory-id="{{ $music->subcategory_id ?? 'all' }}"
     data-thumbnail="{{ asset($music->thumbnail ?? 'img/default_album.jpg') }}">

                        <div class="music-image">
                            <img src="{{ asset($music->thumbnail ?? '/img/default_album.jpg') }}" alt="{{ $music->title }}">
                            <div class="music-overlay">
                                <form action="{{ route('cart.add', $music->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="download-btn">Add to Cart</button>
                                </form>
                            </div>
                        </div>

                        <div class="music-info">
                            <h3 class="music-title">{{ $music->title }}</h3>
                            <span class="music-price">{{ $music->price }}</span>
                            <p class="music-description">{{ $music->type }}</p>
                            <button class="play-now-btn play-btn-album">Play Now</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        

    </div>
    <!-- Weekly Top 15 -->
        <section class="weekly-top">
            <h2>Weekly Top 15</h2>
            <div class="top-tracks-grid">
                @foreach ($musics->take(15) as $index => $music)
                    <div class="track-item" data-file="{{ asset($music->file_path) }}">
                        <span class="track-number">{{ sprintf('%02d', $index + 1) }}</span>
                        <img src="{{ asset($music->thumbnail ?? 'img/default_album.jpg') }}" alt="{{ $music->title }}" class="track-image">
                        <div class="track-info">
                            <h4>{{ $music->title }}</h4>
                            <p>{{ $music->type }}</p>
                        </div>
                        
                        <button class="play-now-btn play-btn-album">Play Now</button>
                    </div>
                @endforeach
            </div>
        </section>
</div>
</div>

<!-- Music Player -->
<div class="music-player">
    <button id="togglePlayerBtn" class="toggle-btn">
        <i id="chevronIcon" class="fas fa-chevron-up"></i>
    </button>

    <div class="current-song">
        <div class="current-album">
            <img id="playerThumbnail" src="{{ asset('img/default_album.jpg') }}" alt="Current Song">
        </div>
        <div class="song-info">
            <h4 id="playerTitle">Select a Song</h4>
            <p id="playerArtist">Music</p>
        </div>
    </div>

    <div class="player-controls">
        <div class="control-buttons">
            <button id="prevBtn" class="control-btn"><i class="fas fa-step-backward"></i></button>
            <button id="playPauseBtn" class="control-btn play-btn"><i class="fas fa-play"></i></button>
            <button id="nextBtn" class="control-btn"><i class="fas fa-step-forward"></i></button>
        </div>
        <audio id="audioPlayer"></audio>

        <div class="progress-container">
            <span id="currentTime">0:00</span>
            <input type="range" id="progressBar" value="0" min="0" max="100">
            <span id="duration">0:00</span>
        </div>
    </div>

    <div class="player-actions">
        <button class="action-btn"><i class="fas fa-volume-up"></i></button>
        <button class="action-btn"><i class="fas fa-random"></i></button>
        <button class="action-btn"><i class="fas fa-redo"></i></button>
        <button class="action-btn">Quality <i class="fas fa-chevron-down"></i></button>
        
           @foreach($musics as $music)
<div class="music-card" 
     data-file="{{ asset($music->file_path) }}" 
     data-title="{{ $music->title }}" 
     data-artist="{{ $music->artist ?? '' }}" 
     data-thumbnail="{{ asset($music->thumbnail ?? 'img/default_album.jpg') }}">
     
    <h4>{{ $music->title }}</h4>
    <p>{{ $music->artist ?? '' }}</p>

    <form action="{{ route('cart.add', $music->id) }}" method="POST">
        @csrf
        <button type="submit" class="queue-btn-player">Add</button>
    </form>

</div>
@endforeach

            
        
    </div>
</div>

@include('include.footer')


<script>
let currentIndex = 0;
let musics = Array.from(document.querySelectorAll('.music-card'));
let topTracks = Array.from(document.querySelectorAll('.track-item'));
let audio = document.getElementById('audioPlayer');
let playerTitle = document.getElementById('playerTitle');
let playerArtist = document.getElementById('playerArtist');
let playerThumbnail = document.getElementById('playerThumbnail');
let playPauseBtn = document.getElementById('playPauseBtn');
let progressBar = document.getElementById('progressBar');
let currentTimeEl = document.getElementById('currentTime');
let durationEl = document.getElementById('duration');

let volumeBtn = document.querySelector('.fa-volume-up');
let shuffleBtn = document.querySelector('.fa-random');
let repeatBtn = document.querySelector('.fa-redo');


let isShuffled = false;
let isRepeated = false;
let queue = [];

// Play specific music
// Play specific music for 15–20 seconds
function playMusic(index) {
    let music = musics[index];
    let file = music.dataset.file;
    if (!file) return alert("Audio file not found!");

    audio.src = file;
    audio.currentTime = 0; // start from beginning
    audio.play();

    playerTitle.textContent = music.dataset.title;
    playerArtist.textContent = music.dataset.artist;
    playerThumbnail.src = music.dataset.thumbnail;
    playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
    currentIndex = index;

    // Stop after 15 seconds
    setTimeout(() => {
        audio.pause();
        audio.currentTime = 0;
        playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
    }, 15000); // 15000 ms = 15 seconds
}


// Album card play button
musics.forEach((music, index) => {
    let btn = music.querySelector('.play-btn-album');
    if(btn){
        btn.addEventListener('click', () => playMusic(index));
    }
});

// Play/Pause main button
playPauseBtn.addEventListener('click', () => {
    if(audio.paused){
        audio.play();
        playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
    } else {
        audio.pause();
        playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
    }
});

// Next & Previous
document.getElementById('nextBtn').addEventListener('click', () => nextSong());
document.getElementById('prevBtn').addEventListener('click', () => prevSong());

function nextSong() {
    if(isShuffled){
        currentIndex = Math.floor(Math.random() * musics.length);
    } else {
        currentIndex = (currentIndex + 1) % musics.length;
    }
    playMusic(currentIndex);
}

function prevSong() {
    currentIndex = (currentIndex - 1 + musics.length) % musics.length;
    playMusic(currentIndex);
}

// Auto next song
audio.addEventListener('ended', () => {
    if(isRepeated){
        audio.currentTime = 0;
        audio.play();
    } else {
        nextSong();
    }
});

// Progress bar update
audio.addEventListener('timeupdate', () => {
    let progress = (audio.currentTime / audio.duration) * 100;
    progressBar.value = progress || 0;

    let currentMin = Math.floor(audio.currentTime / 60);
    let currentSec = Math.floor(audio.currentTime % 60);
    let durationMin = Math.floor(audio.duration / 60);
    let durationSec = Math.floor(audio.duration % 60);

    currentTimeEl.textContent = `${currentMin}:${currentSec < 10 ? '0'+currentSec : currentSec}`;
    durationEl.textContent = isNaN(audio.duration) ? "0:00" : `${durationMin}:${durationSec < 10 ? '0'+durationSec : durationSec}`;
});

// Seek song
progressBar.addEventListener('input', () => {
    audio.currentTime = (progressBar.value / 100) * audio.duration;
});

// Toggle Player
let toggleBtn = document.getElementById('togglePlayerBtn');
let chevronIcon = document.getElementById('chevronIcon');
let musicPlayer = document.querySelector('.music-player');

toggleBtn.addEventListener('click', () => {
    musicPlayer.classList.toggle('hidden');
    chevronIcon.classList.toggle('fa-chevron-up');
    chevronIcon.classList.toggle('fa-chevron-down');
});

// Volume Control
volumeBtn.addEventListener('click', () => {
    if(audio.volume > 0){
        audio.volume = 0;
        volumeBtn.classList.remove('fa-volume-up');
        volumeBtn.classList.add('fa-volume-mute');
    } else {
        audio.volume = 1;
        volumeBtn.classList.remove('fa-volume-mute');
        volumeBtn.classList.add('fa-volume-up');
    }
});

// Shuffle
shuffleBtn.addEventListener('click', () => {
    isShuffled = !isShuffled;
    shuffleBtn.style.color = isShuffled ? '#00f7ff' : '';
});

// Repeat
repeatBtn.addEventListener('click', () => {
    isRepeated = !isRepeated;
    repeatBtn.style.color = isRepeated ? '#00f7ff' : '';
});

// Function to play any track
function playTrack(file, title, artist, thumbnail) {
    if(!file) return alert("Audio file not found!");

    audio.src = file;
    audio.currentTime = 0;
    audio.play();

    playerTitle.textContent = title;
    playerArtist.textContent = artist;
    playerThumbnail.src = thumbnail;
    playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
}

// Album grid buttons
musics.forEach((music, index) => {
    let btn = music.querySelector('.play-btn-album');
    if(btn){
        btn.addEventListener('click', () => {
            playTrack(
                music.dataset.file,
                music.dataset.title,
                music.dataset.artist,
                music.dataset.thumbnail
            );
        });
    }
});

// Weekly Top 15 buttons
topTracks.forEach(track => {
    let btn = track.querySelector('.play-btn-album');
    if(btn){
        btn.addEventListener('click', () => {
            let file = track.dataset.file; 
            let title = track.querySelector('h4').textContent;
            let artist = track.querySelector('p').textContent;
            let thumbnail = track.querySelector('img').src;

            playTrack(file, title, artist, thumbnail);
        });
    }
});



</script>
<script>
function filterMusic() {
    let searchTerm = document.getElementById('searchInput').value.toLowerCase();
    let selectedSub = document.querySelector('.sub-btn.active')?.getAttribute('data-id') || 'all';
    let allCards = document.querySelectorAll('.music-card');

    allCards.forEach(card => {
        let title = card.getAttribute('data-title').toLowerCase();
        let artist = card.getAttribute('data-artist').toLowerCase();
        let subId = card.getAttribute('data-subcategory-id');

        // Match search & subcategory
        let matchesSearch = title.includes(searchTerm) || artist.includes(searchTerm);
        let matchesSub = (selectedSub === 'all') || (subId == selectedSub);

        card.style.display = (matchesSearch && matchesSub) ? 'block' : 'none';
    });
}

// Search as you type
document.getElementById('searchInput').addEventListener('input', filterMusic);

// Subcategory buttons click
let subButtons = document.querySelectorAll('.sub-btn');
subButtons.forEach(btn => {
    btn.addEventListener('click', function() {
        subButtons.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        filterMusic(); // run filtering on subcategory click
    });
});
</script>
</body>
</html>
