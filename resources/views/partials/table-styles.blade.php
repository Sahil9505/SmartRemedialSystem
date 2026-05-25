{{--
  Global Table & Form Styles
  Injected into all layouts to provide unified educational analytics table design:
  - Sticky headers
  - Hover row highlight
  - Search input focus glow
  - Status badge system
  - Responsive scroll shadow
--}}
<style>
/* ─── Table container ──────────────────────────────── */
.uplift-table-wrap {
    border-radius: 1.25rem;
    border: 1px solid rgba(255,255,255,0.08);
    background: rgba(15,23,42,0.5);
    overflow: hidden;
    box-shadow: 0 24px 48px -12px rgba(0,0,0,0.4);
}

/* Responsive overflow with fade hint on right edge */
.uplift-table-scroll {
    overflow-x: auto;
    /* subtle right-edge scroll hint */
    background:
        linear-gradient(to right, rgba(15,23,42,0.5) 0%, transparent 5%),
        linear-gradient(to left,  rgba(15,23,42,0.9) 0%, transparent 5%) right;
    background-attachment: local, scroll;
    background-size: 40px 100%, 40px 100%;
    background-repeat: no-repeat;
}

/* ─── Sticky header ─────────────────────────────────── */
.uplift-table thead tr {
    position: sticky;
    top: 0;
    z-index: 10;
}
.uplift-table thead th {
    background: rgba(2,6,23,0.92);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(255,255,255,0.07);
    padding: 0.875rem 1.25rem;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: #64748b;
    white-space: nowrap;
}

/* ─── Body rows ─────────────────────────────────────── */
.uplift-table tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.04);
    transition: background 0.15s ease, transform 0.12s ease;
    cursor: default;
}
.uplift-table tbody tr:last-child { border-bottom: none; }
.uplift-table tbody tr:hover {
    background: rgba(99,102,241,0.06);
    border-color: rgba(99,102,241,0.12);
}
.uplift-table tbody tr:hover td:first-child {
    border-left: 2px solid rgba(99,102,241,0.4);
}
.uplift-table tbody td {
    padding: 0.875rem 1.25rem;
    font-size: 0.8125rem;
    color: #cbd5e1;
    vertical-align: middle;
    border-left: 2px solid transparent;
    transition: border-color 0.15s;
}

/* ─── Status badge system ───────────────────────────── */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    white-space: nowrap;
    border: 1px solid transparent;
}
.badge-critical  { background: rgba(244,63,94,0.12);  color: #fb7185; border-color: rgba(244,63,94,0.25);  }
.badge-slow      { background: rgba(244,63,94,0.10);  color: #f87171; border-color: rgba(244,63,94,0.20);  }
.badge-average   { background: rgba(251,191,36,0.10); color: #fbbf24; border-color: rgba(251,191,36,0.25); }
.badge-good      { background: rgba(34,197,94,0.10);  color: #4ade80; border-color: rgba(34,197,94,0.25);  }
.badge-excellent { background: rgba(99,102,241,0.12); color: #818cf8; border-color: rgba(99,102,241,0.25); }
.badge-pending   { background: rgba(251,191,36,0.10); color: #fbbf24; border-color: rgba(251,191,36,0.25); }
.badge-approved  { background: rgba(34,197,94,0.10);  color: #4ade80; border-color: rgba(34,197,94,0.25);  }
.badge-rejected  { background: rgba(244,63,94,0.10);  color: #f87171; border-color: rgba(244,63,94,0.20);  }
.badge-info      { background: rgba(20,184,166,0.10); color: #2dd4bf; border-color: rgba(20,184,166,0.25); }

/* ─── Search input ──────────────────────────────────── */
.uplift-search {
    width: 100%;
    background: rgba(2,6,23,0.7);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 0.875rem;
    padding: 0.625rem 1rem 0.625rem 2.75rem;
    font-size: 0.8125rem;
    color: #e2e8f0;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}
.uplift-search::placeholder { color: #475569; }
.uplift-search:focus {
    border-color: rgba(99,102,241,0.5);
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12), inset 0 1px 2px rgba(0,0,0,0.3);
}

/* ─── Filter select ─────────────────────────────────── */
.uplift-select {
    width: 100%;
    background: rgba(2,6,23,0.7);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 0.875rem;
    padding: 0.625rem 1rem;
    font-size: 0.8125rem;
    color: #e2e8f0;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 1rem;
    padding-right: 2.5rem;
}
.uplift-select:focus {
    border-color: rgba(99,102,241,0.5);
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
}
.uplift-select option { background: #0f172a; color: #e2e8f0; }

/* ─── Search wrapper (icon) ─────────────────────────── */
.uplift-search-wrap { position: relative; }
.uplift-search-wrap svg {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: #475569;
    width: 1rem;
    height: 1rem;
}

/* ─── Table filter bar ──────────────────────────────── */
.uplift-filter-bar {
    background: rgba(2,6,23,0.6);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 1.25rem;
    padding: 1.25rem 1.5rem;
    backdrop-filter: blur(12px);
    margin-bottom: 1.25rem;
}
</style>
