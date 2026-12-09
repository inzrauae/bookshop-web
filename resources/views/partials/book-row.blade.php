{{-- Horizontal swipeable row of book cards: $id, $books --}}
<div class="carousel" data-carousel>
  <div class="carousel__track">
    @foreach ($books as $book)
      @include('partials.book-card', ['book' => $book])
    @endforeach
  </div>
  <div class="carousel__nav">
    <button type="button" data-dir="-1" aria-label="Scroll left"><i class="fa-solid fa-chevron-left"></i></button>
    <button type="button" data-dir="1" aria-label="Scroll right"><i class="fa-solid fa-chevron-right"></i></button>
  </div>
</div>
