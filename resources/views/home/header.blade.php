    <header>
         <div class="header">
            <div class="container">
               <div class="row">
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
                     <div class="full">
                        <div class="center-desk">
                           <div class="logo">
                             <a href="{{ url('/') }}"><img src="images/Logo1.png" /></a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                     <nav class="navigation navbar navbar-expand-md navbar-dark ">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarsExample04">
                           <ul class="navbar-nav mr-auto">
                              <li class="nav-item  ">
                                 <a class="nav-link"   href="{{ url('/') }}">Accueil</a>
                              </li>
                              <li class="nav-item {{ Request::segment(1) == 'about' ? 'active' : '' }}">
  <a class="nav-link" href="{{ url('/') }}#about">A propos</a>
</li>

                             
                              <li class="nav-item  {{ Request::segment(1) == 'ourroom' ? 'active' : '' }}">
                                 <a class="nav-link"  href="{{ url('/') }}#ourroom">Chambre</a>
                              </li>
                             
                                <li class="nav-item  {{ Request::segment(1) == 'ourroom' ? 'active' : '' }}">
                                 <a class="nav-link" href="{{ url('/') }}#contact">Contact</a>
                              </li>
                             @if (Route::has('login'))                              
                             <li class="nav-item">
                             <a class="nav-link" style="background-color: #fe0000; color: #fff; border: 1px solid #fe0000; padding: 8px 16px; font-size: 16px; border-radius: 5px;" href="{{ url('login') }}" onmouseover="this.style.backgroundColor='#e60000'" onmouseout="this.style.backgroundColor='#fe0000'">Connexion</a>
                             </li>
                              @endif
                           </ul>
                        </div>
                     </nav>
                  </div>
               </div>
            </div>
         </div>
         </header>