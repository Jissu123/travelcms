<div class="modal fade" id="currencyModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content p-4 currency-modal-content">

      <div class="d-flex justify-content-between">
        <h5 class="mb-3">Currency Picker</h5>
        <button class="btn-close ms-2 bg-light" data-bs-dismiss="modal"></button>
      </div>
      <input type="text" id="currencySearch" class="form-control mb-4" placeholder="Search currency...">

      <div class="row g-3" id="currencyList">
      
        @php
        $currencies = [
          ['code'=>'INR','name'=>'Indian Rupee','symbol'=>'₹','flag'=>'in'],
          ['code'=>'USD','name'=>'US Dollar','symbol'=>'$','flag'=>'us'],
          ['code'=>'AED','name'=>'UAE Dirham','symbol'=>'د.إ','flag'=>'ae'],
          ['code'=>'EUR','name'=>'Euro','symbol'=>'€','flag'=>'eu'],
          ['code'=>'GBP','name'=>'British Pound','symbol'=>'£','flag'=>'gb'],
        ];
        @endphp

        @foreach($currencies as $c)
        <div class="col-md-4 currency-box">
          <div class="currency-item" 
               data-code="{{ $c['code'] }}" 
               data-symbol="{{ $c['symbol'] }}">

            <img src="https://flagcdn.com/w40/{{ $c['flag'] }}.png">

            <div>
              <div>{{ $c['code'] }} - {{ $c['symbol'] }}</div>
              <small>{{ $c['name'] }}</small>
            </div>

          </div>
        </div>
        @endforeach

      </div>

    </div>
  </div>
</div>