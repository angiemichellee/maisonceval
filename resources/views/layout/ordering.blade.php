{{-- "How to order" section --}}
<section class="section order-steps" id="ordering">
    <div class="container">
        <div class="section-head section-head--center">
            <p class="eyebrow eyebrow--center">Ordering</p>
            <h2 class="section-title">How to order</h2>
            <p class="section-lead">Everything is baked to order, so we ask you to order ahead.</p>
        </div>

        <ol class="steps">
            <li class="step" data-reveal>
                <span class="step__num">01</span>
                <h3>Choose your cake</h3>
                <p>Browse our catalogs or the full menu and pick your favourite cakes and flavours.</p>
            </li>
            <li class="step" data-reveal>
                <span class="step__num">02</span>
                <h3>Send us a message</h3>
                <p>Tell us what you'd like, how many, and the date you need it via {{ $contact->orderChannel() }}.</p>     {{-- orderChannel() = WhatsApp atau Instagram, tergantung data kontak --}}
            </li>
            <li class="step" data-reveal>
                <span class="step__num">03</span>
                <h3>We bake it for you</h3>
                <p>We confirm your order and prepare it fresh, beautifully boxed and ready to enjoy or give.</p>
            </li>
        </ol>

        <div class="order-steps__cta">
            <a href="{{ $contact->orderUrl() }}" class="btn" target="_blank" rel="noopener">Order via {{ $contact->orderChannel() }}</a>     {{-- link order dari model Contact, dibuka di tab baru --}}
        </div>
    </div>
</section>
