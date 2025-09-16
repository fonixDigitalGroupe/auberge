<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="contact">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2>Nous contacter</h2>
                  </div>
                 @if(session()->has('message_contact'))
    <div class="alert alert-success">
        <button type="button" class="close" data-bs-dismiss="alert">x</button>
        {{ session()->get('message_contact') }}
    </div>
@endif


            
            <div class="row">
               <div class="col-md-6">
                 <form action="{{ url('contact') }}" method="Post" id="request" class="main_form">
                    @csrf
                     <div class="row">
                        <div class="col-md-12 ">
                           <input class="contactus" placeholder="nom" type="type" name="Name"> 
                        </div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Email" type="type" name="Email"> 
                        </div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Télephone" type="type" name="Phone">                          
                        </div>
                        <div class="col-md-12">
                           <textarea class="textarea" placeholder="Message" type="type" name="Message">Message</textarea>
                        </div>
                        <div class="col-md-12">
                           <button class="send_btn">envoyer</button>
                        </div>
                     </div>
                  </form>
               </div>
               <div class="col-md-6">
                  <div class="map_main">
    <div class="map-responsive">
        <iframe src="https://maps.google.com/maps?q=12.81041,-16.23890&hl=fr&z=14&output=embed&t=m" width="600" height="400" frameborder="0" style="border:0; width: 100%;" allowfullscreen=""></iframe>
    </div>
</div>

               </div>
            </div>
         </div>
      </div>