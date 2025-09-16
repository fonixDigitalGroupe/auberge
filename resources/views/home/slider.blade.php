
<style>
    .carousel-item img {
        width: 100%;
        height: 580px;
        object-fit: cover;
        background-size: cover;
        background-position: center;
    }

    input[type="radio"] {
        accent-color: #fe0000;
        width: 15px;
        height: 15px;
        margin-right: 10px;
    }




.ui-datepicker {
    width: 50% !important;
    max-width: 150px; /* Définir une largeur maximale */
    left: 50% !important;
    transform: translateX(-50%);
    overflow: hidden; /* Masquer les éléments qui dépassent */
}

@media (max-width:200px) {
    .ui-datepicker {
        max-width: 100px; /* Réduire la largeur maximale sur les petits écrans */
    }
}



</style>

<script>


document.addEventListener("DOMContentLoaded", function() {
    const dateInput = document.getElementById('date');
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    if (!dateInput.value) {
        dateInput.value = today.toISOString().slice(0, 10);
        document.getElementById('soiree').checked = true;
    }

    dateInput.addEventListener('change', function() {
        const selectedDate = new Date(dateInput.value);
        if (selectedDate < today) {
            dateInput.style.border = '1px solid red';
            let errorMessage = dateInput.parentNode.querySelector('.error-message');
            if (!errorMessage) {
                errorMessage = document.createElement('div');
                errorMessage.className = 'error-message';
                errorMessage.style.color = 'red';
                dateInput.parentNode.appendChild(errorMessage);
            }
            errorMessage.innerText = 'La date choisie est inférieure à la date du jour';
        } else {
            dateInput.style.border = '';
            const errorMessage = dateInput.parentNode.querySelector('.error-message');
            if (errorMessage) {
                errorMessage.remove();
            }
        }
    });

    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        const closeButton = alert.querySelector('button');
        closeButton.addEventListener('click', function() {
            alert.style.display = 'none';
            document.getElementById('date').value = today.toISOString().slice(0, 10);
            document.getElementById('soiree').checked = true;
            document.getElementById('journee').checked = false;
            const bookBtn = document.querySelector('.book_btn');
            if (bookBtn.tagName === 'A') {
                bookBtn.outerHTML = '<button class="book_btn" type="submit">Rechercher</button>';
            }
            const errorMessage = document.querySelector('.error-message');
            if (errorMessage) {
                errorMessage.remove();
            }
            document.getElementById('date').style.border = '';
        });
    });
});





</script>


<section class="banner_main">
    <div id="myCarousel" class="carousel slide banner" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#myCarousel" data-slide-to="1"></li>
            <li data-target="#myCarousel" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="first-slide" src="images/Bannierpricipal.jpg" alt="First slide">
            </div>
            <div class="carousel-item">
                <img class="second-slide" src="images/Bannierpricipal.jpg" alt="Second slide">
            </div>
            <div class="carousel-item">
                <img class="third-slide" src="images/Bannierpricipal.jpg" alt="Third slide">
            </div>
        </div>
        <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Arriere</span>
        </a>
        <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Suivant</span>
        </a>
    </div>
    <div class="booking_ocline">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="book_room">
                        <h1>Disponibilité de la salle</h1>
    <form  action="checkAvailability" method="get">
    @csrf


@if (session('message'))
    @if (session('disponible') == false)
        <div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            {{ session('message') }}
        </div>
    @else
        <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            {{ session('message') }}
        </div>
    @endif
@endif




    <div class="row">

<div class="col-md-12 mb-3">
  <span>Date</span>
    <i class="fa-solid fa-calendar-days position-absolute" style="top: 40px; left: 10px;"></i>
    <input type="date" class="form-control ps-5" id="date" name="date" placeholder="dd/mm/yyyy" value="{{ session('date') ?? date('Y-m-d') }}">
</div>
<div class="col-md-12 mb-3">
    <span>Période</span>
    <div class="online_book form-control d-flex align-items-center p-2" style="background-color: #f7f7f7; border: 1px solid #ddd; height: 40px;">
        <div class="form-check mr-3 d-flex align-items-center">
            <input class="form-check-input" type="radio" id="soirée" name="periode" value="soiree" {{ session('periode') == 'soiree' || (!session('periode') && !session('date')) ? 'checked' : '' }}>
            <label class="form-check-label ms-1" for="soiree" style="font-size: 14px; color: #6c757d;">Soirée</label>
        </div>
        <div class="form-check d-flex align-items-center">
            <input class="form-check-input" type="radio" id="Journée" name="periode" value="Journée" {{ session('periode') == 'Journée' ? 'checked' : '' }}>
            <label class="form-check-label ms-1" for="journee" style="font-size: 14px; color: #6c757d;">Journée</label>
        </div>
    </div>
</div>


       
    </div>
<div class="col-md-12 mt-4">
    @if (session('disponible'))
        <a href="/sallereservation?date={{ session('date') }}&periode={{ session('periode') }}" class="book_btn" style="text-align: center; display: block;">Réserver</a>
    @else
        <button class="book_btn" type="submit">Rechercher</button>
    @endif
</div>





</div>



</form>
      
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

