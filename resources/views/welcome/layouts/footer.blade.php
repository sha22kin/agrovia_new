@php
  // Everything of the footer comes from the admin panel. General Setting: logo, about text, phone, email, address
  // and copyright. Social Setting: the icons. Menus: the link columns and the links at the very bottom.
  $site = general();
  $footPhone = trim((string) $site->mobile);
  $footEmail = trim((string) $site->email);
  $footAddress = trim((string) $site->address_one);
  $addressTwo = trim((string) $site->address_two);
  if ($addressTwo !== '' && ! str_contains($footAddress, $addressTwo)) $footAddress = trim($footAddress."\n".$addressTwo);
  $footSocials = collect([
      ['Facebook', 'fa-facebook-f', $site->facebook_link],
      ['Twitter', 'fa-twitter', $site->twitter_link],
      ['Instagram', 'fa-instagram', $site->instagram_link],
      ['LinkedIn', 'fa-linkedin', $site->linkedin_link],
      ['YouTube', 'fa-youtube', $site->youtube_link],
      ['Pinterest', 'fa-pinterest', $site->pinterest_link],
  ])->filter(fn ($item) => trim((string) $item[2]) !== '' && ! str_starts_with(trim((string) $item[2]), '#'));
  $copyright = trim((string) $site->copyright_text);
  if (! preg_match('/^(©|copyright)/iu', $copyright)) $copyright = '© '.date('Y').' '.($copyright ?: $site->title);
@endphp
<!-- ========================= MODERN FOOTER ========================= -->
<footer class="agro-footer">
    <!-- Newsletter -->
    <div class="footer-newsletter">
        <div class="container">
            <div class="newsletter-box">
                <div class="newsletter-content">
                    <div class="newsletter-icon"><i class="fa fa-envelope"></i></div>
                    <div>
                        <span class="newsletter-small-title"> STAY CONNECTED </span>
                        <h3>
                            Get the latest updates <br class="d-none d-md-block" />
                            from Agroviea
                        </h3>
                        <p>Subscribe for market updates, farming tips, agricultural news and more.</p>
                    </div>
                </div>
                <form class="newsletter-form">
                    <div class="newsletter-input">
                        <i class="fa fa-envelope"></i>
                        <input type="email" placeholder="Enter your email address" required />
                    </div>
                    <button type="submit">Subscribe <i class="fa fa-arrow-right"></i></button>
                </form>
            </div>
        </div>
    </div>
    <!-- Main Footer -->
    <div class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- About -->
                <div class="footer-col footer-col-about">
                    <div class="footer-about">
                        <a href="{{route('index')}}" class="footer-logo">
                            <img src="{{asset($site->footerLogo())}}" alt="{{$site->title}}" />
                        </a>
                        @if($site->footer_about)
                        <p class="footer-about-text">{!! nl2br(e($site->footer_about)) !!}</p>
                        @endif
                        <!-- Social -->
                        @if($footSocials->isNotEmpty())
                        <div class="footer-social">
                            @foreach($footSocials as [$socialName, $socialIcon, $socialLink])
                            <a href="{{$socialLink}}" target="_blank" rel="noopener" aria-label="{{$socialName}}"> <i class="fa {{$socialIcon}}"></i> </a>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                <!-- Link columns -->
                @foreach(['Footer Quick Links', 'Footer Company', 'Footer Support'] as $location)
                <div class="footer-col">
                    @if($footMenu = menu($location))
                    <div class="footer-column">
                        <h5>{{$footMenu->name}}</h5>
                        <ul>
                            @foreach($footMenu->subMenus->filter(fn ($item) => $item->menuName()) as $item)
                            <li>
                                <a href="{{asset($item->menuLink())}}"> <i class="fa fa-angle-right"></i> {{$item->menuName()}} </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
                @endforeach
                <!-- Contact -->
                <div class="footer-col footer-col-contact">
                    <div class="footer-column">
                        <h5>Contact</h5>
                        @if($footPhone !== '')
                        <div class="footer-contact-item">
                            <div class="contact-icon"><i class="fa fa-phone"></i></div>
                            <div><span>Call Us</span> <a class="notranslate" translate="no" href="tel:{{preg_replace('/[^0-9+]/', '', $footPhone)}}"> {{$footPhone}} </a></div>
                        </div>
                        @endif
                        @if($footEmail !== '')
                        <div class="footer-contact-item">
                            <div class="contact-icon"><i class="fa fa-envelope"></i></div>
                            <div><span>Email Us</span> <a class="notranslate" translate="no" href="mailto:{{$footEmail}}"> {{$footEmail}} </a></div>
                        </div>
                        @endif
                        @if($footAddress !== '')
                        <div class="footer-contact-item">
                            <div class="contact-icon"><i class="fa fa-map-marker"></i></div>
                            <div>
                                <span>Location</span>
                                <p>{!! nl2br(e($footAddress)) !!}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-inner">
                <p>{{$copyright}}</p>
                @if($footMenu = menu('Footer Bottom'))
                <div class="footer-bottom-links">
                    @foreach($footMenu->subMenus->filter(fn ($item) => $item->menuName()) as $item)
                    @if(!$loop->first)<span></span>@endif
                    <a href="{{asset($item->menuLink())}}"> {{$item->menuName()}} </a>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</footer>
