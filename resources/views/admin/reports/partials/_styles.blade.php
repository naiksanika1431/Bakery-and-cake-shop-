<style>
    .report-page {
        --r-cream: #EADFD3;
        --r-paper: #F4EDE5;
        --r-brown: #4A2616;
        --r-deep: #301c0d;
        --r-muted: #85705F;
        --r-line: #D9C8B7;
        padding: 22px;
        border-radius: 22px;
        background: var(--r-cream);
        color: var(--r-deep);
        font-family: 'DM Sans', sans-serif;
    }

    .report-page *,
    .report-page *::before,
    .report-page *::after {
        box-sizing: border-box;
    }

    .report-page h2,
    .report-page h3 {
        font-family: 'DM Serif Display', Georgia, serif;
        color: var(--r-brown);
    }

    .report-hero {
        padding: 32px;
        margin-bottom: 24px;
        border-radius: 20px;
        color: #fff;
        background: linear-gradient(125deg, #30170d, #6B3A24, #4A2616);
        box-shadow: 0 12px 28px rgba(48,28,13,.16);
    }

    .report-hero small {
        color: #DDCEBF;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .report-hero h2 {
        margin: 9px 0;
        color: #fff;
        font-size: clamp(1.7rem, 3vw, 2.4rem);
    }

    .report-hero p {
        margin: 0;
        color: rgba(255,255,255,.82);
    }

    .report-panel,
    .report-filter {
        padding: 23px;
        margin-bottom: 24px;
        border: 1px solid var(--r-line);
        border-radius: 18px;
        background: var(--r-paper);
        box-shadow: 0 7px 22px rgba(48,28,13,.06);
    }

    .report-section-heading {
        margin: 0 0 18px;
        font-size: 1.35rem;
    }

    .report-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        align-items: end;
        gap: 15px;
    }

    .report-page label {
        display: block;
        margin-bottom: 7px;
        color: var(--r-muted);
        font-size: .78rem;
        font-weight: 800;
    }

    .report-page input,
    .report-page select {
        width: 100%;
        min-height: 43px;
        padding: 9px 12px;
        border: 1px solid var(--r-line);
        border-radius: 9px;
        background: #fff;
        color: var(--r-deep);
    }

    .report-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 43px;
        padding: 10px 16px;
        border: 0;
        border-radius: 9px;
        background: var(--r-brown);
        color: #fff;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
    }

    .report-btn:hover {
        background: #30170d;
        color: #fff;
    }

    .report-btn-light {
        background: #fff;
        color: var(--r-brown);
        border: 1px solid var(--r-line);
    }

    .report-table-wrap {
        overflow-x: auto;
    }

    .report-page table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-page th,
    .report-page td {
        padding: 12px 13px;
        border-bottom: 1px solid var(--r-line);
        text-align: left;
        font-size: .82rem;
    }

    .report-page th {
        color: var(--r-muted);
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        white-space: nowrap;
    }

    .report-page tbody tr:last-child td {
        border-bottom: 0;
    }

    .report-empty {
        padding: 24px !important;
        color: var(--r-muted);
        text-align: center !important;
    }

    .report-total-row {
        background: rgba(74,38,22,.07);
        font-weight: 800;
    }

    .report-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
        margin-bottom: 18px;
    }

    .report-note {
        color: var(--r-muted);
        font-size: .78rem;
    }

    @media (max-width: 1000px) {
        .report-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .report-page {
            padding: 12px;
        }

        .report-hero {
            padding: 23px;
        }

        .report-filter-grid {
            grid-template-columns: 1fr;
        }

        .report-panel,
        .report-filter {
            padding: 16px;
        }
    }

    @media print {
        .report-filter,
        .report-no-print,
        .main-sidebar,
        .main-header,
        .app-header,
        .sidebar {
            display: none !important;
        }

        .report-page {
            padding: 0;
            background: #fff;
        }

        .report-hero,
        .report-panel {
            box-shadow: none;
            break-inside: avoid;
        }
    }
</style>