@extends('site.layouts.base')

@section('body')
@include('site.partials.header')

<main>
  @yield('content')
</main>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        let currentCurrency = window.APP_CURRENCY || "INR";

        const rates = {
            INR: 1,
            USD: 0.012,
            AED: 0.044,
            EUR: 0.011,
            GBP: 0.0095
        };

        const symbols = {
            INR: "₹",
            USD: "$",
            AED: "د.إ",
            EUR: "€",
            GBP: "£"
        };

        // CLICK EVENT
        document.querySelectorAll(".currency-item").forEach(item => {
            item.addEventListener("click", function () {

                let code = this.dataset.code;
                currentCurrency = code;

                fetch("/set-currency", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ code: code })
                });

                // Header update
                document.querySelectorAll(".bi-currency-exchange").forEach(el => {
                    el.parentElement.innerHTML =
                        `<i class="bi bi-currency-exchange me-1"></i> ${code}`;
                });

                updateAllPrices();

                let modal = bootstrap.Modal.getInstance(document.getElementById('currencyModal'));
                if (modal) modal.hide();

            });
        });

        // PRICE UPDATE
        window.updateAllPrices = function () {

            document.querySelectorAll(".price").forEach(el => {

                let basePrice = parseFloat(el.getAttribute("data-price"));
                if (!basePrice) return;

                let converted = basePrice * rates[currentCurrency];

                el.innerHTML = symbols[currentCurrency] + formatPrice(converted);

            });

        }

        function formatPrice(val){
            return Math.round(val).toLocaleString("en-IN");
        }

        // 🔥 PAGE LOAD APPLY
        updateAllPrices();

    });
</script>

<button class="scroltop vert-move" id="scrollTopBtn">
    <span class="relative" id="btn-vibrate">
        <img src="{{ asset('assets/img/scroll-top.png') }}" alt="Scroll Top">
    </span>
</button>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const scrollBtn = document.getElementById('scrollTopBtn');

    window.addEventListener('scroll', function () {
        if (window.scrollY > 200) {
            scrollBtn.style.display = 'inline-block';
        } else {
            scrollBtn.style.display = 'none';
        }
    });

    scrollBtn.addEventListener('click', function () {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
</script>

@stack('scripts')

@include('site.partials.search-modal')

<script>
document.addEventListener('DOMContentLoaded', function () {

  const input = document.getElementById("ultraSearchInput");
  const dropdown = document.getElementById("searchDropdown");
  const modal = document.getElementById("ultraSearchModal");
  const mic = document.getElementById("voiceBtn");

  if (!input) return;

  /* =========================
     🔥 TYPEWRITER FIXED
  ========================= */
  function startTyping(){

    const words = ["Kashmir","Manali","Goa","Dubai","Thailand"];
    let i = 0;
    let j = 0;
    let deleting = false;

    function type(){

      // 👉 USER TYPE करे तो animation बंद
      if(input.value.length > 0) return;

      let word = words[i];
      let text = word.substring(0, j);

      input.setAttribute("placeholder", "Search " + text);

      if(!deleting){
        j++;
        if(j > word.length){
          deleting = true;
          setTimeout(type, 1000);
          return;
        }
      } else {
        j--;
        if(j === 0){
          deleting = false;
          i = (i + 1) % words.length;
        }
      }

      setTimeout(type, deleting ? 40 : 80);
    }

    type();
  }

  /* =========================
     🔥 MODAL OPEN → START TYPING
  ========================= */
  if(modal){
    modal.addEventListener('shown.bs.modal', function () {
      input.value = "";
      startTyping();
      loadTrending();
    });
  }

  /* =========================
     🔥 DROPDOWN OPEN
  ========================= */
  function openDropdown(){
    dropdown.classList.add("active");
  }

  function closeDropdown(){
    dropdown.classList.remove("active");
  }

  /* =========================
     🔥 TRENDING (LIVE)
  ========================= */
  async function loadTrending(){

    openDropdown();

    try{
      const res = await fetch(`/api/search?q=`);
      const data = await res.json();

      let html = `<div class="search-item" style="opacity:.6;">Trending searches</div>`;

      data.destinations.slice(0,5).forEach(d=>{
        html += `
        <div class="search-item" onclick="location.href='/destinations/${d.slug}'">
          <i class="bi bi-graph-up-arrow"></i>
          ${d.name}
        </div>`;
      });

      dropdown.innerHTML = html;

    }catch{
      dropdown.innerHTML = `
        <div class="search-item">Kashmir</div>
        <div class="search-item">Manali</div>
        <div class="search-item">Goa</div>
        <div class="search-item">Dubai</div>
      `;
    }
  }

  /* =========================
     🔥 INPUT CLICK
  ========================= */
  input.addEventListener("focus", loadTrending);

  /* =========================
     🔥 LIVE SEARCH
  ========================= */
  input.addEventListener("keyup", async function(){

    let val = this.value.trim();

    if(val.length < 2){
      loadTrending();
      return;
    }

    const res = await fetch(`/api/search?q=${val}`);
    const data = await res.json();

    let html = "";

    data.destinations.forEach(d=>{
      html += `
      <div class="search-item" onclick="location.href='/destinations/${d.slug}'">
        <i class="bi bi-geo-alt"></i>
        ${d.name}
      </div>`;
    });

    data.packages.forEach(p=>{
      html += `
      <div class="search-item" onclick="location.href='/packages/${p.slug}'">
        <i class="bi bi-box"></i>
        ${p.title}
      </div>`;
    });

    dropdown.innerHTML = html || `<div class="search-item">No results</div>`;
  });

  /* =========================
     🔥 VOICE SEARCH (LIVE)
  ========================= */
  if(mic){
    mic.addEventListener("click", ()=>{

      const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

      if(!SpeechRecognition){
        alert("Voice not supported");
        return;
      }

      const recognition = new SpeechRecognition();
      recognition.lang = "en-IN";
      recognition.interimResults = true;

      recognition.start();
      mic.style.color = "red";

      recognition.onresult = (event)=>{

        let text = '';

        for(let i=0;i<event.results.length;i++){
          text += event.results[i][0].transcript;
        }

        input.value = text;

        // 🔥 auto search
        input.dispatchEvent(new Event('keyup'));
      };

      recognition.onend = ()=>{
        mic.style.color = "";
      };
    });
  }

  /* =========================
     🔥 CLOSE OUTSIDE
  ========================= */
  document.addEventListener("click", function(e){
    if (!e.target.closest(".search-container")) {
      closeDropdown();
    }
  });

  

});
</script>

@include('site.partials.currency-modal')
@include('site.partials.offer-modal')
</body>
@include('site.partials.footer')
@endsection