@if(!empty($offer))
<div class="modal fade offer-modal" id="offerModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 overflow-hidden">

      <button class="offer-close" data-bs-dismiss="modal">✕</button>

      <img src="{{ asset('storage/'.$offer->image) }}" class="w-100">

      <div class="offer-content p-3 text-center">
        <h3>{{ $offer->title }}</h3>
        <p>{{ $offer->description }}</p>

        <div id="offerTimer" class="fw-bold mb-2"></div>

        <a href="{{ $offer->button_link }}" class="btn btn-warning">
            {{ $offer->button_text ?? 'Book Now' }}
        </a>
      </div>

    </div>
  </div>
</div>

<!-- <script>
document.addEventListener("DOMContentLoaded", function () {

    let offer = @json($offer);
    if(!offer) return;

    let today = new Date().toDateString();

    let data = JSON.parse(localStorage.getItem("offerData")) || {
        date: today,
        count: 0,
        lastShown: 0
    };

    if(data.date !== today){
        data = { date: today, count: 0, lastShown: 0 };
    }

    let now = Date.now();

    if(data.count < (offer.show_limit || 6) && (now - data.lastShown > 5*60*1000)){

    setTimeout(()=>{
        let modal = new bootstrap.Modal(document.getElementById('offerModal'));
        modal.show();
    }, 1000);
    
    }

    // TIMER
    let endDate = new Date(offer.end_date).getTime();

    let timer = setInterval(()=>{
        let now = new Date().getTime();
        let distance = endDate - now;

        if(distance < 0){
            clearInterval(timer);
            document.getElementById("offerTimer").innerHTML = "Expired";
            return;
        }

        let d = Math.floor(distance/(1000*60*60*24));
        let h = Math.floor((distance%(1000*60*60*24))/(1000*60*60));
        let m = Math.floor((distance%(1000*60*60))/(1000*60));
        let s = Math.floor((distance%(1000*60))/1000);

        document.getElementById("offerTimer").innerHTML =
            `${d}d ${h}h ${m}m ${s}s`;

    },1000);

});
</script> -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    let offer = @json($offer);
    if(!offer) return;

    let today = new Date().toDateString();

    let data = JSON.parse(localStorage.getItem("offerData")) || {
        date: today,
        count: 0,
        lastShown: 0
    };

    if(data.date !== today){
        data = { date: today, count: 0, lastShown: 0 };
    }

    let now = Date.now();

    if(data.count < (offer.show_limit || 6) && (now - data.lastShown > 5*60*1000)){

        setTimeout(()=>{
            let modal = new bootstrap.Modal(document.getElementById('offerModal'));
            modal.show();

            data.count++;
            data.lastShown = now;

            localStorage.setItem("offerData", JSON.stringify(data));

        },2000);
    }

    // TIMER
    let endDate = new Date(offer.end_date).getTime();

    let timer = setInterval(()=>{
        let now = new Date().getTime();
        let distance = endDate - now;

        if(distance < 0){
            clearInterval(timer);
            document.getElementById("offerTimer").innerHTML = "Expired";
            return;
        }

        let d = Math.floor(distance/(1000*60*60*24));
        let h = Math.floor((distance%(1000*60*60*24))/(1000*60*60));
        let m = Math.floor((distance%(1000*60*60))/(1000*60));
        let s = Math.floor((distance%(1000*60))/1000);

        document.getElementById("offerTimer").innerHTML =
            `${d}d ${h}h ${m}m ${s}s`;

    },1000);

});
</script>
@endif