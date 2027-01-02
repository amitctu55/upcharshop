<section id="launch-intake" class="section-rhythm" aria-labelledby="intake-heading">
    <div class="container-8pt">
        <div class="grid-system" data-reveal-group style="align-items:start;">
            <div class="span-5" data-reveal style="display:flex; flex-direction:column; gap:var(--space-2);">
                <span class="t-caption" style="color:var(--brand-primary);">48-Hour Onboarding</span>
                <h2 id="intake-heading" class="t-h2">Reserve Your Launch Slot</h2>
                <p class="t-lead measure">Share your facility details and our team at Workboat Media Private Limited will provision your domain, theme, and initial inventory.</p>
                <div style="color:var(--text-secondary); font-size:var(--text-sm); display:flex; flex-direction:column; gap:var(--space-1); padding-top:var(--space-1);">
                    <div><strong>Direct Line:</strong> <a href="tel:+917607777883" style="color:var(--brand-primary);">+91 7607777883</a></div>
                    <div><strong>Email:</strong> <a href="mailto:workboatmedia@gmail.com" style="color:var(--brand-primary);">workboatmedia@gmail.com</a></div>
                    <div><strong>CIN:</strong> U80302UP2019PTC120912 &bull; Varanasi, UP</div>
                </div>
            </div>

            <div class="ds-card span-7" data-reveal>
                <form id="suite-intake-form" action="{{ url('/pharmacy/book-design') }}" method="POST" style="display:flex; flex-direction:column; gap:var(--space-2);">
                    <input type="hidden" name="template_name" value="Upchar.shop Unified Suite">
                    <div class="grid-system">
                        <div class="span-half">
                            <label for="intake-org" style="display:block; font-size:var(--text-xs); font-weight:700; margin-bottom:var(--space-half);">Hospital / Pharmacy Name *</label>
                            <input id="intake-org" name="pharmacy_name" type="text" required placeholder="e.g. ApolloCare Rx" class="ds-input">
                        </div>
                        <div class="span-half">
                            <label for="intake-contact" style="display:block; font-size:var(--text-xs); font-weight:700; margin-bottom:var(--space-half);">Contact Person *</label>
                            <input id="intake-contact" name="contact_name" type="text" required placeholder="Dr. / Owner Name" class="ds-input">
                        </div>
                        <div class="span-half">
                            <label for="intake-phone" style="display:block; font-size:var(--text-xs); font-weight:700; margin-bottom:var(--space-half);">Phone / WhatsApp *</label>
                            <input id="intake-phone" name="phone" type="tel" required placeholder="+91 98XXXXXXXX" class="ds-input">
                        </div>
                        <div class="span-half">
                            <label for="intake-city" style="display:block; font-size:var(--text-xs); font-weight:700; margin-bottom:var(--space-half);">City</label>
                            <input id="intake-city" name="city" type="text" placeholder="Varanasi / Lucknow" class="ds-input">
                        </div>
                    </div>
                    <div>
                        <label for="intake-notes" style="display:block; font-size:var(--text-xs); font-weight:700; margin-bottom:var(--space-half);">Requirements</label>
                        <input id="intake-notes" name="notes" type="text" placeholder="Hospital OPD + Pharmacy Inventory, custom domain, or CSV import" class="ds-input">
                    </div>
                    <div id="suite-intake-status" hidden style="padding:var(--space-2); border-radius:var(--radius-sm); font-size:var(--text-sm); font-weight:600;"></div>
                    <div>
                        <button type="submit" id="suite-intake-submit" class="btn btn-primary">Book 48-Hour Launch &rarr;</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<footer style="border-top:1px solid var(--border-subtle); padding-block:var(--space-4); font-size:var(--text-xs); color:var(--text-muted);">
    <div class="container-8pt" style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:var(--space-2);">
        <span>&copy; {{ date('Y') }} Upchar Website Shop &bull; Powered by Bhagirathi Enterprises &bull; Ledhupur, Varanasi, UP, India</span>
        <span style="display:flex; flex-wrap:wrap; gap:var(--space-2);">
            <a href="{{ url('/about') }}" style="color:inherit;">About</a>
            <a href="{{ url('/terms-and-conditions') }}" style="color:inherit;">Terms</a>
            <a href="{{ url('/cancellation-policy') }}" style="color:inherit;">Cancellation</a>
            <a href="{{ url('/refund-policy') }}" style="color:inherit;">Refund</a>
            <a href="tel:+916393591977" style="color:var(--brand-primary); font-weight:700;">+91 6393591977</a>
        </span>
    </div>
</footer>
