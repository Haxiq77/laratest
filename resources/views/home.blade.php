<x-layout>
  <div class="row min-vh-100">
    <!-- Left: Welcome text -->
    <div class="col-md-6 d-flex flex-column justify-content-center ps-5">
      <h1 class="welcome-text">Welcome to MBRS Internship Program</h1>
      <p class="welcome-caption">This is my first Laravel page </p>
    </div>

    <!-- Right: Two stacked images -->
    <div class="col-md-6 d-flex flex-column align-items-center">
      <img src="{{ asset('images/top.image.jpg') }}" class="img-fluid mb-3 rounded shadow" alt="Top Image">
      <img src="{{ asset('images/down.image.jpg') }}" 
           class="img-fluid rounded shadow" 
           alt="Bottom Image"
           style="max-height: 400px; width: auto;">
    </div>
  </div>

  <!-- Nearby Shops Section -->
  <div class="container mt-5">
    <h2 class="mb-4 text-white">Nearby Shops</h2>
    <div class="row">
      @foreach($shops as $shop)
        <div class="col-md-4 mb-3">
          <div class="card shadow">
            <!-- ✅ Shop Image -->
            <img src="{{ asset($shop->image_path) }}" 
                 class="card-img-top" 
                 alt="{{ $shop->name }}"
                 style="height:200px; object-fit:cover;">
            
            <div class="card-body">
              <h5 class="card-title">{{ $shop->name }}</h5>
              <p><strong>Distance:</strong> {{ $shop->distance }} km</p>

              <!-- ✅ Show average rating -->
              <p>
                <strong>Average Rating:</strong>
                @php
                  $rating = $shop->average_rating;
                @endphp
                @for ($i = 1; $i <= 5; $i++)
                  @if ($rating >= $i)
                    <i class="fas fa-star text-warning"></i>
                  @elseif ($rating >= ($i - 0.5))
                    <i class="fas fa-star-half-alt text-warning"></i>
                  @else
                    <i class="far fa-star text-warning"></i>
                  @endif
                @endfor
                <span class="text-muted">({{ $rating }}/5)</span>
              </p>

              <!-- ✅ Rating Form (Step 4) -->
              @auth
  @php
    // Check if this user has rated the shop
    $userRating = $shop->ratings->where('user_id', auth()->id())->first();
    $currentUserRating = $userRating ? $userRating->rating : 0;
  @endphp

  <form action="{{ route('shops.rate', $shop) }}" method="POST" class="mt-2">
    @csrf
    <div class="d-flex">
      @for ($i = 1; $i <= 5; $i++)
        <button type="submit" name="rating" value="{{ $i }}" 
          class="btn p-0 border-0 bg-transparent">
          @if ($i <= $currentUserRating)
            <i class="fas fa-star fa-2x text-warning"></i> <!-- filled -->
          @else
            <i class="far fa-star fa-2x text-warning"></i> <!-- empty -->
          @endif
        </button>
      @endfor
    </div>
  </form>
@else
  <p class="text-muted">⭐ <a href="{{ route('signin') }}">Sign in</a> to rate</p>
@endauth

            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</x-layout>

