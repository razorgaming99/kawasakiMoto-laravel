@push('styles')
<style>
    .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.25rem; }
    .form-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 2rem;
        margin-bottom: 1.5rem;
    }
    .form-card-title {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 700;
        font-size: 0.75rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--green);
        margin-bottom: 1.25rem;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
    }
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--muted);
        text-decoration: none;
        font-size: 0.85rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 2rem;
        transition: color 0.2s;
    }
    .back-link:hover { color: var(--green); }

    .img-preview {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--border);
        margin-top: 10px;
        display: none;
    }
</style>
@endpush
