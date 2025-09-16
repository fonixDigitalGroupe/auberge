<header class="header">
        <div class="menu-icon" onclick="openSidebar()">
          <span class="material-icons-outlined">menu</span>
        </div>
        <div class="header-left">
          <span class="material-icons-outlined">search</span>
        </div>
        <div class="header-right">
          @if (Route::has('login'))
                
                                 @auth
                                    
                              <x-app-layout> </x-app-layout>

                               @else
                              <li class="nav-item"  >
                                 <a class="nav-link" href="{{url('login')}} ">connexion</a>
                              </li>

                             
                              @endauth
               
                              @endif
          
        
        </div>
      </header>
                  
       

    