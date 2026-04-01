@php
    use Illuminate\Support\Facades\Storage;
    use App\Models\NavItem;

    $brand = $settings->brand_name ?? 'TravelCMS';
    $logo  = !empty($settings->logo_path) ? Storage::url($settings->logo_path) : null;

    $phone   = $settings->contact_phone ?? '123 654 0214';
    $email   = $settings->contact_email ?? 'travllainfo@gmail.com';
    $address = $settings->contact_address ?? '55/11 ronin tower New York';

    $footerMenus = NavItem::where('is_active', 1)
        ->where('show_in_footer', 1)
        ->orderBy('sort_order')
        ->get()
        ->groupBy(function ($item) {
            return $item->footer_group ?: 'explore';
        });

    $exploreItems      = $footerMenus->get('explore', collect());
    $destinationItems  = $footerMenus->get('destinations', collect());
    $legalItems        = $footerMenus->get('legal', collect());
@endphp

<footer class="footer-light mt-5">
    <div class="footer-top">
        <div class="container">
            <div class="row g-4 align-items-start">
                
                <div class="col-lg-3 col-md-6">
                    <div class="widget widget_about">
                        <a href="{{ route('home') }}" class="logo-footer text-decoration-none">
                            @if($logo)
                                <img src="{{ $logo }}" alt="{{ $brand }}">
                            @else
                                <div class="footer-brand-text">{{ $brand }}</div>
                            @endif
                        </a>

                        <p>{{ $settings->footer_about ?? 'Travlla is a multi-award-winning strategy and content creation agency that specializes in travel marketing.' }}</p>

                        <ul class="social-icons list-unstyled d-flex flex-wrap p-0 m-0">
                            @if(!empty($settings->social_twitter))
                                <li><a href="{{ $settings->social_twitter }}" target="_blank"><i class="bi bi-twitter-x"></i></a></li>
                            @endif
                            @if(!empty($settings->social_facebook))
                                <li><a href="{{ $settings->social_facebook }}" target="_blank"><i class="bi bi-facebook"></i></a></li>
                            @endif
                            @if(!empty($settings->social_instagram))
                                <li><a href="{{ $settings->social_instagram }}" target="_blank"><i class="bi bi-instagram"></i></a></li>
                            @endif
                            @if(!empty($settings->social_youtube))
                                <li><a href="{{ $settings->social_youtube }}" target="_blank"><i class="bi bi-youtube"></i></a></li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <div class="widget widget_services">
                        <h4 class="widget-title">Explore</h4>
                        <ul>
                            @forelse($exploreItems as $link)
                                <li><a href="{{ $link->resolved_url }}" @if($link->open_new_tab) target="_blank" @endif>{{ $link->label }}</a></li>
                            @empty
                                <li><a href="#">About us</a></li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <div class="widget widget_services">
                        <h4 class="widget-title">Packages</h4>
                        <ul>
                            @forelse($destinationItems as $link)
                                <li><a href="{{ $link->resolved_url }}" @if($link->open_new_tab) target="_blank" @endif>{{ $link->label }}</a></li>
                            @empty
                                <li><a href="#">No item</a></li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <div class="widget widget_services">
                        <h4 class="widget-title">Legal</h4>
                        <ul>
                            @forelse($legalItems as $link)
                                <li><a href="{{ $link->resolved_url }}" @if($link->open_new_tab) target="_blank" @endif>{{ $link->label }}</a></li>
                            @empty
                                <li><a href="#">No item</a></li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="widget f-top-space">
                        <ul class="widget_address list-unstyled p-0 mb-0">
                            @if($phone)
                                <li><div class="trv-icon"><i class="bi bi-telephone"></i></div><span class="trv-contact">{{ $phone }}</span></li>
                            @endif
                            @if($email)
                                <li><div class="trv-icon"><i class="bi bi-envelope"></i></div><span>{{ $email }}</span></li>
                            @endif
                            @if($address)
                                <li><div class="trv-icon"><i class="bi bi-house-door"></i></div><span>{{ $address }}</span></li>
                            @endif
                        </ul>
                    </div>
                </div>
                {{-- DOMESTIC --}}
                        <div class="mb-0">
                            <span class="widget-title-span">Popular Domestic Destinations:</span>
                            @foreach(($domesticDestinations ?? []) as $d)
                                <a href="{{ url('/destinations/'.$d->slug) }}">
                                    {{ $d->name }}
                                </a>@if(!$loop->last) | @endif
                            @endforeach
                        <br>

                        {{-- INTERNATIONAL --}}
                        
                            <span class="widget-title-span">Popular International Destinations:</span>
                            @foreach(($internationalDestinations ?? []) as $d)
                                <a href="{{ url('/destinations/'.$d->slug) }}">
                                    {{ $d->name }}
                                </a>@if(!$loop->last) | @endif
                            @endforeach
                        </div>
            </div>

            <div class="footer-bottom text-center">
                <p>© {{ date('Y') }} <span>{{ strtoupper($brand) }}</span> All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>
