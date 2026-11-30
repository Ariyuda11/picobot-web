@once
    @push('styles')
        <style>
            .fu-page {
                --fu-primary: #087e8b;
                --fu-dark: #173b5c;
                --fu-muted: #526a7e;
                --fu-border: #dce6ed;
                color: var(--fu-dark);
                font-size: 16px;
                line-height: 1.65;
            }

            .fu-page * { box-sizing: border-box; }
            .fu-page [hidden] { display: none !important; }
            .fu-page a { color: var(--fu-primary); }
            .fu-page h1 { font-size: clamp(26px, 4vw, 36px); line-height: 1.25; }
            .fu-page h2 { font-size: 21px; margin-bottom: 12px; }
            .fu-page h3 { font-size: 17px; margin-bottom: 10px; }
            .fu-page p { margin-bottom: 12px; }
            .fu-page a:focus-visible,
            .fu-page button:focus-visible,
            .fu-page input:focus-visible,
            .fu-page select:focus-visible,
            .fu-page textarea:focus-visible,
            .fu-page summary:focus-visible {
                outline: 3px solid #13a89f;
                outline-offset: 3px;
            }

            .fu-breadcrumb {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 20px;
                font-size: 14px;
            }

            .fu-hero {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 24px;
                margin-bottom: 24px;
                padding: 30px;
                border-radius: 18px;
                color: white;
                background: linear-gradient(110deg, #123c59, #087e8b);
            }

            .fu-hero h1 { margin-bottom: 12px; }
            .fu-hero p { color: #e0f2f2; max-width: 700px; }
            .fu-hero .fu-button { background: white; color: #075b65 !important; }
            .fu-eyebrow {
                display: block;
                color: #bcebe5;
                font-size: 13px;
                letter-spacing: .08em;
                text-transform: uppercase;
                margin-bottom: 10px;
            }

            .fu-card,
            .fu-section {
                min-width: 0;
                padding: 24px;
                margin-bottom: 22px;
                border: 1px solid var(--fu-border);
                border-radius: 14px;
                background: white;
            }

            .fu-section legend {
                padding: 0 8px;
                font-weight: 700;
                font-size: 20px;
            }

            .fu-heading,
            .fu-actions,
            .fu-filter {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
                margin-bottom: 18px;
            }

            .fu-actions { justify-content: flex-start; margin: 20px 0 0; }
            .fu-filter { align-items: flex-end; }
            .fu-filter > div { flex: 1; min-width: 150px; }

            .fu-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
            }

            .fu-grid.three,
            .fu-stats {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px;
            }

            .fu-full { grid-column: 1 / -1; }
            .fu-stats { margin: 24px 0; }
            .fu-stat {
                padding: 20px;
                border: 1px solid var(--fu-border);
                border-radius: 12px;
                background: white;
            }

            .fu-stat strong { display: block; font-size: 30px; margin: 6px 0; }
            .fu-stat small { display: block; color: var(--fu-muted); font-size: 14px; }

            .fu-field label,
            .fu-label,
            .fu-filter label {
                display: block;
                font-size: 14px;
                font-weight: 600;
                margin-bottom: 8px;
            }

            .fu-input {
                display: block;
                width: 100%;
                min-height: 46px;
                padding: 11px 13px;
                border: 1px solid #b9cdd7;
                border-radius: 9px;
                background: white;
                color: var(--fu-dark);
                font: inherit;
                font-size: 16px;
            }

            textarea.fu-input { resize: vertical; }
            .fu-input[aria-invalid="true"] { border-color: #bd3545; }
            select.fu-input {
                appearance: none;
                padding-right: 38px;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none'%3E%3Cpath d='m4 6 4 4 4-4' stroke='%23496679' stroke-width='1.8'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 12px center;
            }

            .fu-choices {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .fu-choice {
                display: flex;
                gap: 10px;
                align-items: flex-start;
                padding: 12px;
                border: 1px solid var(--fu-border);
                border-radius: 9px;
                cursor: pointer;
                font-size: 15px;
            }

            .fu-choice input {
                margin-top: 5px;
                width: 18px;
                height: 18px;
                flex-shrink: 0;
                accent-color: var(--fu-primary);
            }

            .fu-button {
                display: inline-flex;
                justify-content: center;
                align-items: center;
                min-height: 45px;
                padding: 11px 18px;
                border: 1px solid transparent;
                border-radius: 9px;
                background: var(--fu-primary);
                color: white !important;
                text-decoration: none;
                font: inherit;
                font-size: 14px;
                font-weight: 700;
                cursor: pointer;
            }

            .fu-button.secondary {
                background: #edf4f6;
                border-color: #d7e3ea;
                color: var(--fu-dark) !important;
            }

            .fu-button:disabled { opacity: .65; cursor: wait; }
            .fu-notice {
                padding: 18px;
                margin: 18px 0;
                border: 1px solid #c5dee8;
                border-radius: 10px;
                background: #eff8fb;
            }

            .fu-notice.danger { background: #fff0f1; border-color: #eab9c0; color: #922b37; }
            .fu-notice.success { background: #eaf8f0; border-color: #b7dfc8; color: #216848; }
            .fu-notice ul { margin-left: 22px; }
            .fu-muted, .fu-hint { color: var(--fu-muted); font-size: 14px; }
            .fu-hint { display: block; margin-top: 7px; }
            .fu-error { display: block; color: #ad2838; font-size: 14px; margin-top: 6px; }
            .fu-text { white-space: pre-wrap; overflow-wrap: anywhere; }
            .fu-required { color: #aa2639; }

            .fu-badge {
                display: inline-block;
                padding: 4px 9px;
                border-radius: 6px;
                background: #fff1d4;
                color: #735113;
                font-size: 13px;
                font-weight: 600;
            }

            .fu-badge.reviewed { background: #e4f5ed; color: #226648; }
            .fu-badge.urgent { background: #ffe8eb; color: #a12b3b; }

            .fu-table { overflow-x: auto; }
            .fu-page table { width: 100%; border-collapse: collapse; font-size: 14px; }
            .fu-page th, .fu-page td {
                padding: 12px;
                text-align: left;
                vertical-align: top;
                border-bottom: 1px solid #e3ebf0;
            }

            .fu-page th { background: #f2f7f9; font-size: 14px; }
            .fu-clinical-table { min-width: 760px; }
            .fu-clinical-table select { min-width: 230px; }

            .fu-page details {
                padding: 16px;
                margin-top: 18px;
                border: 1px solid var(--fu-border);
                border-radius: 10px;
            }

            .fu-page summary { cursor: pointer; font-weight: 700; }
            .fu-details-body { margin-top: 18px; }
            .fu-definition { display: grid; grid-template-columns: 1fr 1fr; gap: 12px 20px; }
            .fu-definition dt { color: var(--fu-muted); }
            .fu-definition dd { margin: 0; overflow-wrap: anywhere; }
            .fu-empty { padding: 28px; text-align: center; background: #f4f8fa; border-radius: 10px; }
            .fu-links { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }

            .fu-chart { width: 100%; height: auto; max-height: 250px; }
            .fu-chart text { fill: #526a7e; font-size: 14px; font-family: inherit; }
            .fu-chart line { stroke: #dce6ed; }
            .fu-chart polyline { fill: none; stroke: #087e8b; stroke-width: 3; }
            .fu-pagination { margin-top: 18px; }
            .fu-pagination svg { width: 20px; height: 20px; }

            @media (max-width: 760px) {
                .fu-grid, .fu-grid.three, .fu-stats, .fu-choices {
                    grid-template-columns: 1fr;
                }
                .fu-hero { align-items: flex-start; flex-direction: column; padding: 24px; }
                .fu-card, .fu-section { padding: 18px; }
                .fu-definition { grid-template-columns: 1fr; gap: 5px; }
                .fu-definition dd { margin-bottom: 12px; }
                .fu-full { grid-column: auto; }
            }

            @media print {
                .navbar, .fu-breadcrumb, .fu-links, .fu-actions,
                .fu-button, .fu-clinical-form, .footer {
                    display: none !important;
                }
                .container { max-width: none; margin: 0; padding: 0; }
                .fu-card, .fu-section { box-shadow: none; break-inside: avoid; }
                .fu-hero { background: white; color: #173b5c; padding: 0; }
                .fu-hero p, .fu-eyebrow { color: #173b5c; }
                .fu-grid { grid-template-columns: 1fr; }
            }
        </style>
    @endpush

    @push('scripts')
        <script src="{{ asset('js/follow-up.js') }}" defer></script>
    @endpush
@endonce