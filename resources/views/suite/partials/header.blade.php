<header class="site-header" role="banner">
    <div class="container-8pt" style="display:flex; align-items:center; justify-content:space-between; gap:var(--space-2);">
        <a href="{{ url('/suite') }}" style="display:flex; align-items:center; gap:var(--space-1); text-decoration:none; color:var(--text-primary);">
            <span style="width:40px; height:40px; border-radius:var(--radius-sm); background:var(--brand-primary); color:var(--brand-on-primary); display:grid; place-items:center; font-family:var(--font-display); font-weight:800;">Rx</span>
            <span>
                <strong style="font-family:var(--font-display); font-size:var(--text-lg); display:block; line-height:1.1;">Upchar.shop</strong>
                <span style="font-size:var(--text-xs); color:var(--text-muted);">Workboat Media Pvt. Ltd.</span>
            </span>
        </a>

        <nav aria-label="Primary" style="display:flex; align-items:center; gap:var(--space-3);">
            <a href="#pillars" class="nav-link">Platform</a>
            <a href="#live-demos" class="nav-link">Live Demos</a>
            <a href="#launch-intake" class="nav-link">48-Hr Launch</a>
            <a href="{{ url('/') }}" class="nav-link">Classic Store</a>
        </nav>

        <div style="display:flex; align-items:center; gap:var(--space-1);">
            <button type="button" id="theme-toggle-btn" class="btn btn-secondary" aria-pressed="false">Dark Mode</button>
            <a href="{{ url('/demo') }}" class="btn btn-primary">1-Click Demo</a>
        </div>
    </div>
</header>
