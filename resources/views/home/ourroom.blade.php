<header>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
@include('home.css')
  <style>
               .Detail {
    background-color: #fff;
    border: 1px solid  #fe0000;
    color:  #fe0000;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
}

.Detail:hover {
    background-color:  #fe0000;
    color: #fff;
}


.rating {
  margin-bottom: 20px;
}

.fa-star {
  font-size: 20px;
  color: #ffd700;
}

.fa-star.checked {
  color: #fe0000;
}


.price-container {
    font-size: 18px;
    font-weight: bold;
}

.old-price {
    color: #666;
    font-size: 16px;
    margin-right: 10px;
}

.new-price {
    color: #f60;
    font-size: 20px;
    margin-right: 10px;
}

.discount {
    color: #008000;
    font-size: 16px;
    font-weight: normal;
}

.price {
    font-size: 20px;
    color: #333;

}
  </style>
     </header>
  
 <div class="our_room">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="titlepage">
          <h2>Nos chambres</h2>
          <p>Découvrez le confort et le luxe dans nos chambres </p>
        </div>
      </div>
    </div>
    <div class="row">
      @foreach($room as $room)
      <div class="col-md-4 col-sm-6">
        <div id="serv_hover" class="room">
          <div class="room_img">
            <figure><img style="height:200px;width:360px" src="/room/{{$room->image}}" alt="#"/></figure>
          </div>
          <div class="bed_room">
            <h3>{{ $room->room_title }}</h3>
   
<div class="price-container">
    @if($room->old_price)
        <span class="old-price"><del>{{ number_format($room->old_price, 0, ',', ' ') }} FCFA</del></span>
        <span class="new-price">{{ number_format($room->price, 0, ',', ' ') }} FCFA</span>
        <span class="discount">(-{{ number_format((($room->old_price - $room->price) / $room->old_price) * 100, 0) }}% remise)</span>
    @else
        <span class="price">{{ number_format($room->price, 0, ',', ' ') }} FCFA</span>
    @endif
</div>



            <div class="rating">
              @for($i = 1; $i <= 5; $i++)
                @if($i <= $room->rating)
                  <span class="fa fa-star checked"></span>
                @else
                  <span class="fa fa-star"></span>
                @endif
              @endfor
                
                                <li><i class="fa fa-wifi"></i> Wi-Fi gratuit</li>
                            
                                <li><i class="fa fa-tv"></i> Télévision</li>
                        
                           
            </div>
            <a class="Detail" href="{{ url('room_detail', $room->id) }}">Découvrir</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
