<section id="live-demos" class="section-rhythm" style="background:var(--surface-muted); border-block:1px solid var(--border-subtle);" aria-labelledby="demos-heading">
    <div class="container-8pt" style="display:flex; flex-direction:column; gap:var(--space-6);">
        <div style="display:flex; flex-direction:column; gap:var(--space-1);">
            <span class="t-caption" style="color:var(--brand-primary);">Interactive Preview</span>
            <h2 id="demos-heading" class="t-h2">Live Hospital &amp; Pharmacy Portals</h2>
            <p class="t-lead measure">Test path-based storefronts, live color/theme customizers, and 1-click role-scoped admin logins.</p>
        </div>

        <div class="grid-system" data-reveal-group>
            <div class="ds-card span-half" data-reveal style="display:flex; flex-direction:column; justify-content:space-between; gap:var(--space-3);">
                <div>
                    <span class="ds-badge">Hospital Portal</span>
                    <h3 class="t-h3" style="margin-top:var(--space-2);">Heritage Hospital (Multispecialty)</h3>
                    <p style="color:var(--text-secondary); margin-top:var(--space-1);">
                        Explore departments, doctor profiles, live OPD slot booking, and the 5-role hospital admin panel.
                    </p>
                </div>
                <div style="display:flex; flex-wrap:wrap; gap:var(--space-1);">
                    <a href="{{ url('/heritage-hospital') }}" class="btn btn-primary">Open Hospital Demo &rarr;</a>
                    <a href="{{ url('/admin/login') }}" class="btn btn-secondary">Hospital Admin</a>
                </div>
            </div>

            <div class="ds-card span-half" data-reveal style="display:flex; flex-direction:column; justify-content:space-between; gap:var(--space-3);">
                <div>
                    <span class="ds-badge">Pharmacy Portal</span>
                    <h3 class="t-h3" style="margin-top:var(--space-2);">ApolloCare Rx Pharmacy</h3>
                    <p style="color:var(--text-secondary); margin-top:var(--space-1);">
                        Browse searchable medicine stock, scan QR codes, test the Sales Report, or switch roles in 1 click.
                    </p>
                </div>
                <div style="display:flex; flex-wrap:wrap; gap:var(--space-1);">
                    <a href="{{ url('/apollocare-rx') }}" class="btn btn-primary">Open Pharmacy Demo &rarr;</a>
                    <a href="{{ url('/demo') }}" class="btn btn-secondary">1-Click Staff Switcher</a>
                </div>
            </div>
        </div>
    </div>
</section>
